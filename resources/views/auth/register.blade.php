@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="auth-card">
            <div class="section-header" style="margin-bottom:24px">
                <span class="section-label">Get Started</span>
                <h2 class="section-title" style="font-size:1.6rem">Register</h2>
            </div>
            @include('components.alert')
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required></div>
                <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" class="form-input" value="{{ old('email') }}" required></div>
                <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-input" required></div>
                <button type="submit" class="btn btn-red" style="width:100%">Register</button>
            </form>
            <p style="text-align:center;margin-top:20px;font-size:.88rem;color:var(--gray)">
                Already have an account? <a href="{{ route('login') }}" style="color:var(--red);font-weight:600">Login</a>
            </p>
        </div>
    </div>
</section>
@endsection
