# Configuration Guide for SendGrid Integration

## Prerequisites
- A SendGrid account
- A SendGrid API key

## Step 1: Configure Environment Variables

Add the following SendGrid SMTP configuration to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=YOUR_SENDGRID_API_KEY_HERE
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@your-domain.com
MAIL_FROM_NAME="Your App Name"
```

**Important Notes:**
- `MAIL_USERNAME` must always be `apikey` (literal string)
- `MAIL_PASSWORD` should be your actual SendGrid API key
- Replace `YOUR_SENDGRID_API_KEY_HERE` with your SendGrid API key
- Update `MAIL_FROM_ADDRESS` and `MAIL_FROM_NAME` with your application details

## Step 2: Get Your SendGrid API Key

1. Log in to your SendGrid account
2. Go to Settings → API Keys
3. Click "Create API Key"
4. Give it a name (e.g., "Laravel App")
5. Choose appropriate permissions (at least "Mail Send")
6. Copy the generated API key

## Step 3: Verify Domain Authentication (Recommended)

For better deliverability, authenticate your domain in SendGrid:

1. Go to Settings → Sender Authentication
2. Choose "Domain Authentication"
3. Follow the steps to verify your domain
4. Update DNS records as instructed

## Step 4: Test the Configuration

You can test your SendGrid integration by:

1. Running the Laravel application
2. Testing the registration flow that sends OTP emails
3. Checking the SendGrid dashboard for email activity

## Step 5: Monitor Email Delivery

Check the SendGrid dashboard to monitor:
- Email delivery status
- Open rates and click rates
- Bounce and spam reports

## Troubleshooting

### Common Issues:

1. **Authentication failed**
   - Verify your API key is correct
   - Ensure `MAIL_USERNAME` is exactly `apikey`

2. **Emails not sending**
   - Check SendGrid account status and credits
   - Verify domain authentication

3. **Emails going to spam**
   - Complete domain authentication
   - Ensure proper SPF/DKIM/DMARC setup

### Testing Commands:

You can test email sending with Laravel's built-in command:
```bash
php artisan tinker
Mail::to('test@example.com')->send(new App\Mail\OtpMail('123456'));
```

## Additional Configuration Options

### Using SendGrid API Directly (Alternative)

If you prefer to use SendGrid's API directly instead of SMTP:

1. Install the SendGrid PHP SDK:
```bash
composer require sendgrid/sendgrid
```

2. Create a custom mail service:
```php
use SendGrid\Mail\Mail;

$email = new Mail();
$email->setFrom("your-email@your-domain.com", "Your App");
$email->setSubject("Votre code OTP");
$email->addTo($userEmail, $userName);
$email->addContent("text/html", view('emails.otp', ['otp' => $code])->render());

$sendgrid = new \SendGrid(env('SENDGRID_API_KEY'));
$response = $sendgrid->send($email);
```

## Support

For SendGrid-specific issues, refer to:
- [SendGrid Documentation](https://docs.sendgrid.com/)
- [SendGrid SMTP Settings](https://docs.sendgrid.com/for-developers/sending-email/getting-started-smtp)
- [SendGrid API Reference](https://docs.sendgrid.com/api-reference/)

For Laravel mail configuration issues, refer to:
- [Laravel Mail Documentation](https://laravel.com/docs/mail)
