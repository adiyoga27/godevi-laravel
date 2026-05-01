@extends('layouts.app')
@section('content')
<div class="container" style="max-width:450px;padding:60px 20px;">
    <h2 style="text-align:center;">Reset Password</h2>
    @include('components.alert')
    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">
        <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-input" required>
        </div>
        <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-input" required>
        </div>
        <button type="submit" class="btn btn-red" style="width:100%;">Reset Password</button>
    </form>
</div>
@endsection
