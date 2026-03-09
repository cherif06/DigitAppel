<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use App\Http\Requests\StoreModule;
use App\Http\Requests\UpdateModule;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Module::query();
        if ($request->has('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }
        return $query->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreModule $request)
    {
        $validated = $request->validated();

        $module = Module::create($validated);
        return response()->json($module, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Module::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateModule $request, string $id)
    {
        $module = Module::findOrFail($id);
        $validated = $request->validated();
        $module->update($validated);
        return $module;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $module = Module::findOrFail($id);
        $module->delete();
        return response()->noContent();
    }
}
