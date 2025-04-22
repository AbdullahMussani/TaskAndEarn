<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Letter</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #ffffff;
      color: #000000;
      margin: 0;
      padding: 0;
      line-height: 1.4;
    }
    .container {
      max-width: 700px;
      margin: 0 auto;
      padding: 15px; /* Reduced padding to fit content */
      border: 1px solid #ddd;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #f7921e; /* Thinner border */
      padding-bottom: 5px; /* Reduced padding */
    }
    .logo {
      display: flex;
      align-items: center;
    }
    .logo span {
      font-size: 25px; /* Reduced logo font size */
      font-weight: bold;
    }
    .logo .k {
      color: #3a8dde;
    }
    .contact {
      font-size: 12px; /* Reduced font size for contact info */
      text-align: right;
    }
    .highlight {
      font-weight: bold;
    }
    h2 {
      text-align: center;
      margin-top: 10px;
      text-decoration: underline;
      font-size: 18px; /* Slightly smaller header */
    }
    .footer {
      background-color: #f7921e;
      padding: 8px; /* Reduced padding */
      text-align: center;
      font-weight: bold;
      color: #fff;
      margin-top: 5px;
      font-size: 12px; /* Smaller footer text */
    }
    .section-title {
      font-weight: bold;
      margin-top: 15px;
    }
    ul {
      margin-left: 20px;
      font-size: 14px; /* Reduced font size for list items */
    }
    /* Make sure everything fits into one page */
    @page {
      size: A4;
      margin: 0;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="logo">
        <span style="color: #f7921e;">TAS</span><span class="k">K</span>&nbsp;
        <span style="font-size: 14px; color: #333;">MEDIA MANAGEMENT</span> <!-- Reduced font size -->
      </div>
      <div class="contact">
        <div>+92 348 5422931</div>
        <div>taskandearn.info@gmail.com</div>
        <div>www.taskandearn.com</div>
      </div>
    </div>

    <h2>Official Appointment Letter</h2>

    <p><span class="highlight">To :</span> {{$name}}</p>

    <p><span class="highlight">Subject :</span> <b>Appointment as {{$planTitle}} (Remote Position)</b></p>

    <p>Congratulations! We are pleased to inform you that you have been selected to join Task & Earn as an <b>{{$planTitle}}</b> under our Task Media Management team.</p>

    <p>This opportunity allows you to work remotely and become an integral part of our growing digital sales force. Please find below the terms of your appointment:</p>

    <p class="section-title">Job Title:</p>
    <p>{{$planTitle}} (Work from Home)</p>

    <p class="section-title">Job Type:</p>
    <p>Remote / Online</p>

    <p class="section-title">Job Responsibilities:</p>
    <ul>
      <li>Achieve a monthly target of {{$monthlyReffTarget}} referrals</li>
      <li>{{$monthlyCardTarget}} sales - Promote and sell Task & Earn membership cards online</li>
      <li>Manage and respond to customer inquiries via WhatsApp, social media, or phone calls</li>
    </ul>

    <p class="section-title">Eligibility & Requirements:</p>
    <ul>
      <li>Minimum qualification: Matric / FA - No prior experience required</li>
      <li>Fresh candidates are welcome</li>
      <li>Strong communication and persuasion skills</li>
      <li>Self-motivated with the ability to work independently</li>
      <li>Must have access to a smartphone and stable internet connection</li>
    </ul>

    <p class="section-title">Salary Structure:</p>
    <ul>
      <li>Basic Salary: Rs {{number_format($basicSalary,2)}}</li>
      <li>Incentive: Rs  {{number_format($incentive,2)}} (upon meeting monthly targets)</li>
      <li><b>Total Monthly Salary: Rs {{number_format($total,2)}}</b></li>
    </ul>

    <p>We are excited to welcome you on board and look forward to your contributions as a valued member of the Task Media team. If you have any questions or need support during onboarding, please feel free to reach out to our support team.</p>

    <p><b>Welcome to Task & Earn</b><br>
    Let's grow together. Warm regards,<br>
    <b>Task & Earn Team [www.taskandearn.com]</b></p>

    <div class="footer">
      www.taskandearn.com
    </div>
  </div>
</body>
</html>
