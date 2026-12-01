<!DOCTYPE html>
<html>
<head>
    <title>Professional Account Application Update</title>
</head>
<body>
    <div class="email-container">
        <h2>Hello {{ $professional->first_name }},</h2>
        <p>Thank you for your interest in joining our professional team.</p>
        
        <p>Unfortunately, we are unable to approve your professional account application at this time.</p>
        
        @if($reason)
            <p><strong>Reason:</strong> {{ $reason }}</p>
        @endif
        
        <p>If you have any questions or would like to reapply in the future, please contact our support team.</p>
        
        <br>
        <p>Best Regards,<br><strong>Vedic Remedy Team</strong></p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Vedic Remedy. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
