<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_can_create_an_employee(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $department = Department::firstOrFail();

        $response = $this->actingAs($admin)->post('/employees', [
            'matricule' => 'EMP-5000',
            'first_name' => 'Amine',
            'last_name' => 'Nouveau',
            'email' => 'amine.nouveau@atlas-industries.ma',
            'position' => 'Chargé de projet',
            'department_id' => $department->id,
            'contract_type' => 'CDI',
            'hire_date' => '2026-01-05',
            'status' => 'actif',
            'annual_leave_days' => 18,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('employees', ['matricule' => 'EMP-5000', 'position' => 'Chargé de projet']);
    }

    public function test_matricule_must_be_unique(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $existing = Employee::firstOrFail();

        $this->actingAs($admin)->post('/employees', [
            'matricule' => $existing->matricule,
            'first_name' => 'Doublon',
            'last_name' => 'Test',
            'position' => 'Test',
            'contract_type' => 'CDI',
            'hire_date' => '2026-01-05',
            'status' => 'actif',
            'annual_leave_days' => 18,
        ])->assertSessionHasErrors('matricule');
    }

    public function test_manager_cannot_create_an_employee(): void
    {
        $manager = User::where('role', 'manager')->firstOrFail();

        $this->actingAs($manager)->get('/employees/create')->assertForbidden();
    }

    public function test_manager_can_view_employee_list(): void
    {
        $manager = User::where('role', 'manager')->firstOrFail();

        $this->actingAs($manager)->get('/employees')->assertOk();
    }
}
