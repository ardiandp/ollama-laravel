<?php

namespace App\Services\DummyData;

use Exception;
use Illuminate\Support\Facades\Log;
use MongoDB\Client;
use MongoDB\Driver\Exception\ConnectionTimeoutException;

class MongoDBInitializerService
{
    /**
     * The MongoDB connection name.
     *
     * @var string
     */
    protected $connection = 'mongodb';

    /**
     * The collections to initialize.
     *
     * @var array<string>
     */
    protected $collections = [
        'activity_logs',
        'notifications',
    ];

    /**
     * Index definitions for each collection.
     *
     * @var array<string, array<array<string, mixed>>>
     */
    protected $indexes = [
        'activity_logs' => [
            ['keys' => ['user_id' => 1], 'options' => ['name' => 'idx_user_id']],
            ['keys' => ['activity' => 1], 'options' => ['name' => 'idx_activity']],
            ['keys' => ['created_at' => -1], 'options' => ['name' => 'idx_created_at']],
        ],
        'notifications' => [
            ['keys' => ['user_id' => 1], 'options' => ['name' => 'idx_user_id']],
            ['keys' => ['is_read' => 1], 'options' => ['name' => 'idx_is_read']],
        ],
    ];

    /**
     * Initialize MongoDB collections and indexes.
     *
     * @return array<string, mixed>
     */
    public function initialize(): array
    {
        $result = [
            'success' => true,
            'collections' => [],
            'indexes' => [],
            'errors' => [],
        ];

        try {
            $uri = config('database.connections.mongodb.options.uri', 'mongodb://127.0.0.1:27017');
            $databaseName = config('database.connections.mongodb.database', 'dummy_generator');

            $client = new Client($uri);
            $database = $client->selectDatabase($databaseName);

            foreach ($this->collections as $collection) {
                try {
                    $existingCollections = $database->listCollections([
                        'filter' => ['name' => $collection],
                    ]);

                    if (! $existingCollections->count()) {
                        $database->createCollection($collection);
                        $result['collections'][] = [
                            'name' => $collection,
                            'status' => 'created',
                        ];
                    } else {
                        $result['collections'][] = [
                            'name' => $collection,
                            'status' => 'exists',
                        ];
                    }
                } catch (Exception $e) {
                    $result['collections'][] = [
                        'name' => $collection,
                        'status' => 'exists',
                    ];
                }
            }

            foreach ($this->indexes as $collection => $indexDefinitions) {
                foreach ($indexDefinitions as $indexDefinition) {
                    try {
                        $database->selectCollection($collection)->createIndex(
                            $indexDefinition['keys'],
                            $indexDefinition['options']
                        );
                        $result['indexes'][] = [
                            'collection' => $collection,
                            'name' => $indexDefinition['options']['name'] ?? 'unknown',
                            'status' => 'created',
                        ];
                    } catch (Exception $e) {
                        $result['indexes'][] = [
                            'collection' => $collection,
                            'name' => $indexDefinition['options']['name'] ?? 'unknown',
                            'status' => 'exists',
                            'error' => $e->getMessage(),
                        ];
                    }
                }
            }

            Log::info('MongoDB initialization completed', $result);

        } catch (ConnectionTimeoutException $e) {
            $result['success'] = false;
            $result['errors'][] = 'MongoDB connection timeout: ' . $e->getMessage();
            Log::error('MongoDB connection timeout', ['error' => $e->getMessage()]);
        } catch (Exception $e) {
            $result['success'] = false;
            $result['errors'][] = 'MongoDB initialization failed: ' . $e->getMessage();
            Log::error('MongoDB initialization failed', ['error' => $e->getMessage()]);
        }

        return $result;
    }
}
