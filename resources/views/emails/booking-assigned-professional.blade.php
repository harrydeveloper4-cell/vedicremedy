<!DOCTYPE html>
<html>
<head>
    <title>New Booking Assigned</title>
</head>
<body>
    <h2>Hello {{ $professional->first_name }},</h2>

    <p>You have been assigned a new booking.</p>

    <p><strong>Service Name:</strong> {{ $booking->service->name }}</p>
    <p><strong>Service Type:</strong> {{ $booking->service_type }}</p>
    <p><strong>Client Name:</strong> {{ $booking->first_name }} {{ $booking->last_name }}</p>
    <p><strong>Client Email:</strong> {{ $booking->email }}</p>
    <p><strong>Price:</strong> ${{ number_format($booking->price, 2) }}</p>

    <p>Please contact the client as soon as possible.</p>

    <br>
    <p>Thanks,<br>Team</p>
</body>
</html>
