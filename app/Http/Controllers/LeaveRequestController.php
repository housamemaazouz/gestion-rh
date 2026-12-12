<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');

        $leaves = LeaveRequest::query()
            ->with(['employee.department', 'decidedBy'])
            ->when($status && array_key_exists($status, LeaveRequest::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($request->filled('employee'), fn ($q) => $q->where('employee_id', $request->integer('employee')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->whereHas('employee', fn ($sub) => $sub->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('matricule', 'like', $term));
            })
            ->orderByRaw("CASE status WHEN 'en_attente' THEN 0 WHEN 'approuve' THEN 1 ELSE 2 END")
            ->orderByDesc('start_date')
            ->paginate(12)
            ->withQueryString();

        return view('leaves.index', [
            'leaves' => $leaves,
            'status' => $status,
            'employees' => Employee::orderBy('last_name')->get(),
            'types' => LeaveRequest::TYPE_LABELS,
            'counts' => [
                'all' => LeaveRequest::count(),
                'en_attente' => LeaveRequest::pending()->count(),
                'approuve' => LeaveRequest::approved()->count(),
                'refuse' => LeaveRequest::where('status', 'refuse')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return view('leaves.create', [
            'leave' => new LeaveRequest([
                'type' => 'Conge annuel',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(2)->toDateString(),
                'employee_id' => $request->integer('employee') ?: null,
            ]),
            'employees' => Employee::active()->orderBy('last_name')->get(),
            'types' => LeaveRequest::TYPE_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'type' => ['required', 'in:'.implode(',', LeaveRequest::TYPES)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ], [
            'employee_id.required' => 'Choisissez un employé.',
            'start_date.required' => 'La date de début est obligatoire.',
            'end_date.after_or_equal' => 'La date de fin doit être après la date de début.',
        ]);

        $data['days'] = LeaveRequest::countDays($data['start_date'], $data['end_date']);
        $data['status'] = 'en_attente';

        $leave = LeaveRequest::create($data);
        $leave->load('employee');

        $balance = $leave->employee->leaveBalance();

        $message = 'Demande de congé enregistrée pour '.$leave->employee->full_name.' ('.$data['days'].' jour(s)).';

        if ($leave->type === 'Conge annuel' && $data['days'] > $balance['remaining']) {
            return redirect()->route('leaves.index')
                ->with('success', $message)
                ->with('warning', 'Attention : le solde restant de '.$leave->employee->full_name.' est de '.$balance['remaining'].' jour(s).');
        }

        return redirect()->route('leaves.index')->with('success', $message);
    }

    public function approve(Request $request, LeaveRequest $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'approuve',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
            'decision_comment' => $request->input('decision_comment'),
        ]);

        return redirect()->back()->with('success', 'Congé approuvé pour '.$leave->employee->full_name.'.');
    }

    public function reject(Request $request, LeaveRequest $leave): RedirectResponse
    {
        $data = $request->validate([
            'decision_comment' => ['nullable', 'string', 'max:500'],
        ]);

        $leave->update([
            'status' => 'refuse',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
            'decision_comment' => $data['decision_comment'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Congé refusé pour '.$leave->employee->full_name.'.');
    }

    public function destroy(LeaveRequest $leave): RedirectResponse
    {
        $leave->delete();

        return redirect()->route('leaves.index')->with('success', 'Demande de congé supprimée.');
    }
}
