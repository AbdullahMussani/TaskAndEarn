
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Investment Plan Purchase Confirmation - Task & Earn</title>
    <style>
        /* Email-safe fonts */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            background-color: #ffffff;
            margin: 40px auto;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #4A90E2;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 30px;
            color: #333333;
        }
        .content h2 {
            margin-top: 0;
            color: #333;
        }
        .card-details {
            background-color: #f1f3f5;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            background-color: #f4f6f8;
            text-align: center;
            font-size: 12px;
            color: #888888;
            padding: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #4A90E2;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Thank You for Your Purchase!</h1>
    </div>
    <div class="content">
        <h2>Hello {{ $data['name'] ?? ''}},</h2>
        <p>We’re excited to confirm your recent investment plan purchase. Below are your order details:</p>

        <div class="card-details">
            <p><strong>Plan Name:</strong> {{ $data['planName'] ?? ''}}</p>
            <p><strong>Task Limit:</strong> {{ $data['taskLimit'] ?? ''}}</p>
            <p><strong>Amount:</strong> ${{ $data['planAmount'] ?? ''}}</p>
            <p><strong>Purchase Date:</strong> {{ $data['date'] ?? ''}}</p>
        </div>

        <p>If you have any questions or need support, feel free to contact our team.</p>

        <a href="{{ url('/dashboard') }}" class="btn">Go to Dashboard</a>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} Task & Earn. All rights reserved.
    </div>
</div>

</body>
</html>

