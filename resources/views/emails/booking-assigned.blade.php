<!DOCTYPE html>
<html>
<head>
    <title>Booking Assigned</title>
</head>
<body>
    <h2>Hi {{ $booking->first_name }},</h2>

    <p>Your booking for <strong>{{ $booking->service->name }}</strong> has been successfully assigned to a professional.</p>

    <p><strong>Service Type:</strong> {{ $booking->service_type }}</p>
    <p><strong>Price:</strong> ${{ number_format($booking->price, 2) }}</p>

    <p>You will be contacted shortly by the assigned professional.</p>

    <br>
    <p>Thanks,<br>Team</p>
</body>
</html>
