<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your OTP Code</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Fallback styles for clients that support <style> */
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f6f8;
    }
  </style>
</head>
<body style="font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; background-color: #f4f6f8;">

  <table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f6f8" style="padding: 20px 0;">
    <tr>
      <td align="center">
        <table width="100%" max-width="600px" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
          
          <!-- Header -->
          <tr>
            <td style="background-color: #4a90e2; padding: 20px; text-align: center; color: white;">
              <h1 style="margin: 0; font-size: 24px;">🔐 OTP Verification</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding: 30px; color: #333333;">
              <p style="font-size: 16px; line-height: 1.6;">Hello {{ $data['name'] ?? ''}},</p>

              <p style="font-size: 16px; line-height: 1.6;">
                Your one-time password (OTP) for {{ $data['type'] ?? 'account verification' }} is:
              </p>

              <p style="text-align: center; margin: 30px 0;">
                <span style="display: inline-block; padding: 12px 30px; background-color: #4a90e2; color: white; font-size: 22px; letter-spacing: 4px; border-radius: 6px; font-weight: bold;">
                {{ $data['otp'] ?? ''}}
                </span>
              </p>

              <p style="font-size: 15px; color: #555;">
                This code will expire in 5 minutes. If you didn’t request this, you can safely ignore this email.
              </p>

              <p style="font-size: 15px; color: #555;">
                Thanks,<br>
                <strong>{{ config('app.name') }}</strong> Team
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding: 20px; background-color: #f0f3f7; text-align: center; font-size: 12px; color: #888;">
              © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>

</body>
</html>
