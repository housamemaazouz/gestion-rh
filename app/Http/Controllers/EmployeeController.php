<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::query()
            ->with('department')
            ->search($request->input('q'))
            ->when($request->filled('department'), fn ($q) => $q->where('department_id', $request->integer('department')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('contract'), fn ($q) => $q->where('contract_type', $request->input('contract')))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'summary' => [
                'total' => Employee::count(),
                'active' => Employee::where('status', 'actif')->count(),
                'inactive' => Employee::where('status', 'inactif')->count(),
                'suspended' => Employee::where('status', 'suspendu')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('employees.create', [
            'employee' => new Employee([
                'status' => 'actif',
                'contract_type' => 'CDI',
                'annual_leave_days' => 18,
                'hire_date' => now()->toDateString(),
                'matricule' => $this->suggestMatricule(),
            ]),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $this->validated($request);
        $data['photo_path'] = $this->storePhoto($request);

        $employee = Employee::create($data);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employé '.$employee->full_name.' créé avec succès.');
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department', 'certificates.issuedBy']);

        $year = (int) now()->year;

        return view('employees.show', [
            'employee' => $employee,
            'balance' => $employee->leaveBalance($year),
            'leaves' => $employee->leaveRequests()->orderByDesc('start_date')->limit(8)->get(),
            'attendances' => $employee->attendances()->orderByDesc('date')->limit(10)->get(),
            'shifts' => $employee->shifts()->where('date', '>=', now()->toDateString())
                ->orderBy('date')->limit(8)->get(),
            'attendanceSummary' => [
                'present' => $employee->attendances()->whereMonth('date', now()->month)->whereIn('status', ['present', 'retard', 'teletravail'])->count(),
                'absent' => $employee->attendances()->whereMonth('date', now()->month)->where('status', 'absent')->count(),
                'leave' => $employee->attendances()->whereMonth('date', now()->month)->where('status', 'conge')->count(),
            ],
        ]);
    }

    public function edit(Employee $employee): View
    {
        $this->authorizeAdmin();

        return view('employees.edit', [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $this->validated($request, $employee);

        if ($photo = $this->storePhoto($request)) {
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            $data['photo_path'] = $photo;
        }

        $employee->update($data);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Fiche de '.$employee->full_name.' mise à jour.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->authorizeAdmin();

        $name = $employee->full_name;
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employé '.$name.' supprimé.');
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        $id = $employee?->id;

        return $request->validate([
            'matricule' => ['required', 'string', 'max:20', 'unique:employees,matricule,'.$id],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:150', 'unique:employees,email,'.$id],
            'phone' => ['nullable', 'string', 'max:30'],
            'position' => ['required', 'string', 'max:120'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'contract_type' => ['required', 'in:CDI,CDD,Stage,Interim'],
            'hire_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:hire_date'],
            'status' => ['required', 'in:actif,inactif,suspendu'],
            'annual_leave_days' => ['required', 'integer', 'min:0', 'max:60'],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'matricule.unique' => 'Ce matricule est déjà utilisé.',
            'email.unique' => 'Cet e-mail est déjà utilisé par un autre employé.',
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required' => 'Le nom est obligatoire.',
            'position.required' => 'Le poste est obligatoire.',
            'hire_date.required' => "La date d'embauche est obligatoire.",
            'end_date.after_or_equal' => "La date de fin doit être postérieure à la date d'embauche.",
            'photo.image' => 'La photo doit être une image.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);
    }

    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        return $request->file('photo')->store('employees', 'public');
    }

    private function suggestMatricule(): string
    {
        $last = Employee::orderByDesc('id')->value('matricule');
        $number = 1;

        if ($last && preg_match('/(\d+)$/', $last, $matches)) {
            $number = (int) $matches[1] + 1;
        }

        return 'EMP-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, "Seul un administrateur peut modifier la fiche des employés.");
    }
}
