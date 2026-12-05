<?php

namespace App\Services\DummyData;

class DummyDataReportService
{
    /**
     * Generate an execution report.
     *
     * @param  array<string, mixed>  $mysqlResult
     * @param  array<string, mixed>  $mongodbResult
     * @param  float  $executionTime
     * @return string
     */
    public function generate(array $mysqlResult, array $mongodbResult, float $executionTime): string
    {
        $lines = [];
        $lines[] = '';
        $lines[] = '========================================';
        $lines[] = '   Dummy Data Generation Completed';
        $lines[] = '========================================';
        $lines[] = '';
        $lines[] = 'MySQL:';
        $lines[] = '  - Departments: ' . ($mysqlResult['departments'] ?? 0);
        $lines[] = '  - Employees: ' . ($mysqlResult['employees'] ?? 0);
        $lines[] = '';
        $lines[] = 'MongoDB:';
        $lines[] = '  - Activity Logs: ' . ($mongodbResult['activity_logs'] ?? 0);
        $lines[] = '  - Notifications: ' . ($mongodbResult['notifications'] ?? 0);
        $lines[] = '';
        $lines[] = 'Status:';
        $mysqlStatus = $mysqlResult['success'] ? 'SUCCESS' : 'FAILED';
        $mongodbStatus = $mongodbResult['success'] ? 'SUCCESS' : 'FAILED';
        $lines[] = '  - MySQL: ' . $mysqlStatus;
        $lines[] = '  - MongoDB: ' . $mongodbStatus;
        $lines[] = '';
        $lines[] = sprintf('Execution Time: %.2f seconds', $executionTime);
        $lines[] = '';

        if (! $mysqlResult['success'] || ! $mongodbResult['success']) {
            $lines[] = 'WARNING: One or more databases failed. Partial results reported.';
            $lines[] = '';

            if (! empty($mysqlResult['errors'])) {
                $lines[] = 'MySQL Errors:';
                foreach ($mysqlResult['errors'] as $error) {
                    $lines[] = '  - ' . $error;
                }
                $lines[] = '';
            }

            if (! empty($mongodbResult['errors'])) {
                $lines[] = 'MongoDB Errors:';
                foreach ($mongodbResult['errors'] as $error) {
                    $lines[] = '  - ' . $error;
                }
                $lines[] = '';
            }
        }

        return implode(PHP_EOL, $lines);
    }
}
