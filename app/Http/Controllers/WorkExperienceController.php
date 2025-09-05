<?php

namespace App\Http\Controllers;

use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WorkExperienceController extends Controller
{
    public function index()
    {
        $experiences = Auth::user()->workExperiences()->orderBy('start_date', 'desc')->get();

        return response()->json([
            'work_experiences' => $experiences
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'employment_type' => 'required|in:cdi,cdd,freelance,stage,alternance,interim',
            'start_date' => 'required|date|before_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
            'achievements' => 'nullable|array',
            'achievements.*' => 'string',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string',
            'location' => 'nullable|string|max:255',
            'is_current' => 'boolean',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $experience = Auth::user()->workExperiences()->create($request->all());

        return response()->json([
            'message' => 'Work experience created successfully',
            'work_experience' => $experience
        ], 201);
    }

    public function show(WorkExperience $experience)
    {
        // Ensure user owns this work experience
        if ($experience->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'work_experience' => $experience
        ]);
    }

    public function update(Request $request, WorkExperience $experience)
    {
        // Ensure user owns this work experience
        if ($experience->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'job_title' => 'sometimes|required|string|max:255',
            'company' => 'sometimes|required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'employment_type' => 'sometimes|required|in:cdi,cdd,freelance,stage,alternance,interim',
            'start_date' => 'sometimes|required|date|before_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
            'achievements' => 'nullable|array',
            'achievements.*' => 'string',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string',
            'location' => 'nullable|string|max:255',
            'is_current' => 'boolean',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $experience->update($request->all());

        return response()->json([
            'message' => 'Work experience updated successfully',
            'work_experience' => $experience
        ]);
    }

    public function destroy(WorkExperience $experience)
    {
        // Ensure user owns this work experience
        if ($experience->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $experience->delete();

        return response()->json([
            'message' => 'Work experience deleted successfully'
        ]);
    }
}
