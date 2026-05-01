@extends('layouts.app')
@section('title', 'Payment Error')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-sm">
                <div class="card-body py-5">
                    <i class="bx bx-error-circle" style="font-size: 80px; color: #dc3545;"></i>
                    <h2 class="mt-3">Payment Failed</h2>
                    <p class="text-muted">Sorry, your payment could not be processed. Please try again or contact support.</p>
                    <a href="{{ route('home') }}" class="btn btn-danger mt-3">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
