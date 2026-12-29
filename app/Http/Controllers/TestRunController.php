<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Http\Resources\TestRunResource;
use App\Models\TestRun;
use App\Jobs\RunTestsJob;

class TestRunController extends Controller
{
    public function index(Component $component)
    {
        $query = $component->testRuns();

        return TestRunResource::collection($query->orderByDesc('id')->get());
    }

    public function store(Component $component)
    {
        $testRun = $component->testRuns()->create();

        RunTestsJob::dispatch($testRun);

        return new TestRunResource($testRun->refresh());
    }

    public function show(TestRun $run)
    {
        return new TestRunResource($run);
    }
}
