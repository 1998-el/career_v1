<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Resend;

echo "Testing Resend client creation...\n";

try {
    $client = Resend::client('test_api_key');
    echo "✅ Resend client created successfully\n";
    echo "Client class: " . get_class($client) . "\n";
} catch (Exception $e) {
    echo "❌ Error creating Resend client: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
