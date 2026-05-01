@extends('layouts.app')
@section('content')
<div class="container section" style="text-align:center;padding:100px 20px;">
    <h1 style="font-size:5rem;color:var(--red);">404</h1>
    <h2>Page Not Found</h2>
    <p>The page you're looking for doesn't exist.</p>
    <a href="{{ route('home') }}" class="btn btn-red">Go Home</a>
</div>
@endsection
