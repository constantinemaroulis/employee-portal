<?php

namespace Database\Factories;

use App\Models\Paystub;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaystubFactory extends Factory
{
    protected $model = Paystub::class;

    public function definition()
    {
        return [
            'employee_id' => Employee::factory(),
            'payroll_id' => $this->faker->uuid,
            'pay_date' => $this->faker->date(),
            'gross' => $this->faker->randomFloat(2, 2000, 8000),
            'net' => $this->faker->randomFloat(2, 1500, 7000),
            'taxes' => ['federal' => $this->faker->randomFloat(2, 100, 600)],
            'pdf_path' => null,
        ];
    }
}
