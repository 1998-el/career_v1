<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use App\Mail\Transport\CustomResendTransport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Mail::extend('resend', function ($config = []) {
            // Create a custom Guzzle client with SSL verification disabled
            $guzzleClient = new \GuzzleHttp\Client([
                'verify' => false, // Disable SSL verification
            ]);
            
            // Create a custom HTTP transporter with the Guzzle client
            $transporter = new \Resend\Transporters\HttpTransporter(
                $guzzleClient,
                'https://api.resend.com',
                env('RESEND_API_KEY')
            );
            
            // Create Resend client with custom transporter
            $resendClient = new \Resend\Client($transporter);
            
            return new CustomResendTransport($resendClient);
        });
    }
}
