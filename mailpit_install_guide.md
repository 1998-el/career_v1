# Mailpit Installation Guide for Windows

## Problem
Mailpit is not available as an npm package. The 404 error you received is expected.

## Solution
Mailpit is a standalone email testing server that needs to be installed differently.

## Installation Methods for Windows

### Method 1: Direct Download (Recommended)
1. Visit https://github.com/axllent/mailpit/releases
2. Download the latest Windows release: `mailpit-windows-amd64.exe`
3. Place the file in a directory in your PATH or run it directly

### Method 2: Using Package Managers
- **Chocolatey**: `choco install mailpit`
- **Scoop**: `scoop install mailpit`

### Method 3: Using Docker
```bash
docker run -d -p 8025:8025 -p 1025:1025 axllent/mailpit
```

## Laravel Configuration

Add these to your `.env` file:
```
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=test@example.com
MAIL_FROM_NAME="Test User"
```

## Usage
1. Start Mailpit: `mailpit`
2. Access web interface: http://localhost:8025
3. SMTP server runs on port 1025
