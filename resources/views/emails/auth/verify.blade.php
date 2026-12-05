<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #334155; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .logo { font-size: 24px; font-weight: bold; color: #2563eb; text-decoration: none; margin-bottom: 24px; display: block; }
        .btn { display: inline-block; background-color: #2563eb; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 24px 0; }
        .footer { margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0; font-size: 14px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ config('app.url') }}" class="logo">DevMarket</a>
        
        <h2>Hello, {{ $name }}!</h2>
        <p>Thank you for creating an account. To unlock your premium downloads and ensure the security of your account, please verify your email address by clicking the button below.</p>
        
        <a href="{{ $url }}" class="btn btn-light">Verify Email Address</a>
        
        <p>If you did not create an account with us, please ignore this email.</p>
        
        <div class="footer">
            <p>If you're having trouble clicking the button, copy and paste the URL below into your web browser:</p>
            <p style="word-break: break-all; color: #2563eb;">{{ $url }}</p>
            <p>&copy; {{ date('Y') }} DevMarket. All rights reserved.</p>
        </div>
    </div>
</body>
</html>