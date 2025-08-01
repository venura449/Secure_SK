<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Alert</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .alert { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .info { background: #f8f9fa; padding: 15px; border-radius: 5px; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🔐 Login Alert</h2>
            <p>Hello {{ $user->name }},</p>
        </div>

        <div class="alert">
            <strong>⚠️ New Login Detected</strong><br>
            We detected a new login to your account. If this was you, you can safely ignore this email.
        </div>

        <div class="info">
            <h3>Login Details:</h3>
            <ul>
                <li><strong>Time:</strong> {{ $loginTime->format('F j, Y \a\t g:i A T') }}</li>
                <li><strong>IP Address:</strong> {{ $ipAddress }}</li>
                <li><strong>Device:</strong> {{ $userAgent }}</li>
            </ul>
        </div>

        <div class="footer">
            <p>This is an automated security alert from {{ config('app.name') }}.</p>
            <p>If you didn't log in, please change your password immediately and contact support.</p>
        </div>
    </div>
</body>
</html> 