<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BenchmarkController extends Controller
{
    /**
     * Show the benchmark comparison page between MySQL and MongoDB.
     */
    public function index(Request $request)
    {
        $iterations = (int) $request->get('iterations', 5);
        $iterations = max(1, min($iterations, 50));

        $results = [
            'mysql' => [],
            'mongodb' => [],
            'iterations' => $iterations,
        ];

        // Only run benchmark if explicitly requested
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

    /**
     * Run benchmark queries on both databases and measure execution time.
     *
     * @param  int  $iterations
     * @return array
     */
    protected function runBenchmark(int $iterations): array
    {
        $results = [
            'mysql' => [],
            'mongodb' => [],
            'iterations' => $iterations,
        ];

        // Define benchmark scenarios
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

        // Run MySQL benchmarks
        foreach ($scenarios as $name => $callback) {
            $times = [];
            for ($i = 0; $i < $iterations; $i++) {
                $start = microtime(true);
                $callback();
                $times[] = (microtime(true) - $start) * 1000; // convert to ms
            }
            $results['mysql'][$name] = $this->summarizeTimes($name, $times);
        }

        // Run MongoDB benchmarks
        foreach ($mongoScenarios as $name => $callback) {
            $times = [];
            for ($i = 0; $i < $iterations; $i++) {
                $start = microtime(true);
                $callback();
                $times[] = (microtime(true) - $start) * 1000; // convert to ms
            }
            $results['mongodb'][$name] = $this->summarizeTimes($name, $times);
        }

        return $results;
    }

    /**
     * Summarize execution times.
     */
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

    // MySQL Queries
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

    // MongoDB Queries
    protected function mongoSelectAllActivityLogs(): void
    {
        ActivityLog::all();
    }

    protected function mongoSelectAllNotifications(): void
    {
        Notification::all();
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
}
