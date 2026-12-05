<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class BenchmarkTableViewTest extends TestCase
{
    public function test_benchmark_results_show_execution_times_for_both_databases(): void
    {
        $this->app->instance('request', Request::create('/benchmark-table', 'GET', [
            'run_table' => '1',
        ]));

        $html = View::make('benchmark_table', [
            'record_size' => 1000,
            'record_sizes' => [1000, 10000, 20000],
            'data' => [
                [
                    'operation' => 'SELECT',
                    'record_size' => 1000,
                    'mysql_ms' => 1.2345,
                    'mongodb_ms' => 2.3456,
                    'diff_percent' => 90,
                ],
            ],
        ])->render();

        $this->assertStringContainsString('SELECT', $html);
        $this->assertStringContainsString('1.2345', $html);
        $this->assertStringContainsString('2.3456', $html);
        $this->assertStringContainsString('MySQL lebih cepat', $html);
    }
}
