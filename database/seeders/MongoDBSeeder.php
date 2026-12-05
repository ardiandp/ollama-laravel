<?php

namespace Database\Seeders;

use App\Services\DummyData\MongoDBGeneratorService;
use Illuminate\Database\Seeder;

class MongoDBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $logCount = (int) (config('dummy_generator.logs', 5000));
        $notificationCount = (int) (config('dummy_generator.notifications', 1000));

        $generator = new MongoDBGeneratorService();
        $generator->generate($logCount, $notificationCount);
    }
}
