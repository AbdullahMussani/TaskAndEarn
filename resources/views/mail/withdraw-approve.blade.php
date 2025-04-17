<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Withdrawal Approved - Task & Earn</title>
  <style>
    body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f6f8; }
    .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .header { background-color: #22c55e; color: #ffffff; padding: 20px; text-align: center; }
    .content { padding: 30px; color: #333333; }
    .footer { background-color: #f1f5f9; text-align: center; padding: 20px; font-size: 12px; color: #777; }
    .button { display: inline-block; padding: 12px 20px; margin-top: 20px; background-color: #22c55e; color: #ffffff; text-decoration: none; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Withdrawal Approved</h1>
    </div>
    <div class="content">
      <p>Hi {{ $data['name'] ?? ''}},</p>
      <p>Your withdrawal request has been approved and processed successfully.</p>

      <p><strong>Amount:</strong> ${{ $data['amount'] ?? ''}}</p>
      <p><strong>Transaction Date:</strong> {{ $data['date'] ?? ''}}</p>

      <p>You should receive the funds shortly via your selected withdrawal method. Thank you for using <strong>Task & Earn</strong>.</p>

      <a href="https://taskandearn.com/dashboard" class="button">View Transaction</a>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} Task & Earn. All rights reserved.<br>
      <a href="https://taskandearn.com" style="color: #22c55e;">Visit our site</a>
    </div>
  </div>
</body>
</html>
