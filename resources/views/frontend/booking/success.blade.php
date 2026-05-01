@extends('layouts.app')
@section('content')
<div class="container section" style="max-width:600px;text-align:center;">
    <h1 style="color:var(--red);font-size:2.5rem;">&#10003;</h1>
    <h2>{{ __('booking.booking_success') }}</h2>
    <div class="card" style="margin:30px auto;">
        <div class="card-body">
            <p style="font-size:1.2rem;">{{ __('booking.booking_ref') }}</p>
            <h3 style="font-size:2rem;color:var(--red);margin:10px 0;">#{{ $booking->booking_ref }}</h3>
            <p>{{ $booking->item_name }}</p>
            <p>{{ __('booking.pax') }}: {{ $booking->pax }}</p>
            <p>{{ __('booking.total_price') }}: {{ __('general.currency_idr') }} {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
        </div>
    </div>
    <a href="{{ route('home') }}" class="btn btn-red">{{ __('booking.back_to_home') }}</a>
    <a href="{{ route('bookings.my') }}" class="btn btn-outline">{{ __('auth.my_bookings') }}</a>
</div>
@endsection
