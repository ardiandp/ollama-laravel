<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * The current model being handled by the factory.
     *
     * @var class-string
     */
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_code' => fake()->unique()->bothify('EMP'.fake()->numberBetween(100000, 999999)),
            'department_id' => Department::inRandomOrder()->first()->id ?? Department::factory()->create()->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'gender' => fake()->randomElement(['L', 'P']),
            'address' => fake()->address(),
            'position' => fake()->jobTitle(),
            'employment_status' => fake()->randomElement(['permanent', 'contract', 'probation']),
            'salary' => fake()->randomElement([5000000, 7500000, 10000000, 12500000, 15000000]),
            'join_date' => fake()->dateTimeBetween('-5 years', 'today')->format('Y-m-d'),
        ];
    }
}
