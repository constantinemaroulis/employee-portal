<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Employee;
use App\Models\VacationRequest;

class VacationRequestTest extends TestCase
{
    public function test_creating_vacation_request_stores_record()
    {
        $emp = Employee::factory()->create();

        $payload = ['employee_id' => $emp->id, 'start_date' => now()->toDateString(), 'end_date' => now()->addDays(2)->toDateString(), 'days' => 3];

        $vac = VacationRequest::create($payload);

        $this->assertDatabaseHas('vacation_requests', ['id' => $vac->id, 'employee_id' => $emp->id]);
    }
}
