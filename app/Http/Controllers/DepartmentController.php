<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $departments = Department::query()
            ->withCount(['employees', 'activeEmployees'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('manager_name', 'like', $term));
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', [
            'departments' => $departments,
            'totalEmployees' => \App\Models\Employee::count(),
            'largest' => Department::withCount('employees')->orderByDesc('employees_count')->first(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('departments.create', ['department' => new Department(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $department = Department::create($this->validated($request));

        return redirect()->route('departments.index')
            ->with('success', 'Département '.$department->name.' créé.');
    }

    public function edit(Department $department): View
    {
        $this->authorizeAdmin();

        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $this->authorizeAdmin();

        $department->update($this->validated($request, $department));

        return redirect()->route('departments.index')
            ->with('success', 'Département '.$department->name.' mis à jour.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $this->authorizeAdmin();

        if ($department->employees()->exists()) {
            return redirect()->route('departments.index')
                ->with('error', 'Impossible de supprimer '.$department->name.' : des employés y sont encore rattachés.');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Département supprimé.');
    }

    private function validated(Request $request, ?Department $department = null): array
    {
        $id = $department?->id;

        return $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:departments,name,'.$id],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code,'.$id],
            'manager_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.unique' => 'Ce nom de département existe déjà.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'name.required' => 'Le nom du département est obligatoire.',
            'code.required' => 'Le code est obligatoire.',
        ]);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, "Seul un administrateur peut modifier les départements.");
    }
}
