<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * The current model being handled by the factory.
     *
     * @var class-string
     */
    protected $model = Department::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'department_code' => fake()->unique()->bothify('DEPT'.fake()->numberBetween(100000, 999999)),
            'department_name' => fake()->unique()->company(),
            'description' => fake()->sentence(),
        ];
    }
}
