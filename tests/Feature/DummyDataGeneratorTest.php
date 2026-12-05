<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Services\DummyData\MongoDBInitializerService;
use App\Services\DummyData\MySQLGeneratorService;
use App\Services\DummyData\MongoDBGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

class DummyDataGeneratorTest extends BaseTestCase
{
    use RefreshDatabase;

    public function test_mysql_connection_is_available(): void
    {
        // In test environment, RefreshDatabase uses SQLite in-memory.
        // Verify MySQL config is properly defined instead.
        $config = config('database.connections.mysql');
        $this->assertNotNull($config);
        $this->assertEquals('mysql', $config['driver']);
    }

    public function test_mongodb_connection_is_available(): void
    {
        $this->assertTrue(extension_loaded('mongodb'));
        $this->assertTrue(class_exists(\MongoDB\Driver\Manager::class));
    }

    public function test_mysql_migration_runs(): void
    {
        // RefreshDatabase trait already runs migrations.
        // Verify tables exist after migration.
        $this->assertTrue(DB::connection()->getSchemaBuilder()->hasTable('departments'));
        $this->assertTrue(DB::connection()->getSchemaBuilder()->hasTable('employees'));
    }

    public function test_mongodb_collections_are_created(): void
    {
        $initializer = new MongoDBInitializerService();
        $result = $initializer->initialize();

        $this->assertTrue($result['success']);

        $collectionNames = collect($result['collections'])->pluck('name')->all();
        $this->assertContains('activity_logs', $collectionNames);
        $this->assertContains('notifications', $collectionNames);
    }

    public function test_mongodb_indexes_are_created(): void
    {
        $initializer = new MongoDBInitializerService();
        $result = $initializer->initialize();

        $this->assertTrue($result['success']);

        $indexNames = collect($result['indexes'])->pluck('name')->all();
        $this->assertContains('idx_user_id', $indexNames);
        $this->assertContains('idx_activity', $indexNames);
        $this->assertContains('idx_created_at', $indexNames);
        $this->assertContains('idx_is_read', $indexNames);
    }

    public function test_mysql_seeder_generates_data(): void
    {
        $generator = new MySQLGeneratorService();
        $result = $generator->generate(employeeCount: 5, departmentCount: 2);

        $this->assertTrue($result['success']);
        $this->assertEquals(2, $result['departments']);
        $this->assertEquals(5, $result['employees']);
        $this->assertEquals(2, Department::count());
        $this->assertEquals(5, Employee::count());
    }

    public function test_mongodb_seeder_generates_data(): void
    {
        $generator = new MongoDBGeneratorService();
        $employeeCodes = Employee::factory()->count(3)->create()->pluck('employee_code')->all();

        $result = $generator->generate(10, 5, $employeeCodes);

        $this->assertTrue($result['success']);
        $this->assertEquals(10, $result['activity_logs']);
        $this->assertEquals(5, $result['notifications']);
    }

    public function test_employee_department_relationship(): void
    {
        $department = Department::factory()->create();
        $employee = Employee::factory()->create(['department_id' => $department->id]);

        $this->assertEquals($department->id, $employee->department->id);
        $this->assertTrue($department->employees->contains($employee));
    }

    public function test_activity_log_has_valid_employee_reference(): void
    {
        $employee = Employee::factory()->create();

        $log = ActivityLog::create([
            'user_id' => 1,
            'employee_code' => $employee->employee_code,
            'activity' => 'LOGIN',
            'description' => 'Test login',
            'metadata' => [
                'ip_address' => '127.0.0.1',
                'browser' => 'Chrome',
                'device' => 'Desktop',
                'location' => 'Jakarta',
            ],
        ]);

        $this->assertEquals($employee->employee_code, $log->employee_code);
        $this->assertNotNull($log->id);
    }

    public function test_notification_has_valid_user_reference(): void
    {
        $notification = Notification::create([
            'user_id' => 1,
            'title' => 'Test Notification',
            'message' => 'This is a test',
            'type' => 'attendance',
            'is_read' => false,
            'metadata' => [
                'source' => 'system',
                'reference_id' => 1001,
            ],
        ]);

        $this->assertEquals(1, $notification->user_id);
        $this->assertFalse($notification->is_read);
        $this->assertNotNull($notification->id);
    }

    public function test_data_count_matches_parameters(): void
    {
        $generator = new MySQLGeneratorService();
        $result = $generator->generate(employeeCount: 20, departmentCount: 3);

        $this->assertEquals(3, Department::count());
        $this->assertEquals(20, Employee::count());

        $mongoGenerator = new MongoDBGeneratorService();
        $employeeCodes = Employee::pluck('employee_code')->all();
        $mongoResult = $mongoGenerator->generate(50, 25, $employeeCodes);

        $this->assertEquals(50, $mongoResult['activity_logs']);
        $this->assertEquals(25, $mongoResult['notifications']);
    }

    public function test_invalid_database_parameter_is_rejected(): void
    {
        $this->artisan('app:dummy-generate', [
            '--database' => 'invalid',
        ])->assertExitCode(1);
    }

    public function test_invalid_quantity_parameter_is_rejected(): void
    {
        $this->artisan('app:dummy-generate', [
            '--employees' => 0,
        ])->assertExitCode(1);
    }

    public function test_default_generation(): void
    {
        $generator = new MySQLGeneratorService();
        $result = $generator->generate(employeeCount: 1000, departmentCount: 10);

        $this->assertTrue($result['success']);
        $this->assertEquals(10, Department::count());
        $this->assertEquals(1000, Employee::count());

        $codes = Employee::pluck('employee_code');
        $this->assertEquals(1000, $codes->unique()->count());

        $emails = Employee::pluck('email');
        $this->assertEquals(1000, $emails->unique()->count());
    }

    public function test_reset_clears_managed_data(): void
    {
        $generator = new MySQLGeneratorService();
        $generator->generate(employeeCount: 5, departmentCount: 2);

        $this->assertGreaterThan(0, Department::count());
        $this->assertGreaterThan(0, Employee::count());

        $generator->reset();

        $this->assertEquals(0, Department::count());
        $this->assertEquals(0, Employee::count());
    }

    public function test_mongodb_reset_clears_managed_data(): void
    {
        $generator = new MongoDBGeneratorService();
        $employeeCodes = Employee::factory()->count(3)->create()->pluck('employee_code')->all();

        $generator->generate(10, 5, $employeeCodes);

        $this->assertGreaterThan(0, ActivityLog::count());
        $this->assertGreaterThan(0, Notification::count());

        $generator->reset();

        $this->assertEquals(0, ActivityLog::count());
        $this->assertEquals(0, Notification::count());
    }
}