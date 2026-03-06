<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="text-align: center; color: #007bff;">Travel App Password Reset</h2>
        <p>Hello <strong>{{ $username }}</strong>!</p>
        <p>We received a request to reset your password. If you didn't make this request, you can safely ignore this email.</p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/reset-password/' . $token) }}" style="background-color: #007bff; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Reset Password
            </a>
        </div>

        <p>Or copy and paste this link into your browser:</p>
        <p style="word-break: break-all; color: #007bff;">{{ url('/reset-password/' . $token) }}</p>

        <hr style="border: none; border-top: 1px solid #eee; margin-top: 30px;">
        <p style="font-size: 12px; color: #999; text-align: center;">© {{ date('Y') }} Globetrotter. All rights reserved.</p>
    </div>
</body>
</html>
