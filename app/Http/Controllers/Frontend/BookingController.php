<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreEventBookingRequest;
use App\Http\Requests\Frontend\StoreHomestayBookingRequest;
use App\Http\Requests\Frontend\StorePackageBookingRequest;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Homestay;
use App\Models\Package;
use App\Services\BookingService;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function storeEvent(StoreEventBookingRequest $request, $id, BookingService $bookingService, MidtransService $midtrans)
    {
        $event = Event::active()->findOrFail($id);
        if ($event->capacity && $request->pax > $event->capacity) {
            return back()->with('error', 'Not enough capacity available.');
        }

        $unitPrice = $event->is_free ? 0 : ($event->price - $event->discount);
        $totalAmount = $bookingService->calculateTotal($unitPrice, 0, $request->pax);

        DB::beginTransaction();
        try {
            $booking = $bookingService->create([
                'bookable_type' => Event::class,
                'bookable_id' => $event->id,
                'item_name' => $event->name,
                'unit_price' => $unitPrice,
                'discount_amount' => 0,
                'pax' => $request->pax,
                'total_amount' => $totalAmount,
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                'booking_date' => $request->booking_date,
                'special_note' => $request->special_note,
            ], 'event');

            if ($totalAmount > 0) {
                $snap = $midtrans->createTransaction($booking);
                $booking->snap_token = $snap['token'];
                $booking->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Booking failed. Please try again.');
        }

        return $totalAmount > 0
            ? redirect()->route('checkout', $booking->booking_ref)
            : redirect()->route('bookings.success', $booking->booking_ref);
    }

    public function storeHomestay(StoreHomestayBookingRequest $request, $id, BookingService $bookingService, MidtransService $midtrans)
    {
        $homestay = Homestay::active()->findOrFail($id);
        $checkin = \Carbon\Carbon::parse($request->checkin_date);
        $checkout = \Carbon\Carbon::parse($request->checkout_date);
        $nights = $checkin->diffInDays($checkout) ?: 1;
        $unitPrice = $homestay->price_per_night - $homestay->discount;
        $totalAmount = $nights * max(0, $unitPrice);

        DB::beginTransaction();
        try {
            $booking = $bookingService->create([
                'bookable_type' => Homestay::class,
                'bookable_id' => $homestay->id,
                'item_name' => $homestay->name,
                'unit_price' => $unitPrice,
                'discount_amount' => 0,
                'pax' => $request->guests,
                'total_amount' => $totalAmount,
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                'checkin_date' => $request->checkin_date,
                'checkout_date' => $request->checkout_date,
                'nights' => $nights,
                'special_note' => $request->special_note,
            ], 'homestay');

            $snap = $midtrans->createTransaction($booking);
            $booking->snap_token = $snap['token'];
            $booking->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Booking failed. Please try again.');
        }

        return redirect()->route('checkout', $booking->booking_ref);
    }

    public function storePackage(StorePackageBookingRequest $request, $id, BookingService $bookingService, MidtransService $midtrans)
    {
        $package = Package::active()->findOrFail($id);
        $unitPrice = $package->price - $package->discount;
        $totalAmount = $bookingService->calculateTotal($unitPrice, 0, $request->pax);

        DB::beginTransaction();
        try {
            $booking = $bookingService->create([
                'bookable_type' => Package::class,
                'bookable_id' => $package->id,
                'item_name' => $package->name,
                'unit_price' => $unitPrice,
                'discount_amount' => 0,
                'pax' => $request->pax,
                'total_amount' => $totalAmount,
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                'booking_date' => $request->booking_date,
                'special_note' => $request->special_note,
            ], 'package');

            $snap = $midtrans->createTransaction($booking);
            $booking->snap_token = $snap['token'];
            $booking->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Booking failed. Please try again.');
        }

        return redirect()->route('checkout', $booking->booking_ref);
    }

    public function success(string $ref)
    {
        $booking = Booking::where('booking_ref', $ref)->firstOrFail();
        return view('frontend.booking.success', compact('booking'));
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('frontend.booking.my', compact('bookings'));
    }

    public function show(string $ref)
    {
        $booking = Booking::where('booking_ref', $ref)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        return view('frontend.booking.show', compact('booking'));
    }
}
