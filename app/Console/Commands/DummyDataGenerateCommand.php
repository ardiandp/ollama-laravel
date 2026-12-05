<?php

namespace App\Console\Commands;

use App\Services\DummyData\DummyDataReportService;
use App\Services\DummyData\MongoDBGeneratorService;
use App\Services\DummyData\MongoDBInitializerService;
use App\Services\DummyData\MySQLGeneratorService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DummyDataGenerateCommand extends Command
{
    protected $signature = 'app:dummy-generate
                            {--employees= : Number of employees to generate (default: 1000)}
                            {--logs= : Number of activity logs to generate (default: 5000)}
                            {--notifications= : Number of notifications to generate (default: 1000)}
                            {--database= : Database to generate data for: all, mysql, mongodb (default: all)}
                            {--migrate : Run MySQL migration before generating data}
                            {--fresh : Reset database before generating data}
                            {--force : Force the operation without confirmation}';

    protected $description = 'Generate dummy data for MySQL and MongoDB databases';

    public function handle(): int
    {
        $startTime = microtime(true);

        $validation = $this->validateEnvironment();
        if (! $validation['success']) {
            $this->components->error('Environment validation failed.');
            foreach ($validation['errors'] as $error) {
                $this->components->error("  - {$error}");
            }
            return self::FAILURE;
        }

        $this->components->info('Environment validation passed.');

        if ($this->option('fresh')) {
            if (! $this->option('force') && ! $this->confirmReset()) {
                $this->components->info('Reset cancelled.');
                return self::SUCCESS;
            }
            $this->performReset();
        }

        if ($this->option('migrate')) {
            $this->runMigration();
        }

        $database = $this->option('database') ?? 'all';
        $mongodbInitialization = null;

        if (in_array($database, ['all', 'mongodb'], true)) {
            $this->components->info('Initializing MongoDB collections and indexes...');
            $mongodbInitializer = new MongoDBInitializerService();
            $mongodbInitialization = $mongodbInitializer->initialize();

            if (! $mongodbInitialization['success']) {
                $this->components->error('MongoDB initialization failed.');
                foreach ($mongodbInitialization['errors'] as $error) {
                    $this->components->error("  - {$error}");
                }
            }
        }

        $employeeCount = (int) ($this->option('employees') ?? 1000);
        $logCount = (int) ($this->option('logs') ?? 5000);
        $notificationCount = (int) ($this->option('notifications') ?? 1000);

        if ($employeeCount < 1 || $logCount < 1 || $notificationCount < 1) {
            $this->components->error('Quantity parameters must be positive integers.');
            return self::FAILURE;
        }

        $mysqlResult = ['success' => true, 'departments' => 0, 'employees' => 0, 'employee_codes' => [], 'errors' => []];
        $mongodbResult = ['success' => true, 'activity_logs' => 0, 'notifications' => 0, 'errors' => []];

        if (in_array($database, ['all', 'mysql'], true)) {
            $this->components->info("Generating MySQL data ({$employeeCount} employees)...");
            $mysqlGenerator = new MySQLGeneratorService();
            $departmentCount = max(10, (int) ceil($employeeCount / 100));
            $mysqlResult = $mysqlGenerator->generate($employeeCount, $departmentCount);

            if (! $mysqlResult['success']) {
                $this->components->error('MySQL data generation failed.');
                foreach ($mysqlResult['errors'] as $error) {
                    $this->components->error("  - {$error}");
                }
            } else {
                $this->components->info("MySQL: {$mysqlResult['departments']} departments, {$mysqlResult['employees']} employees generated.");
            }
        }

        if (in_array($database, ['all', 'mongodb'], true)) {
            $this->components->info("Generating MongoDB data ({$logCount} logs, {$notificationCount} notifications)...");
            $mongodbGenerator = new MongoDBGeneratorService();
            $employeeCodes = $mysqlResult['employee_codes'] ?? [];
            $mongodbResult = $mongodbGenerator->generate($logCount, $notificationCount, $employeeCodes);

            if (! $mongodbResult['success']) {
                $this->components->error('MongoDB data generation failed.');
                foreach ($mongodbResult['errors'] as $error) {
                    $this->components->error("  - {$error}");
                }
            } else {
                $this->components->info("MongoDB: {$mongodbResult['activity_logs']} activity logs, {$mongodbResult['notifications']} notifications generated.");
            }
        }

        $executionTime = microtime(true) - $startTime;
        $reportService = new DummyDataReportService();
        $report = $reportService->generate($mysqlResult, $mongodbResult, $executionTime);
        $this->components->info($report);

        Log::info('Dummy data generation completed', [
            'mysql' => $mysqlResult,
            'mongodb' => $mongodbResult,
            'execution_time' => $executionTime,
        ]);

        $allSuccess = $mysqlResult['success'] && $mongodbResult['success'];

        if (in_array($database, ['mysql'], true)) {
            $allSuccess = $mysqlResult['success'];
        }

        if (in_array($database, ['mongodb'], true)) {
            $allSuccess = $mongodbResult['success'];
        }

        return $allSuccess ? self::SUCCESS : self::FAILURE;
    }

    protected function validateEnvironment(): array
    {
        $errors = [];

        try {
            DB::connection('mysql')->getPdo();
        } catch (Exception $e) {
            $errors[] = 'MySQL connection failed: ' . $this->sanitizeError($e->getMessage());
        }

        if (! extension_loaded('mongodb')) {
            $errors[] = 'PHP MongoDB extension is not loaded. Install ext-mongodb.';
        }

        if (! class_exists(\MongoDB\Driver\Manager::class)) {
            $errors[] = 'MongoDB PHP driver package is not installed.';
        }

        if (extension_loaded('mongodb') && class_exists(\MongoDB\Driver\Manager::class)) {
            try {
                $uri = config('database.connections.mongodb.options.uri', 'mongodb://127.0.0.1:27017');
                $manager = new \MongoDB\Driver\Manager($uri);
                $manager->executeCommand('admin', new \MongoDB\Driver\Command(['ping' => 1]));
            } catch (Exception $e) {
                $errors[] = 'MongoDB connection failed: ' . $this->sanitizeError($e->getMessage());
            }
        }

        $database = $this->option('database') ?? 'all';
        if (! in_array($database, ['all', 'mysql', 'mongodb'], true)) {
            $errors[] = "Invalid database parameter: '{$database}'. Use: all, mysql, or mongodb.";
        }

        return [
            'success' => empty($errors),
            'errors' => $errors,
        ];
    }

    protected function confirmReset(): bool
    {
        $this->components->warn('This will delete all dummy data from MySQL and MongoDB.');

        $handle = fopen('php://stdin', 'r');
        $this->components->info('Type "yes" to continue: ');
        $input = trim(fgets($handle));
        fclose($handle);

        return strtolower($input) === 'yes';
    }

    protected function performReset(): void
    {
        $this->components->info('Resetting MySQL database...');
        Artisan::call('migrate:fresh', ['--force' => true]);

        $this->components->info('Resetting MongoDB collections...');
        $mongodbGenerator = new MongoDBGeneratorService();
        $mongodbGenerator->reset();

        $this->components->info('Reset completed.');
    }

    protected function runMigration(): void
    {
        $this->components->info('Running MySQL migration...');
        Artisan::call('migrate', ['--force' => true]);
        $this->components->info('Migration completed.');
    }

    protected function sanitizeError(string $message): string
    {
        $sanitized = preg_replace('/(password|passwd|pwd)=[^\s&]+/i', '$1=***', $message);
        $sanitized = preg_replace('/(mongodb:\/\/)[^:]+:[^@]+@/i', '$1***:***@', $sanitized);

        return $sanitized;
    }
}