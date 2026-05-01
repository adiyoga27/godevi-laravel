<!DOCTYPE html>
<html><head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
    <div style="background: #2d6a4f; color: #fff; padding: 20px; text-align: center;"><h1>GODEVI</h1></div>
    <div style="padding: 20px;">
        <h2>Payment Receipt</h2>
        <p>Dear {{ $booking->customer_name }},</p>
        <p>Thank you for your payment. Here is your receipt:</p>
        <table style="width:100%; border-collapse: collapse; margin: 20px 0;">
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Booking Ref</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->booking_ref }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Item</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->item_name }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Amount Paid</strong></td><td style="padding:8px;border:1px solid #ddd;">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td></tr>
            <tr><td style="padding:8px;border:1px solid #ddd;background:#f5f5f5;"><strong>Date</strong></td><td style="padding:8px;border:1px solid #ddd;">{{ $booking->created_at->format('d M Y H:i') }}</td></tr>
        </table>
        <p>Thank you for booking with GODEVI!</p>
    </div>
</body></html>
