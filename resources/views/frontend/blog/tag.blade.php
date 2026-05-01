@extends('layouts.app')
@section('content')
<div class="container section">
    <h1 class="section-title">Tag: {{ $tag->name }}</h1>
    <div class="card-grid">
        @foreach($posts as $post)
        <div class="card">
            <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://placehold.co/400x250?text=Blog' }}" class="card-img" alt="{{ $post->title }}" loading="lazy" width="400" height="250">
            <div class="card-body"><h3 class="card-title">{{ $post->title }}</h3><a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline btn-sm">{{ __('general.read_more') }}</a></div>
        </div>
        @endforeach
    </div>
    {{ $posts->links() }}
</div>
@endsection
