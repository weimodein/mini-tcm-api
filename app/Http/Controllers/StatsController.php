<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Models\TestCase;
use App\Models\TestRun;

class StatsController extends Controller
{
    public function __invoke()
    {
        // One row per status, for example: ['draft' => 8, 'approved' => 9]
        $testCases = TestCase::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Only finished runs. Queued and running ones have no result yet.
        $testRuns = TestRun::query()
            ->selectRaw('status, count(*) as total')
            ->whereIn('status', ['passed', 'failed'])
            ->groupBy('status')
            ->pluck('total', 'status');

        return response()->json([
            'data' => [
                'components' => Component::count(),
                // GROUP BY has no row for a status with no items, so use 0
                'test_cases' => [
                    'total' => $testCases->sum(),
                    'draft' => $testCases->get('draft', 0),
                    'approved' => $testCases->get('approved', 0),
                    'rejected' => $testCases->get('rejected', 0),
                ],
                'test_runs' => [
                    'total' => $testRuns->sum(),
                    'passed' => $testRuns->get('passed', 0),
                    'failed' => $testRuns->get('failed', 0),
                ],
            ],
        ]);
    }
}
