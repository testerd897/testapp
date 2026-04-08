<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($request) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string']
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;
        $project->user_id = auth()->id;
        $project->save();

        return $request->json(['data' =>  $project]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $project =  Project::where('user_id', auth()->id)->where('id', $id)->first();
        if ($project) {
            return $request->json(['data' =>  $project, 'status' => true]);
        }
        return  $request->json(['data' =>  $project, 'status' => false]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string']
        ]);

        $project =  Project::where('user_id', auth()->id)->where('id', $id)->first();
        if ($project) {
            $project->title = $request->title;
            $project->description = $request->description;
            $project->user_id = auth()->id;
            $project->save();

            return $request->json(['data' =>  $project, 'status' => true]);
        }
        return  $request->json(['data' =>  $project, 'status' => false]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
