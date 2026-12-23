<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset OTP</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f8f9fc; font-family: Arial, sans-serif; color: #1f2937;">
    <div style="max-width: 480px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 32px;">
        <h2 style="margin: 0 0 12px; color: #243b82; font-size: 22px;">Password Reset</h2>
        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6;">
            Hello {{ $userName }},
        </p>
        <p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6;">
            Use the 6-digit OTP code below to reset your GSIS admin password. This code expires in 10 minutes.
        </p>

        <div style="margin: 0 0 24px; padding: 16px; background-color: #f3f4f6; border-radius: 8px; text-align: center;">
            <span style="font-size: 28px; font-weight: 700; letter-spacing: 8px; color: #243b82;">{{ $otp }}</span>
        </div>
    </div>
</body>
</html>
