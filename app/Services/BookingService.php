<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(
        protected BookingRefService $refService,
    ) {}

    public function create(array $data, string $bookingType): Booking
    {
        $booking = new Booking();
        $booking->uuid = (string) Str::uuid();
        $booking->booking_ref = $this->refService->generate($bookingType);
        $booking->user_id = auth()->id();
        $booking->fill($data);
        $booking->save();

        return $booking;
    }

    public function calculateTotal(float $unitPrice, float $discount, int $pax): float
    {
        return ($unitPrice - $discount) * $pax;
    }
}
