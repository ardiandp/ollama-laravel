<?php

namespace Database\Seeders;

use App\Services\DummyData\MySQLGeneratorService;
use Illuminate\Database\Seeder;

class MySQLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employeeCount = (int) (config('dummy_generator.employees', 1000));
        $departmentCount = max(10, (int) ceil($employeeCount / 100));

        $generator = new MySQLGeneratorService();
        $generator->generate($employeeCount, $departmentCount);
    }
}
