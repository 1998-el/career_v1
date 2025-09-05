<?php
require __DIR__.'/vendor/autoload.php';

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing SendGrid SMTP integration...\n";

if (empty($argv[1])) {
    echo "Usage: php test_sendgrid_smtp.php recipient@example.com\n";
    exit(1);
}

$recipient = $argv[1];
echo "Sending test OTP email to: $recipient\n\n";

try {
    // Generate a test OTP code
    $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    
    // Send email using Laravel's Mail facade with SendGrid SMTP
    Mail::to($recipient)->send(new OtpMail($otpCode));
    
    echo "✅ Email sent successfully!\n";
    echo "OTP Code: $otpCode\n";
    echo "Mailer: " . config('mail.default') . "\n";
    echo "Host: " . config('mail.mailers.smtp.host') . "\n";
    
} catch (Exception $e) {
    echo "❌ Error sending email: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
