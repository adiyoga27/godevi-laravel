@extends('layouts.app')
@section('content')
<div class="container section">
    <h2>{{ __('auth.my_bookings') }}</h2>
    @if($bookings->count())
    <div class="card-grid">
        @foreach($bookings as $b)
        <div class="card">
            <div class="card-body">
                <strong>#{{ $b->booking_ref }}</strong> — {{ $b->item_name }}
                <div class="card-meta">{{ $b->created_at->format('d M Y') }}</div>
                <div>{{ __('general.currency_idr') }} {{ number_format($b->total_amount, 0, ',', '.') }}</div>
                <span style="padding:4px 10px;border-radius:4px;font-size:.8rem;background:
                    @if($b->payment_status == 'paid' || $b->payment_status == 'confirmed') #d4edda
                    @elseif($b->payment_status == 'cancelled') #f8d7da
                    @else #fff3cd @endif
                ">{{ $b->payment_status }}</span>
            </div>
        </div>
        @endforeach
    </div>
    {{ $bookings->links() }}
    @else
    <p>{{ __('booking.no_bookings') }}</p>
    @endif
</div>
@endsection
