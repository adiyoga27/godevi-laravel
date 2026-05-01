<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookService
{
    public function handle(Request $request): array
    {
        $payload = $request->all();

        $expectedSignature = hash('sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            config('midtrans.server_key')
        );

        if ($expectedSignature !== ($payload['signature_key'] ?? '')) {
            Log::warning('Midtrans webhook: invalid signature', ['order_id' => $payload['order_id'] ?? 'unknown']);

            return ['status' => 'error', 'message' => 'Invalid signature'];
        }

        $payment = Payment::where('order_id', $payload['order_id'])->first();
        if ($payment && $payment->is_processed) {
            return ['status' => 'already_processed'];
        }

        $transactionStatus = $payload['transaction_status'];
        $bookingStatus = match ($transactionStatus) {
            'capture', 'settlement' => 'paid',
            'pending' => 'pending',
            'deny', 'cancel' => 'cancelled',
            'expire' => 'expired',
            'refund' => 'refunded',
            default => 'pending',
        };

        $booking = Booking::where('booking_ref', $payload['order_id'])->first();
        if ($booking) {
            $booking->payment_status = $bookingStatus;
            $booking->save();
        }

        Payment::updateOrCreate(
            ['order_id' => $payload['order_id']],
            [
                'booking_id' => $booking?->id,
                'transaction_id' => $payload['transaction_id'] ?? null,
                'merchant_id' => $payload['merchant_id'] ?? null,
                'payment_type' => $payload['payment_type'] ?? null,
                'gross_amount' => $payload['gross_amount'] ?? 0,
                'currency' => $payload['currency'] ?? 'IDR',
                'transaction_status' => $transactionStatus,
                'fraud_status' => $payload['fraud_status'] ?? null,
                'signature_key' => $payload['signature_key'] ?? '',
                'status_code' => $payload['status_code'] ?? '',
                'status_message' => $payload['status_message'] ?? '',
                'transaction_time' => $payload['transaction_time'] ?? null,
                'settlement_time' => $payload['settlement_time'] ?? null,
                'raw_response' => $payload,
                'is_processed' => true,
            ]
        );

        if ($booking && $bookingStatus === 'paid') {
            // SendBookingConfirmationEmail::dispatch($booking);
        }

        return ['status' => 'ok'];
    }
}
