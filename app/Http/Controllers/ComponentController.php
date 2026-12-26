<?php

namespace App\Http\Controllers;

use App\Http\Resources\ComponentResource;
use App\Http\Requests\StoreComponentRequest;
use App\Models\Component;
use Illuminate\Http\Request;

class ComponentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $components = Component::withCount('testCases')->get();

        return ComponentResource::collection($components);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreComponentRequest $request)
    {
        $component = Component::create($request->validated());

        return new ComponentResource($component);
    }

    /**
     * Display the specified resource.
     */
    public function show(Component $component)
    {
        return new ComponentResource($component->load('testCases'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Component $component)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Component $component)
    {
        //
    }
}
