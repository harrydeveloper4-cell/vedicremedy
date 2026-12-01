<!DOCTYPE html>
<html>
<head>
    <title>Professional Account Approved</title>
</head>
<body>
    <div class="email-container">
        <h2>Congratulations, {{ $professional->first_name }}!</h2>
        <p>Your professional account application has been approved.</p>
        
        <p>You can now login to your professional dashboard:</p>
        <p><a href="{{ route('professional.login') }}" target="_blank" style="background: #28a745; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Login to Dashboard</a></p>
        
        <p>We're excited to have you as part of our professional team!</p>
        
        <br>
        <p>Best Regards,<br><strong>Vedic Remedy Team</strong></p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Vedic Remedy. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
