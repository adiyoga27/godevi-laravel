<?php

namespace App\Services;

use App\Models\Booking;

class BookingRefService
{
    public function generate(string $type): string
    {
        $prefix = match ($type) {
            'event' => 'EVT',
            'homestay' => 'HST',
            'package' => 'PKG',
            default => 'BKG',
        };

        $year = date('Y');

        $last = Booking::where('booking_ref', 'like', $prefix . '-' . $year . '-%')
            ->orderBy('booking_ref', 'desc')
            ->first();

        if ($last) {
            $parts = explode('-', $last->booking_ref);
            $seq = (int) end($parts) + 1;
        } else {
            $seq = 1;
        }

        return sprintf('%s-%s-%05d', $prefix, $year, $seq);
    }
}
