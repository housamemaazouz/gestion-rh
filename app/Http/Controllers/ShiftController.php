<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function index(Request $request): View
    {
        $start = $request->filled('week')
            ? Carbon::parse($request->input('week'))->startOfWeek()
            : Carbon::today()->startOfWeek();

        $days = collect(range(0, 6))->map(fn ($i) => $start->copy()->addDays($i));

        $employees = Employee::query()
            ->with('department')
            ->active()
            ->when($request->filled('department'), fn ($q) => $q->where('department_id', $request->integer('department')))
            ->when($request->filled('employee'), fn ($q) => $q->where('id', $request->integer('employee')))
            ->orderBy('last_name')
            ->get();

        $shifts = Shift::whereIn('employee_id', $employees->pluck('id'))
            ->whereBetween('date', [$start->toDateString(), $start->copy()->addDays(6)->toDateString()])
            ->get()
            ->keyBy(fn (Shift $shift) => $shift->employee_id.'|'.$shift->date->toDateString());

        return view('shifts.index', [
            'days' => $days,
            'employees' => $employees,
            'shifts' => $shifts,
            'start' => $start,
            'departments' => Department::orderBy('name')->get(),
            'allEmployees' => Employee::active()->orderBy('last_name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('shifts.create', [
            'shift' => new Shift([
                'date' => $request->input('date', now()->toDateString()),
                'type' => 'Matin',
                'start_time' => '09:00',
                'end_time' => '17:00',
            ]),
            'employees' => Employee::active()->with('department')->orderBy('last_name')->get(),
            'types' => Shift::TYPE_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $shift = Shift::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'date' => $data['date']],
            $data
        );

        return redirect()->route('shifts.index', ['week' => $shift->date->toDateString()])
            ->with('success', 'Planning enregistré pour '.$shift->employee->full_name.' le '.$shift->date->format('d/m/Y').'.');
    }

    public function edit(Shift $shift): View
    {
        return view('shifts.edit', [
            'shift' => $shift,
            'employees' => Employee::active()->with('department')->orderBy('last_name')->get(),
            'types' => Shift::TYPE_LABELS,
        ]);
    }

    public function update(Request $request, Shift $shift): RedirectResponse
    {
        $data = $this->validated($request, $shift);

        $shift->update($data);

        return redirect()->route('shifts.index', ['week' => $shift->date->toDateString()])
            ->with('success', 'Shift mis à jour.');
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        $week = $shift->date->toDateString();
        $shift->delete();

        return redirect()->route('shifts.index', ['week' => $week])
            ->with('success', 'Shift supprimé du planning.');
    }

    private function validated(Request $request, ?Shift $shift = null): array
    {
        $rules = [
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:Matin,Apres-midi,Nuit,Repos'],
            'start_time' => ['nullable', 'date_format:H:i', 'required_unless:type,Repos'],
            'end_time' => ['nullable', 'date_format:H:i', 'required_unless:type,Repos'],
            'location' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        $data = $request->validate($rules, [
            'employee_id.required' => 'Choisissez un employé.',
            'date.required' => 'La date est obligatoire.',
            'start_time.required_unless' => "L'heure de début est obligatoire.",
            'end_time.required_unless' => "L'heure de fin est obligatoire.",
            'end_time.after' => "L'heure de fin doit être après l'heure de début.",
        ]);

        // Un shift de nuit peut se terminer le lendemain (ex. 22:00 -> 06:00).
        if ($data['type'] !== 'Repos' && $data['type'] !== 'Nuit'
            && $data['start_time'] && $data['end_time'] && $data['end_time'] <= $data['start_time']) {
            throw ValidationException::withMessages([
                'end_time' => "L'heure de fin doit être après l'heure de début (sauf pour un shift de nuit).",
            ]);
        }

        if ($data['type'] === 'Repos') {
            $data['start_time'] = null;
            $data['end_time'] = null;
        }

        return $data;
    }
}
