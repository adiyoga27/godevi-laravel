@extends('layouts.app')
@section('title', 'Payment Successful')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-sm">
                <div class="card-body py-5">
                    <i class="bx bx-check-circle" style="font-size: 80px; color: #28a745;"></i>
                    <h2 class="mt-3">Payment Successful!</h2>
                    <p class="text-muted">Your payment has been processed successfully. Thank you for your booking.</p>
                    <a href="{{ route('home') }}" class="btn btn-danger mt-3">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
