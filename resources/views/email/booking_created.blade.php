<!DOCTYPE html>
<html>
<head>
    <title>New Booking Notification</title>
</head>
<body>
    <h2>New Booking Notification</h2>
    <p>You have received a new booking from <strong>{{ $booking->first_name }} {{ $booking->last_name }}</strong>.</p>
    <p><strong>Package:</strong> {{ $booking->packages }}</p>
    <p><strong>Destination:</strong> {{ $booking->destination }}</p>
    <p><strong>Time:</strong> {{ now()->format('Y-m-d h:i A') }}</p>
    <p>Thank you.</p>
</body>
</html>
