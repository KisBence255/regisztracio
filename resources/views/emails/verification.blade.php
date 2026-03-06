<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>

</head>
<body style="  font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;">

    <main style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center;">

        <h2 style="color: #333333;">Welcome aboard! 👋</h2>

        <p style="color: #666666; font-size: 16px;">
            Thank you for registering! To continue setting up your profile, please copy the verification code below and paste it on the website:
        </p>

        <div style="      background-color: #f8f9fa; border: 2px dashed #007bff; color: #007bff; font-size: 32px; font-weight: bold; padding: 15px; letter-spacing: 5px; margin: 30px 0; border-radius: 5px;">
            {{ $code }}
        </div>

        <p style="color: #999999; font-size: 14px;">
            If you did not request this registration, you can safely ignore this email.
        </p>

    </main>

</body>
</html>
