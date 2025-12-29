<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Employee;
use App\Models\VacationRequest;
use App\Models\Approval;

class ApprovalActionTest extends TestCase
{
    public function test_only_assigned_approver_can_act()
    {
        $employee = Employee::factory()->create();
        $approver = Employee::factory()->create();

        $vac = VacationRequest::create(['employee_id' => $employee->id, 'start_date' => now()->toDateString(), 'end_date' => now()->addDays(2)->toDateString(), 'days' => 3]);

        $approval = Approval::create(['request_type' => VacationRequest::class, 'request_id' => $vac->id, 'role' => 'direct_manager', 'approver_id' => $approver->id, 'status' => 'pending']);

        $other = Employee::factory()->create();
        $this->actingAs($other)->postJson('/api/approvals/'.$approval->id.'/action', ['action' => 'approved'])->assertStatus(403);

        $this->actingAs($approver)->postJson('/api/approvals/'.$approval->id.'/action', ['action' => 'approved'])->assertStatus(200);
    }
}
