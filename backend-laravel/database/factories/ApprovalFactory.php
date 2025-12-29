<?php

namespace Database\Factories;

use App\Models\Approval;
use App\Models\Employee;
use App\Models\VacationRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApprovalFactory extends Factory
{
    protected $model = Approval::class;

    public function definition()
    {
        return [
            'request_type' => VacationRequest::class,
            'request_id' => function () { return VacationRequest::factory()->create()->id; },
            'role' => 'direct_manager',
            'approver_id' => Employee::factory(),
            'status' => 'pending',
            'comments' => null,
        ];
    }
}
