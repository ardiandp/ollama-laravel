<?php

namespace App\Services\DummyData;

use App\Models\ActivityLog;
use App\Models\Notification;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MongoDBGeneratorService
{
    /**
     * Generate activity logs and notifications in MongoDB.
     *
     * @param  int  $logCount
     * @param  int  $notificationCount
     * @param  array<string>  $employeeCodes
     * @return array<string, mixed>
     */
    public function generate(int $logCount = 5000, int $notificationCount = 1000, array $employeeCodes = []): array
    {
        $result = [
            'success' => true,
            'activity_logs' => 0,
            'notifications' => 0,
            'errors' => [],
        ];

        try {
            // Generate activity logs
            $activityLogs = $this->generateActivityLogs($logCount, $employeeCodes);
            $result['activity_logs'] = count($activityLogs);

            Log::info("Generated {$result['activity_logs']} activity logs");

            // Generate notifications
            $notifications = $this->generateNotifications($notificationCount, $employeeCodes);
            $result['notifications'] = count($notifications);

            Log::info("Generated {$result['notifications']} notifications");

        } catch (Exception $e) {
            $result['success'] = false;
            $result['errors'][] = 'MongoDB generation failed: ' . $e->getMessage();
            Log::error('MongoDB generation failed', ['error' => $e->getMessage()]);
        }

        return $result;
    }

    /**
     * Generate activity logs using bulk insert.
     *
     * @param  int  $count
     * @param  array<string>  $employeeCodes
     * @return array<int, array<string, mixed>>
     */
    protected function generateActivityLogs(int $count, array $employeeCodes): array
    {
        $activities = ['LOGIN', 'LOGOUT', 'UPDATE_PROFILE', 'CREATE_RECORD', 'DELETE_RECORD', 'VIEW_DASHBOARD'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge'];
        $devices = ['Desktop', 'Mobile', 'Tablet'];
        $locations = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Medan'];

        // Fallback synthetic codes if no employee codes provided
        if (empty($employeeCodes)) {
            $employeeCodes = ['EMP0001'];
        }

        $documents = [];
        $batchSize = 1000;

        for ($i = 0; $i < $count; $i++) {
            $employeeCode = $employeeCodes[array_rand($employeeCodes)] ?? 'EMP0001';
            $ipAddress = fake()->ipv4();
            $now = Carbon::now()->subDays(random_int(0, 30));

            $documents[] = [
                'user_id' => random_int(1, 1000),
                'employee_code' => $employeeCode,
                'activity' => $activities[array_rand($activities)],
                'description' => fake()->sentence(),
                'metadata' => [
                    'ip_address' => $ipAddress,
                    'browser' => $browsers[array_rand($browsers)],
                    'device' => $devices[array_rand($devices)],
                    'location' => $locations[array_rand($locations)],
                ],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // Bulk insert in chunks
            if (count($documents) >= $batchSize || $i === $count - 1) {
                ActivityLog::insert($documents);
                $documents = [];
            }
        }

        return ActivityLog::all()->take($count)->all();
    }

    /**
     * Generate notifications using bulk insert.
     *
     * @param  int  $count
     * @param  array<string>  $employeeCodes
     * @return array<int, array<string, mixed>>
     */
    protected function generateNotifications(int $count, array $employeeCodes): array
    {
        $types = ['attendance', 'system', 'reminder', 'alert', 'promotion'];
        $sources = ['system', 'email', 'sms', 'push'];

        // Fallback synthetic codes if no employee codes provided
        if (empty($employeeCodes)) {
            $employeeCodes = ['EMP0001'];
        }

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

            // Bulk insert in chunks
            if (count($documents) >= $batchSize || $i === $count - 1) {
                Notification::insert($documents);
                $documents = [];
            }
        }

        return Notification::all()->take($count)->all();
    }

    /**
     * Reset MongoDB collections managed by this generator.
     *
     * @return void
     */
    public function reset(): void
    {
        ActivityLog::query()->delete();
        Notification::query()->delete();
    }
}
