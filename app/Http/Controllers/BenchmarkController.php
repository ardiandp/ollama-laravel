<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Services\DummyData\BenchmarkDataHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BenchmarkController extends Controller
{
    use BenchmarkDataHelper;
    public function index(Request $request)
    {
        $iterations = (int) $request->get('iterations', 5);
        $iterations = max(1, min($iterations, 50));

        $results = [
            'mysql' => [],
            'mongodb' => [],
            'iterations' => $iterations,
        ];

        if ($request->has('run')) {
            $results = $this->runBenchmark($iterations);
        }

        return view('benchmark', [
            'mysql' => $results['mysql'],
            'mongodb' => $results['mongodb'],
            'iterations' => $results['iterations'],
            'request' => $request,
        ]);
    }

    protected function runBenchmark(int $iterations): array
    {
        $results = [
            'mysql' => [],
            'mongodb' => [],
            'iterations' => $iterations,
        ];

        $scenarios = [
            'select_all_departments' => fn () => $this->mysqlSelectAllDepartments(),
            'select_all_employees' => fn () => $this->mysqlSelectAllEmployees(),
            'select_employee_with_department' => fn () => $this->mysqlSelectEmployeeWithDepartment(),
            'select_activity_logs' => fn () => $this->mysqlSelectActivityLogs(),
            'select_notifications' => fn () => $this->mysqlSelectNotifications(),
        ];

        $mongoScenarios = [
            'select_all_activity_logs' => fn () => $this->mongoSelectAllActivityLogs(),
            'select_all_notifications' => fn () => $this->mongoSelectAllNotifications(),
            'select_activity_logs_by_user' => fn () => $this->mongoSelectActivityLogsByUser(),
            'select_notifications_by_user' => fn () => $this->mongoSelectNotificationsByUser(),
            'select_activity_logs_by_activity' => fn () => $this->mongoSelectActivityLogsByActivity(),
        ];

        foreach ($scenarios as $name => $callback) {
            $times = [];
            for ($i = 0; $i < $iterations; $i++) {
                $start = microtime(true);
                $callback();
                $times[] = (microtime(true) - $start) * 1000;
            }
            $results['mysql'][$name] = $this->summarizeTimes($name, $times);
        }

        foreach ($mongoScenarios as $name => $callback) {
            $times = [];
            for ($i = 0; $i < $iterations; $i++) {
                $start = microtime(true);
                $callback();
                $times[] = (microtime(true) - $start) * 1000;
            }
            $results['mongodb'][$name] = $this->summarizeTimes($name, $times);
        }

        return $results;
    }

    protected function mysqlSelectAllDepartments(): void
    {
        Department::all();
    }

    protected function mysqlSelectAllEmployees(): void
    {
        Employee::all();
    }

    protected function mysqlSelectEmployeeWithDepartment(): void
    {
        Employee::with('department')->first();
    }

    protected function mysqlSelectActivityLogs(): void
    {
        DB::connection('mysql')->table('employees')->limit(100)->get();
    }

    protected function mysqlSelectNotifications(): void
    {
        DB::connection('mysql')->table('departments')->limit(100)->get();
    }

    protected function mongoSelectAllActivityLogs(): void
    {
        ActivityLog::all();
    }

    protected function mongoSelectAllNotifications(): void
    {
        Notification::all();
    }

    public function tableBenchmark(Request $request)
    {
        $recordSizes = [1000, 10000, 20000];
        $operations = ['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'SUM()', 'COUNT()'];

        $selectedSize = (int) $request->get('record_size', 1000);
        if (! in_array($selectedSize, $recordSizes, true)) {
            $selectedSize = 1000;
        }

        $results = [
            'record_size' => $selectedSize,
            'record_sizes' => $recordSizes,
            'operations' => $operations,
            'data' => [],
        ];

        if ($request->has('run_table')) {
            $results['data'] = $this->runTableBenchmark($selectedSize, $operations);
        }

        return view('benchmark_table', $results);
    }

    protected function runTableBenchmark(int $recordSize, array $operations): array
    {
        $data = [];

        $this->ensureBenchmarkData($recordSize);

        foreach ($operations as $operation) {
            $mysqlTime = $this->benchmarkMySQLOperation($operation, $recordSize);
            $mongoTime = $this->benchmarkMongoDBOperation($operation, $recordSize);

            $diffPercent = $mysqlTime > 0
                ? round((($mongoTime - $mysqlTime) / $mysqlTime) * 100, 2)
                : 0;

            $data[] = [
                'operation' => $operation,
                'record_size' => $recordSize,
                'mysql_ms' => round($mysqlTime, 4),
                'mongodb_ms' => round($mongoTime, 4),
                'diff_percent' => $diffPercent,
            ];
        }

        return $data;
    }

    protected function ensureBenchmarkData(int $recordSize): void
    {
        $existingEmployees = Employee::count();
        if ($existingEmployees < $recordSize) {
            try {
                Employee::factory()->count($recordSize - $existingEmployees)->create();
            } catch (\Exception $e) {
                // Handle duplicate key errors gracefully for benchmark
                Log::warning('Benchmark employee generation partial: ' . $e->getMessage());
            }
        }

        $existingDepartments = Department::count();
        if ($existingDepartments < 10) {
            try {
                Department::factory()->count(10 - $existingDepartments)->create();
            } catch (\Exception $e) {
                Log::warning('Benchmark department generation partial: ' . $e->getMessage());
            }
        }

        $existingLogs = ActivityLog::count();
        if ($existingLogs < $recordSize) {
            $employeeCodes = Employee::pluck('employee_code')->all();
            if (empty($employeeCodes)) {
                $employeeCodes = ['EMP0001'];
            }
            $this->mongoGenerateActivityLogs($recordSize - $existingLogs, $employeeCodes);
        }

        $existingNotifs = Notification::count();
        if ($existingNotifs < $recordSize) {
            $employeeCodes = Employee::pluck('employee_code')->all();
            if (empty($employeeCodes)) {
                $employeeCodes = ['EMP0001'];
            }
            $this->mongoGenerateNotifications($recordSize - $existingNotifs, $employeeCodes);
        }
    }

    protected function benchmarkMySQLOperation(string $operation, int $recordSize): float
    {
        $start = microtime(true);

        switch ($operation) {
            case 'SELECT':
                Employee::where('id', 1)->first();
                break;
            case 'INSERT':
                try {
                    Employee::factory()->create();
                } catch (\Exception $e) {
                    Log::warning('Benchmark MySQL INSERT failed: ' . $e->getMessage());
                }
                break;
            case 'UPDATE':
                $emp = Employee::first();
                if ($emp) {
                    $emp->update(['position' => 'Updated Position']);
                }
                break;
            case 'DELETE':
                $emp = Employee::orderByDesc('id')->first();
                if ($emp) {
                    $emp->delete();
                }
                break;
            case 'SUM()':
                DB::connection('mysql')->table('employees')->sum('salary');
                break;
            case 'COUNT()':
                DB::connection('mysql')->table('employees')->count();
                break;
        }

        return (microtime(true) - $start) * 1000;
    }

    protected function benchmarkMongoDBOperation(string $operation, int $recordSize): float
    {
        $start = microtime(true);

        switch ($operation) {
            case 'SELECT':
                ActivityLog::where('user_id', 1)->first();
                break;
            case 'INSERT':
                ActivityLog::create([
                    'user_id' => 1,
                    'employee_code' => 'EMP0001',
                    'activity' => 'BENCHMARK',
                    'description' => 'Benchmark insert test',
                    'metadata' => ['source' => 'benchmark'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                break;
            case 'UPDATE':
                $log = ActivityLog::first();
                if ($log) {
                    $log->update(['description' => 'Updated by benchmark']);
                }
                break;
            case 'DELETE':
                $log = ActivityLog::orderByDesc('created_at')->first();
                if ($log) {
                    $log->delete();
                }
                break;
            case 'SUM()':
                ActivityLog::get()->sum('user_id');
                break;
            case 'COUNT()':
                ActivityLog::count();
                break;
        }

        return (microtime(true) - $start) * 1000;
    }

    protected function mongoSelectActivityLogsByUser(): void
    {
        ActivityLog::where('user_id', 1)->get();
    }

    protected function mongoSelectNotificationsByUser(): void
    {
        Notification::where('user_id', 1)->get();
    }

    protected function mongoSelectActivityLogsByActivity(): void
    {
        ActivityLog::where('activity', 'LOGIN')->get();
    }

    protected function summarizeTimes(string $name, array $times): array
    {
        return [
            'name' => $name,
            'min' => round(min($times), 4),
            'max' => round(max($times), 4),
            'avg' => round(array_sum($times) / count($times), 4),
            'total' => round(array_sum($times), 4),
            'times' => array_map(fn ($t) => round($t, 4), $times),
        ];
    }
}
