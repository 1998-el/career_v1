<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Auth::user()->projects()->orderBy('start_date', 'desc')->get();

        return response()->json([
            'projects' => $projects
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string',
            'role' => 'nullable|string|max:255',
            'start_date' => 'nullable|date|before_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'project_type' => 'required|in:professionnel,personnel,academique,open_source',
            'demo_url' => 'nullable|url|max:500',
            'code_url' => 'nullable|url|max:500',
            'images' => 'nullable|array',
            'images.*' => 'url',
            'client_company' => 'nullable|string|max:255',
            'challenges' => 'nullable|string',
            'solutions' => 'nullable|string',
            'is_featured' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $project = Auth::user()->projects()->create($request->all());

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project
        ], 201);
    }

    public function show(Project $project)
    {
        // Ensure user owns this project
        if ($project->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'project' => $project
        ]);
    }

    public function update(Request $request, Project $project)
    {
        // Ensure user owns this project
        if ($project->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string',
            'role' => 'nullable|string|max:255',
            'start_date' => 'nullable|date|before_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'project_type' => 'sometimes|required|in:professionnel,personnel,academique,open_source',
            'demo_url' => 'nullable|url|max:500',
            'code_url' => 'nullable|url|max:500',
            'images' => 'nullable|array',
            'images.*' => 'url',
            'client_company' => 'nullable|string|max:255',
            'challenges' => 'nullable|string',
            'solutions' => 'nullable|string',
            'is_featured' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $project->update($request->all());

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project
        ]);
    }

    public function destroy(Project $project)
    {
        // Ensure user owns this project
        if ($project->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully'
        ]);
    }
}
