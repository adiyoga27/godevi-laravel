<?php

namespace App\Services;

use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function createTransaction(Booking $booking): array
    {
        $transactionDetails = [
            'order_id' => $booking->booking_ref,
            'gross_amount' => (int) $booking->total_amount,
        ];

        $customerDetails = [
            'first_name' => $booking->customer_name,
            'email' => $booking->customer_email,
            'phone' => $booking->customer_phone,
        ];

        $itemDetails = [[
            'id' => $booking->bookable_type . '-' . $booking->bookable_id,
            'price' => (int) $booking->unit_price,
            'quantity' => $booking->pax,
            'name' => $booking->item_name,
        ]];

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
            'expiry' => ['unit' => 'hours', 'duration' => 24],
        ];

        $snapToken = Snap::getSnapToken($params);

        return ['token' => $snapToken, 'redirect_url' => null];
    }
}
