@extends('layouts.app')
@section('content')
<div class="container section" style="max-width:600px;">
    <h2>{{ __('booking.booking_details') }}</h2>
    <div class="card"><div class="card-body">
        <p><strong>{{ __('booking.booking_ref') }}:</strong> #{{ $booking->booking_ref }}</p>
        <p><strong>Item:</strong> {{ $booking->item_name }}</p>
        <p><strong>Pax:</strong> {{ $booking->pax }}</p>
        @if($booking->booking_date)<p><strong>{{ __('booking.booking_date') }}:</strong> {{ $booking->booking_date->format('d M Y') }}</p>@endif
        @if($booking->checkin_date)<p><strong>{{ __('booking.check_in') }}:</strong> {{ $booking->checkin_date->format('d M Y') }}</p>@endif
        @if($booking->checkout_date)<p><strong>{{ __('booking.check_out') }}:</strong> {{ $booking->checkout_date->format('d M Y') }}</p>@endif
        <p><strong>{{ __('booking.total_price') }}:</strong> {{ __('general.currency_idr') }} {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
        <p><strong>{{ __('booking.status') }}:</strong> {{ $booking->payment_status }}</p>
    </div></div>
</div>
@endsection
