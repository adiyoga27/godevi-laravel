<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Booking;

class CheckoutController extends Controller
{
    public function show(string $ref)
    {
        $booking = Booking::where('booking_ref', $ref)->firstOrFail();
        if ($booking->payment_status === 'paid') {
            return redirect()->route('bookings.success', $booking->booking_ref);
        }
        return view('frontend.checkout.show', compact('booking'));
    }
}
