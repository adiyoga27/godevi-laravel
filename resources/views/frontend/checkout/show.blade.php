@extends('layouts.app')
@section('content')

<section class="section" style="padding-top:120px;">
    <div class="container" style="max-width:600px;">

        @include('components.alert')

        <div class="section-header reveal">
            <span class="section-label">Checkout</span>
            <h2 class="section-title">{{ __('booking.pay_now') }}</h2>
            <p class="section-subtitle">Complete your booking payment to confirm</p>
        </div>

        <div class="card">
            <div class="card-body" style="padding:32px;">

                <div style="margin-bottom:24px;">
                    <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Booking Reference</div>
                    <div style="font-size:1.1rem; font-weight:700; color:var(--red); font-family:monospace;">{{ $booking->booking_ref }}</div>
                </div>

                <hr style="border-color:var(--border); margin:0 0 20px 0;">

                <div style="display:grid; gap:12px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:.9rem; color:var(--gray);">Item</span>
                        <span style="font-weight:600; font-size:.92rem;">{{ $booking->item_name }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:.9rem; color:var(--gray);">Customer Name</span>
                        <span style="font-weight:600; font-size:.92rem;">{{ $booking->customer_name }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:.9rem; color:var(--gray);">Email</span>
                        <span style="font-weight:600; font-size:.92rem;">{{ $booking->customer_email }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:.9rem; color:var(--gray);">Pax</span>
                        <span style="font-weight:600; font-size:.92rem;">{{ $booking->pax }}</span>
                    </div>
                    @if($booking->nights)
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:.9rem; color:var(--gray);">{{ __('booking.nights') }}</span>
                        <span style="font-weight:600; font-size:.92rem;">{{ $booking->nights }}</span>
                    </div>
                    @endif
                </div>

                <hr style="border-color:var(--border); margin:0 0 20px 0;">

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                    <span style="font-size:1rem; font-weight:600;">{{ __('booking.total_price') }}</span>
                    <span style="font-size:1.5rem; font-weight:800; color:var(--red);">{{ __('general.currency_idr') }} {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>

                @if($booking->snap_token)
                <button id="pay-button" class="btn btn-accent btn-lg" style="width:100%; justify-content:center;">
                    <i class="bi bi-shield-check"></i> {{ __('booking.pay_now') }}
                </button>
                @else
                <a href="{{ route('bookings.success', $booking->booking_ref) }}" class="btn btn-red btn-lg" style="width:100%; justify-content:center; display:inline-flex;">
                    <i class="bi bi-check-circle"></i> Continue
                </a>
                @endif

                <a href="{{ route('bookings.my') }}" class="btn btn-outline btn-sm" style="width:100%; justify-content:center; margin-top:12px;">
                    <i class="bi bi-arrow-left"></i> Back to My Bookings
                </a>
            </div>
        </div>
    </div>
</section>

@if($booking->snap_token)
<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function() {
    snap.pay('{{ $booking->snap_token }}', {
        onSuccess: function(result) { window.location.href = '{{ route("bookings.success", $booking->booking_ref) }}'; },
        onPending: function(result) { window.location.href = '{{ route("bookings.success", $booking->booking_ref) }}'; },
        onError: function(result) { alert('Payment failed. Please try again.'); }
    });
});
</script>
@endif

@endsection
