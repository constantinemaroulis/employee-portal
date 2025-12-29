<?php

namespace Database\Factories;

use App\Models\VacationRequest;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class VacationRequestFactory extends Factory
{
    protected $model = VacationRequest::class;

    public function definition()
    {
        $start = $this->faker->dateTimeBetween('+1 days', '+30 days');
        $end = (clone $start)->modify('+2 days');
        return [
            'employee_id' => Employee::factory(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'days' => 3,
            'status' => 'pending',
        ];
    }
}
