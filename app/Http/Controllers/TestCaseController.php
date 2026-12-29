<?php

namespace App\Http\Controllers;

use App\Http\Resources\TestCaseResource;
use App\Http\Requests\StoreTestCaseRequest;
use App\Http\Requests\UpdateTestCaseRequest;
use App\Models\TestCase;
use App\Models\Component;
use Illuminate\Http\Request;

class TestCaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Component $component)
    {
        $status = $request->query('status');

        $query = $component->testCases();

        if ($status) {
            $query->where('status', $status);
        }

        return TestCaseResource::collection($query->orderBy('id')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTestCaseRequest $request, Component $component)
    {
        $testCase = $component->testCases()->create($request->validated());

        return new TestCaseResource($testCase->refresh());
    }

    /**
     * Display the specified resource.
     */
    // public function show(TestCase $testCase)
    // {
    //     return new TestCaseResource($testCase);
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTestCaseRequest $request, TestCase $testCase)
    {
        $testCase->update($request->validated());

        return new TestCaseResource($testCase);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TestCase $testCase)
    {
        $testCase->delete();

        return response()->noContent();
    }
}
