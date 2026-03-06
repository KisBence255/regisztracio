<!DOCTYPE html>
<html>
<head><title>Delete Profile</title></head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #dc3545; border-radius: 8px;">
        <h2 style="text-align: center; color: #dc3545;">Travel App Account Deletion</h2>
        <p>Hello <strong>{{ $username }}</strong>,</p>
        <p>We received a request to delete your account. To proceed, please enter the following 6-digit verification code on the website:</p>

        <div style="text-align: center; margin: 30px 0;">
            <span style="font-size: 32px; font-weight: bold; letter-spacing: 5px; padding: 15px 25px; background: #f8d7da; color: #721c24; border-radius: 8px;">
                {{ $code }}
            </span>
        </div>

        <p style="font-size: 0.9em; color: #666;">This code is valid for 15 minutes. If you did not request to delete your profile, you can safely ignore this email. Your account remains secure.</p>
    </div>
</body>
</html>
