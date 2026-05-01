<!DOCTYPE html>
<html><head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
    <div style="background: #2d6a4f; color: #fff; padding: 20px; text-align: center;">
        <h1>GODEVI</h1>
    </div>
    <div style="padding: 20px;">
        <h2>Booking Confirmed!</h2>
        <p>Dear {{ $booking->customer_name }},</p>
        <p>Your booking has been confirmed. Here are your booking details:</p>
        <table style="width:100%; border-collapse: collapse; margin: 20px 0;">
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Booking Ref</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->booking_ref }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Item</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->item_name }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Pax</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->pax }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Total</strong></td><td style="padding:8px;border:1px solid #ddd;">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Status</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->payment_status }}</td></tr>
        </table>
        <p>Thank you for choosing GODEVI!</p>
    </div>
</body></html>
