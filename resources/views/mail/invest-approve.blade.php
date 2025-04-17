<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Investment Approved - Task & Earn</title>
  <style>
    body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f6f8; }
    .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .header { background-color: #2563eb; color: #ffffff; padding: 20px; text-align: center; }
    .content { padding: 30px; color: #333333; }
    .footer { background-color: #f1f5f9; text-align: center; padding: 20px; font-size: 12px; color: #777; }
    .button { display: inline-block; padding: 12px 20px; margin-top: 20px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Investment Approved</h1>
    </div>
    <div class="content">
      <p>Hi {{ $data['name'] ?? ''}},</p>
      <p>Great news! Your recent Investment on <strong>Task & Earn</strong> has been approved and successfully added to your account.</p>

      <p><strong>Amount:</strong> ${{ $data['amount'] ?? ''}}</p>
      <p><strong>Date:</strong> {{ $data['date'] ?? ''}}</p>

      <p>You can now start using your funds for tasks and earnings. Let’s get productive!</p>

      <a href="https://taskandearn.com/dashboard" style="color: #ffffff;" class="button">Go to Dashboard</a>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} Task & Earn. All rights reserved.<br>
      <a href="https://taskandearn.com" style="color: #2563eb;">Visit our site</a>
    </div>
  </div>
</body>
</html>
