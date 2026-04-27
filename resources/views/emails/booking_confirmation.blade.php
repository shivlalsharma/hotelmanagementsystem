<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmation</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
        <h1 style="color: #d97706; text-align: center;">Hotel Luxury</h1>
        <h2 style="text-align: center;">Booking Confirmation</h2>
        <p>Dear {{ $booking->user->name }},</p>
        <p>Thank you for choosing Hotel Luxury. Your booking has been confirmed!</p>
        
        <div style="background: #f9f9f9; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Booking ID:</strong> #{{ $booking->id }}</p>
            <p><strong>Room Type:</strong> {{ $booking->room->roomType->name }}</p>
            <p><strong>Check-in:</strong> {{ $booking->check_in }}</p>
            <p><strong>Check-out:</strong> {{ $booking->check_out }}</p>
            <p><strong>Total Price:</strong> ${{ number_format($booking->total_price, 2) }}</p>
        </div>
        
        <p>We look forward to welcoming you to our hotel.</p>
        <p>If you have any questions, please feel free to contact us.</p>
        
        <p style="text-align: center; font-size: 12px; color: #999;">
            &copy; {{ date('Y') }} Hotel Luxury. All rights reserved.
        </p>
    </div>
</body>
</html>
