<?php

namespace App\Http\Controllers;

use App\Http\Resources\ComponentResource;
use App\Http\Requests\StoreComponentRequest;
use App\Models\Component;

class ComponentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $components = Component::withCount('testCases')->orderBy('id')->get();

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
    public function update(StoreComponentRequest $request, Component $component)
    {
        $component->update($request->validated());

        return new ComponentResource($component);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Component $component)
    {
        $component->delete();

        return response()->noContent();
    }
}
