@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="auth-card">
            <div class="section-header" style="margin-bottom:24px">
                <span class="section-label">Welcome Back</span>
                <h2 class="section-title" style="font-size:1.6rem">Login</h2>
            </div>
            @include('components.alert')
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" class="form-input" value="{{ old('email') }}" required autofocus></div>
                <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-input" required></div>
                <div class="form-group" style="display:flex;justify-content:space-between;align-items:center;font-size:.85rem">
                    <label><input type="checkbox" name="remember" style="margin-right:5px"> Remember Me</label>
                    <a href="{{ route('password.request') }}" style="color:var(--red)">Forgot Password?</a>
                </div>
                <button type="submit" class="btn btn-red" style="width:100%;margin-bottom:14px">Login</button>
            </form>
            <div style="text-align:center;margin:18px 0;color:var(--gray)">— OR —</div>
            <a href="{{ route('auth.google') }}" class="btn btn-outline-dark" style="width:100%;margin-bottom:8px;display:flex;align-items:center;justify-content:center;gap:8px;border-color:#ddd;color:var(--text)">
                <i class="bi bi-google"></i> Login with Google
            </a>
            <a href="{{ route('auth.facebook') }}" class="btn btn-outline-dark" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;background:#1877f2;border-color:#1877f2;color:#fff">
                <i class="bi bi-facebook"></i> Login with Facebook
            </a>
            <p style="text-align:center;margin-top:20px;font-size:.88rem;color:var(--gray)">
                Don't have an account? <a href="{{ route('register') }}" style="color:var(--red);font-weight:600">Register</a>
            </p>
        </div>
    </div>
</section>
@endsection
