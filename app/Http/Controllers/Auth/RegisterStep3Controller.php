<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterStep3Controller extends Controller
{
    /**
     * Complete profile with career information
     */
    public function completeProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'birth_date' => 'required|date|before:today',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'linkedin_url' => 'nullable|url',
            'portfolio_url' => 'nullable|url',
            'current_position' => 'nullable|string|max:255',
            'current_company' => 'nullable|string|max:255',
            'years_experience' => 'nullable|integer|min:0|max:50',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:100',
            'languages' => 'nullable|array',
            'languages.*' => 'string|max:100',
            'education' => 'nullable|array',
            'education.*.degree' => 'required|string|max:255',
            'education.*.institution' => 'required|string|max:255',
            'education.*.year' => 'required|integer|min:1900|max:' . date('Y'),
            'certifications' => 'nullable|array',
            'certifications.*.name' => 'required|string|max:255',
            'certifications.*.issuer' => 'required|string|max:255',
            'certifications.*.year' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);

        // Ensure user is at step3
        if ($user->getRegistrationStep() !== 'step3') {
            return response()->json([
                'message' => 'Invalid registration step. Please complete previous steps first.',
                'current_step' => $user->getRegistrationStep(),
            ], 400);
        }

        // Create or update profile
        $profile = Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'birth_date' => $request->birth_date,
                'phone' => $request->phone,
                'location' => $request->location,
                'bio' => $request->bio,
                'linkedin_url' => $request->linkedin_url,
                'portfolio_url' => $request->portfolio_url,
                'current_position' => $request->current_position,
                'current_company' => $request->current_company,
                'years_experience' => $request->years_experience,
                'skills' => $request->skills ?? [],
                'languages' => $request->languages ?? [],
                'education' => $request->education ?? [],
                'certifications' => $request->certifications ?? [],
            ]
        );

        // Update user registration status to complete
        $user->update([
            'registration_step' => 'completed',
        ]);

        return response()->json([
            'message' => 'Profile completed successfully. Registration process complete!',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'registration_step' => $user->registration_step,
                'profile' => $profile,
            ]
        ], 200);
    }

    /**
     * Get profile completion requirements
     */
    public function getRequirements()
    {
        return response()->json([
            'required_fields' => [
                'birth_date',
                'phone',
                'location',
                'bio',
                'linkedin_url',
                'portfolio_url',
                'current_position',
                'current_company',
                'years_experience',
                'skills',
                'languages',
                'education',
                'certifications',
            ],
            'description' => 'Complete your professional profile with career information',
        ]);
    }
}
