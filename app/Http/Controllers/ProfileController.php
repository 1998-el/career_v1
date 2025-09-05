<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\CareerDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profile = $user->profile;
        $careerDetail = $user->careerDetail;

        return response()->json([
            'user' => $user,
            'profile' => $profile,
            'career_detail' => $careerDetail
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'date_of_birth' => 'sometimes|date',
            'address' => 'sometimes|string|max:500',
            'city' => 'sometimes|string|max:100',
            'country' => 'sometimes|string|max:100',
            'bio' => 'sometimes|string|max:1000',
            'avatar' => 'sometimes|image|max:2048',
        ]);

        // Update user basic info
        if (isset($validated['first_name']) || isset($validated['last_name'])) {
            $user->update([
                'first_name' => $validated['first_name'] ?? $user->first_name,
                'last_name' => $validated['last_name'] ?? $user->last_name,
            ]);
        }

        // Update or create profile
        $profile = $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile
        ]);
    }

    public function updateCareerDetails(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'current_job_title' => 'sometimes|string|max:255',
            'current_company' => 'sometimes|string|max:255',
            'years_of_experience' => 'sometimes|integer|min:0',
            'industry' => 'sometimes|string|max:100',
            'skills' => 'sometimes|array',
            'skills.*' => 'string',
            'education_level' => 'sometimes|string|max:100',
            'certifications' => 'sometimes|array',
            'certifications.*' => 'string',
            'preferred_job_types' => 'sometimes|array',
            'preferred_job_types.*' => 'string',
            'salary_expectation' => 'sometimes|integer|min:0',
            'location_preference' => 'sometimes|string|max:255',
            'remote_work_preference' => 'sometimes|in:onsite,remote,hybrid,flexible',
            'career_goals' => 'sometimes|string|max:2000',
            'resume_path' => 'sometimes|string|max:500',
            'portfolio_url' => 'sometimes|url|max:500',
        ]);

        $careerDetail = $user->careerDetail()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return response()->json([
            'message' => 'Career details updated successfully',
            'career_detail' => $careerDetail
        ]);
    }
}
