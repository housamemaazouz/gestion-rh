<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->input('month', now()->format('Y-m'));

        try {
            $monthDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        } catch (\Throwable $e) {
            $monthDate = now()->startOfMonth();
        }

        $month = $monthDate->format('Y-m');

        $attendances = Attendance::query()
            ->with('employee.department')
            ->forMonth($month)
            ->when($request->filled('employee'), fn ($q) => $q->where('employee_id', $request->integer('employee')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByDesc('date')
            ->orderBy('employee_id')
            ->paginate(15)
            ->withQueryString();

        $base = Attendance::query()->forMonth($month)
            ->when($request->filled('employee'), fn ($q) => $q->where('employee_id', $request->integer('employee')));

        $summary = [
            'present' => (clone $base)->whereIn('status', ['present', 'teletravail'])->count(),
            'retard' => (clone $base)->where('status', 'retard')->count(),
            'absent' => (clone $base)->where('status', 'absent')->count(),
            'conge' => (clone $base)->where('status', 'conge')->count(),
            'total' => (clone $base)->count(),
        ];

        $today = Carbon::today();
        $todayRecords = Attendance::with('employee')
            ->whereDate('date', $today)
            ->orderBy('employee_id')
            ->get()
            ->keyBy('employee_id');

        return view('attendances.index', [
            'attendances' => $attendances,
            'month' => $month,
            'monthLabel' => $monthDate->locale('fr')->translatedFormat('F Y'),
            'summary' => $summary,
            'employees' => Employee::active()->orderBy('last_name')->get(),
            'statuses' => Attendance::STATUS_LABELS,
            'today' => $today,
            'todayRecords' => $todayRecords,
        ]);
    }

    public function create(): View
    {
        return view('attendances.create', [
            'attendance' => new Attendance([
                'date' => now()->toDateString(),
                'status' => 'present',
                'check_in' => '09:00',
                'check_out' => '17:00',
            ]),
            'employees' => Employee::active()->orderBy('last_name')->get(),
            'statuses' => Attendance::STATUS_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:'.implode(',', Attendance::STATUSES)],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i', 'after:check_in'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'employee_id.required' => 'Choisissez un employé.',
            'date.required' => 'La date est obligatoire.',
            'check_out.after' => "L'heure de sortie doit être après l'heure d'arrivée.",
        ]);

        $attendance = Attendance::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'date' => $data['date']],
            $data
        );

        return redirect()->route('attendances.index', ['month' => Carbon::parse($data['date'])->format('Y-m')])
            ->with('success', 'Pointage enregistré pour '.$attendance->employee->full_name.'.');
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ], ['employee_id.required' => 'Choisissez un employé pour pointer son arrivée.']);

        $now = now();
        $attendance = Attendance::firstOrNew([
            'employee_id' => $data['employee_id'],
            'date' => $now->toDateString(),
        ]);

        if ($attendance->check_in) {
            return redirect()->route('attendances.index')
                ->with('warning', 'Arrivée déjà pointée à '.substr((string) $attendance->check_in, 0, 5).'.');
        }

        $attendance->check_in = $now->format('H:i:s');
        $attendance->status = $now->greaterThan($now->copy()->setTime(9, 15)) ? 'retard' : 'present';
        $attendance->save();

        return redirect()->route('attendances.index')
            ->with('success', 'Arrivée pointée à '.$now->format('H:i').' ('.$attendance->status_label.').');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ], ['employee_id.required' => 'Choisissez un employé pour pointer sa sortie.']);

        $now = now();
        $attendance = Attendance::where('employee_id', $data['employee_id'])
            ->whereDate('date', $now->toDateString())
            ->first();

        if (! $attendance || ! $attendance->check_in) {
            return redirect()->route('attendances.index')
                ->with('error', "Aucune arrivée pointée aujourd'hui pour cet employé.");
        }

        $attendance->update(['check_out' => $now->format('H:i:s')]);

        return redirect()->route('attendances.index')
            ->with('success', 'Sortie pointée à '.$now->format('H:i').'.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $month = $attendance->date->format('Y-m');
        $attendance->delete();

        return redirect()->route('attendances.index', ['month' => $month])
            ->with('success', 'Pointage supprimé.');
    }
}
