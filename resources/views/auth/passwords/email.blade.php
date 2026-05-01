@extends('layouts.app')
@section('content')
<div class="container" style="max-width:450px;padding:60px 20px;">
    <h2 style="text-align:center;">{{ __('auth.forgot_password') }}</h2>
    @include('components.alert')
    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">{{ __('auth.email') }}</label>
            <input type="email" name="email" class="form-input" required>
        </div>
        <button type="submit" class="btn btn-red" style="width:100%;">Send Reset Link</button>
    </form>
</div>
@endsection
