<?php
/**
 * Test script for Resend email integration
 * 
 * This script can be used to test if Resend is properly configured
 * and emails are being sent correctly.
 * 
 * Usage: php test_resend.php <email_address>
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

// Get email address from command line argument
$email = $argv[1] ?? null;

if (!$email) {
    echo "Usage: php test_resend.php <email_address>\n";
    exit(1);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Error: Invalid email address provided.\n";
    exit(1);
}

echo "Testing Resend integration...\n";
echo "Sending test OTP email to: $email\n";

try {
    // Generate a test OTP code
    $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    
    // Send the email using Resend
    Mail::mailer('resend')->to($email)->send(new OtpMail($otpCode));
    
    echo "✅ Email sent successfully!\n";
    echo "📧 OTP Code: $otpCode\n";
    echo "📋 Check your email inbox and spam folder.\n";
    
} catch (Exception $e) {
    echo "❌ Error sending email: " . $e->getMessage() . "\n";
    echo "📋 Check your Resend configuration in .env file:\n";
    echo "   - RESEND_API_KEY=your_resend_api_key_here\n";
    echo "   - FROM_EMAIL=your_verified_email@your_domain.com\n";
    echo "   - EMAIL_RECIPIENT=recipient_email@example.com\n";
    exit(1);
}
