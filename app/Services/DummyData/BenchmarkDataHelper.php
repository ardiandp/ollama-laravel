<?php

namespace App\Services\DummyData;

use App\Models\ActivityLog;
use App\Models\Notification;
use Carbon\Carbon;

trait BenchmarkDataHelper
{
    protected function mongoGenerateActivityLogs(int $count, array $employeeCodes): void
    {
        if ($count <= 0) {
            return;
        }

        $activities = ['LOGIN', 'LOGOUT', 'UPDATE_PROFILE', 'CREATE_RECORD', 'DELETE_RECORD', 'VIEW_DASHBOARD'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge'];
        $devices = ['Desktop', 'Mobile', 'Tablet'];
        $locations = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Medan'];

        $documents = [];
        $batchSize = 1000;

        for ($i = 0; $i < $count; $i++) {
            $employeeCode = $employeeCodes[array_rand($employeeCodes)] ?? 'EMP0001';
            $now = Carbon::now()->subDays(random_int(0, 30));

            $documents[] = [
                'user_id' => random_int(1, 1000),
                'employee_code' => $employeeCode,
                'activity' => $activities[array_rand($activities)],
                'description' => fake()->sentence(),
                'metadata' => [
                    'ip_address' => fake()->ipv4(),
                    'browser' => $browsers[array_rand($browsers)],
                    'device' => $devices[array_rand($devices)],
                    'location' => $locations[array_rand($locations)],
                ],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($documents) >= $batchSize || $i === $count - 1) {
                ActivityLog::insert($documents);
                $documents = [];
            }
        }
    }

    protected function mongoGenerateNotifications(int $count, array $employeeCodes): void
    {
        if ($count <= 0) {
            return;
        }

        $types = ['attendance', 'system', 'reminder', 'alert', 'promotion'];
        $sources = ['system', 'email', 'sms', 'push'];

        $documents = [];
        $batchSize = 1000;

        for ($i = 0; $i < $count; $i++) {
            $employeeCode = $employeeCodes[array_rand($employeeCodes)] ?? 'EMP0001';
            $now = Carbon::now()->subDays(random_int(0, 30));

            $documents[] = [
                'user_id' => random_int(1, 1000),
                'title' => fake()->sentence(4),
                'message' => fake()->sentence(),
                'type' => $types[array_rand($types)],
                'is_read' => fake()->boolean(),
                'metadata' => [
                    'source' => $sources[array_rand($sources)],
                    'reference_id' => random_int(1000, 9999),
                ],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($documents) >= $batchSize || $i === $count - 1) {
                Notification::insert($documents);
                $documents = [];
            }
        }
    }
}
