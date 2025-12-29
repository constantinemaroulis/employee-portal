<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'manager_id' => null,
            'office_manager_id' => null,
            'is_ceo' => false,
            'yearly_salary' => $this->faker->numberBetween(50000,150000),
        ];
    }
}
