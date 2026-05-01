@extends('layouts.admin')
@section('title', 'Booking Detail')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Bookings</a></li>
<li class="breadcrumb-item active">{{ $booking->booking_ref }}</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Booking #{{ $booking->booking_ref }}</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered">
            <tbody>
            <tr><td width="200"><strong>Reference</strong></td><td>{{ $booking->booking_ref }}</td></tr>
            <tr><td><strong>Customer</strong></td><td>{{ $booking->customer_name }}</td></tr>
            <tr><td><strong>Email</strong></td><td>{{ $booking->customer_email }}</td></tr>
            <tr><td><strong>Phone</strong></td><td>{{ $booking->customer_phone }}</td></tr>
            <tr><td><strong>Item</strong></td><td>{{ $booking->item_name }}</td></tr>
            <tr><td><strong>Pax</strong></td><td>{{ $booking->pax }}</td></tr>
            @if($booking->nights)<tr><td><strong>Nights</strong></td><td>{{ $booking->nights }}</td></tr>@endif
            <tr><td><strong>Total</strong></td><td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td></tr>
            <tr><td><strong>Status</strong></td><td>@include('admin.bookings._status', ['status' => $booking->payment_status])</td></tr>
            @if($booking->special_note)<tr><td><strong>Notes</strong></td><td>{{ $booking->special_note }}</td></tr>@endif
            </tbody>
        </table>
    </div>
</div>
@endsection
