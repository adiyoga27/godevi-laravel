@extends('layouts.app')
@section('content')
<div class="container section" style="text-align:center;padding:100px 20px;">
    <h1 style="font-size:5rem;color:var(--accent);">500</h1>
    <h2>Server Error</h2>
    <p>Something went wrong. Please try again later.</p>
    <a href="{{ route('home') }}" class="btn btn-red">Go Home</a>
</div>
@endsection
