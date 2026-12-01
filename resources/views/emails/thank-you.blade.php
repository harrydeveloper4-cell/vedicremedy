<!DOCTYPE html>
<html>
<head>
    <title>Thank You</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            background-color: #f4f4f4;
            margin-bottom: 30px;
        }
        .content {
            padding: 20px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #777;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Thank You for Your Session!</h2>
    </div>

    <div class="content">
        <p>Dear {{ $booking->first_name }},</p>

        <p>We hope you enjoyed your session with us today. We truly appreciate your trust in VedicRemedy and are grateful for the opportunity to serve you.</p>

        <p>Your feedback is incredibly valuable to us. We would love to hear about your experience!</p>

        <p style="text-align: center;">
            <a href="{{ route('reviews') }}" class="button">Leave a Review</a>
        </p>

        <p>If you'd like to explore more of our services or book another session, please visit our services page:</p>

        <p style="text-align: center;">
            <a href="{{ route('home') }}" class="button" style="background-color: #2196F3;">View Our Services</a>
        </p>

        <p>We look forward to serving you again soon!</p>

        <p>Best regards,<br>
        <strong>The VedicRemedy Team</strong></p>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} VedicRemedy. All rights reserved.</p>
        <p>This email was sent to {{ $booking->email }}</p>
    </div>
</body>
</html>
