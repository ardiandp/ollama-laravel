<?php

namespace App\Services\DummyData;

use App\Models\Department;
use App\Models\Employee;
use Exception;
use Illuminate\Support\Facades\Log;

class MySQLGeneratorService
{
    /**
     * Generate departments and employees in MySQL.
     *
     * @param  int  $employeeCount
     * @param  int  $departmentCount
     * @return array<string, mixed>
     */
    public function generate(int $employeeCount = 1000, int $departmentCount = 10): array
    {
        $result = [
            'success' => true,
            'departments' => 0,
            'employees' => 0,
            'employee_codes' => [],
            'errors' => [],
        ];

        try {
            // Generate departments first
            $departments = Department::factory()->count($departmentCount)->create();
            $result['departments'] = $departments->count();

            Log::info("Generated {$result['departments']} departments");

            // Generate employees
            $employees = Employee::factory()->count($employeeCount)->create();
            $result['employees'] = $employees->count();

            // Collect employee codes for MongoDB references
            $result['employee_codes'] = $employees->pluck('employee_code')->all();

            Log::info("Generated {$result['employees']} employees");

        } catch (Exception $e) {
            $result['success'] = false;
            $result['errors'][] = 'MySQL generation failed: ' . $e->getMessage();
            Log::error('MySQL generation failed', ['error' => $e->getMessage()]);
        }

        return $result;
    }

    /**
     * Reset MySQL data managed by this generator.
     *
     * @return void
     */
    public function reset(): void
    {
        Employee::truncate();
        Department::truncate();
    }
}
