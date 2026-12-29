<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Http\Resources\TestRunResource;
use App\Models\TestRun;

class TestRunController extends Controller
{
    public function index(Component $component)
    {
        $query = $component->testRuns();

        return TestRunResource::collection($query->orderBy('id')->get());
    }

    public function store(Component $component)
    {
        $testRun = $component->testRuns()->create();

        return new TestRunResource($testRun->refresh());
    }

    public function show(TestRun $run)
    {
        return new TestRunResource($run);
    }
}
