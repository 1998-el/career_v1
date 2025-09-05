<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterStep1Controller;
use App\Http\Controllers\Auth\RegisterStep2Controller;
use App\Http\Controllers\Auth\RegisterStep3Controller;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Registration routes
Route::prefix('auth')->group(function () {
    // Step 1: Basic registration
    Route::post('/register/step1', [RegisterStep1Controller::class, 'register']);
    
    // Step 2: Email verification
    Route::post('/register/step2/verify-email', [RegisterStep2Controller::class, 'verifyEmail']);
    Route::post('/register/step2/resend-code', [RegisterStep2Controller::class, 'resendCode']);
    
    // Step 3: Profile completion
    Route::post('/register/step3/complete-profile', [RegisterStep3Controller::class, 'completeProfile']);
    
    // Authentication routes
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LogoutController::class, '__invoke']);

    // Test route for sending email via Resend
    Route::get('/test-mail', function () {
        $testEmail = 'your-email@example.com'; // Change to your email for testing
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            // Vérifier si Resend est configuré
            if (!config('services.resend.key')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resend API key not configured. Please add RESEND_API_KEY to your .env file.',
                    'code' => $code // Retourner le code pour le développement
                ], 200);
            }

            \Resend\Laravel\Facades\Resend::emails()->send([
                'from'    => 'pmounkam8@gmail.com',
                'to'      => $testEmail,
                'subject' => 'Test OTP - Gestion de Carrière',
                'html'    => view('emails.otp', ['code' => $code])->render(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully',
                'data' => [
                    'to' => $testEmail,
                    'from' => 'pmounkam8@gmail.com',
                    'code' => $code
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage(),
                'code' => $code // Retourner le code pour le développement
            ], 200);
        }
    });

    // Debug route to get the last OTP code for an email
    Route::get('/debug-last-code/{email}', function ($email) {
        $service = app(\App\Services\EmailVerificationService::class);
        $lastCode = $service->getLastCodeForEmail($email);

        if ($lastCode) {
            return response()->json([
                'success' => true,
                'message' => 'Last OTP code found',
                'data' => [
                    'email' => $email,
                    'last_code' => $lastCode
                ]
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No valid OTP code found for this email',
                'data' => [
                    'email' => $email
                ]
            ], 404);
        }
    });
});

// Protected routes (require authentication)
Route::middleware(['auth', 'cookie.auth'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load(['profile', 'careerDetail', 'education', 'workExperiences', 'projects']);
    });

    // Profile management
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::put('/career', [ProfileController::class, 'updateCareerDetails']);
    });

    // Education management
    Route::apiResource('education', \App\Http\Controllers\EducationController::class);

    // Work experience management
    Route::apiResource('work-experience', \App\Http\Controllers\WorkExperienceController::class);

    // Projects management
    Route::apiResource('projects', \App\Http\Controllers\ProjectController::class);
});
