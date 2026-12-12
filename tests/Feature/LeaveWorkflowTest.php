<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_days_are_counted_inclusively(): void
    {
        $this->assertSame(1, LeaveRequest::countDays('2026-03-02', '2026-03-02'));
        $this->assertSame(5, LeaveRequest::countDays('2026-03-02', '2026-03-06'));
    }

    public function test_a_leave_request_is_created_pending(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $employee = Employee::where('status', 'actif')->firstOrFail();

        $this->actingAs($admin)->post('/leaves', [
            'employee_id' => $employee->id,
            'type' => 'Conge annuel',
            'start_date' => '2026-04-06',
            'end_date' => '2026-04-10',
            'reason' => 'Congé de printemps',
        ])->assertRedirect(route('leaves.index'));

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $employee->id,
            'days' => 5,
            'status' => 'en_attente',
        ]);
    }

    public function test_manager_can_approve_a_leave_request(): void
    {
        $manager = User::where('role', 'manager')->firstOrFail();
        $leave = LeaveRequest::where('status', 'en_attente')->firstOrFail();

        $this->actingAs($manager)->post("/leaves/{$leave->id}/approve")->assertRedirect();

        $leave->refresh();
        $this->assertSame('approuve', $leave->status);
        $this->assertSame($manager->id, $leave->decided_by);
    }

    public function test_manager_can_reject_a_leave_request_with_a_comment(): void
    {
        $manager = User::where('role', 'manager')->firstOrFail();
        $leave = LeaveRequest::where('status', 'en_attente')->firstOrFail();

        $this->actingAs($manager)->post("/leaves/{$leave->id}/reject", [
            'decision_comment' => 'Effectif insuffisant.',
        ])->assertRedirect();

        $leave->refresh();
        $this->assertSame('refuse', $leave->status);
        $this->assertSame('Effectif insuffisant.', $leave->decision_comment);
    }
}
