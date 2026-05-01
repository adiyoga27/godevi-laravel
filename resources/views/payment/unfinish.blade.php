@extends('layouts.app')
@section('title', 'Payment Pending')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-sm">
                <div class="card-body py-5">
                    <i class="bx bx-time-five" style="font-size: 80px; color: #ffc107;"></i>
                    <h2 class="mt-3">Payment Pending</h2>
                    <p class="text-muted">Your payment is being processed. Please wait for confirmation.</p>
                    <a href="{{ route('home') }}" class="btn btn-danger mt-3">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
