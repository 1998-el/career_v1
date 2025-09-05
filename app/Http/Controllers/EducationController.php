<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class EducationController extends Controller
{
    public function index()
    {
        $education = Auth::user()->education()->orderBy('start_date', 'desc')->get();

        return response()->json([
            'education' => $education
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'degree' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'institution' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'start_date' => 'nullable|date|before_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'grade' => 'nullable|string|max:100',
            'status' => 'required|in:en_cours,termine,abandonne',
            'education_type' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $education = Auth::user()->education()->create($request->all());

        return response()->json([
            'message' => 'Education record created successfully',
            'education' => $education
        ], 201);
    }

    public function show(Education $education)
    {
        // Ensure user owns this education record
        if ($education->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'education' => $education
        ]);
    }

    public function update(Request $request, Education $education)
    {
        // Ensure user owns this education record
        if ($education->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'degree' => 'sometimes|required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'institution' => 'sometimes|required|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'start_date' => 'nullable|date|before_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'grade' => 'nullable|string|max:100',
            'status' => 'sometimes|required|in:en_cours,termine,abandonne',
            'education_type' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $education->update($request->all());

        return response()->json([
            'message' => 'Education record updated successfully',
            'education' => $education
        ]);
    }

    public function destroy(Education $education)
    {
        // Ensure user owns this education record
        if ($education->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $education->delete();

        return response()->json([
            'message' => 'Education record deleted successfully'
        ]);
    }
}
