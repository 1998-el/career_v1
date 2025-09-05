<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Resend;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_and_send_code(): void
    {
        // Create a user
        $user = User::factory()->create();

        // Mock the Resend client
        $this->mock(Resend::class, function ($mock) use ($user) {
            $mock->shouldReceive('emails->send')->once()->with(Mockery::on(function ($arg) use ($user) {
                return $arg['to'] === $user->email;
            }));
        });

        // Instantiate the service and call the method
        $service = new EmailVerificationService();
        $code = $service->generateAndSendCode($user);

        // Assert that the code was stored in the database
        $this->assertDatabaseHas('email_verifications', [
            'user_id' => $user->id,
            'email' => $user->email,
            'code' => $code,
            'used' => false,
        ]);
    }
}
