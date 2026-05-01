@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Blog</span>
            <h2 class="section-title">Stories & Travel Guides</h2>
            <p class="section-subtitle">Tips, insights, and stories from Bali's most beautiful villages</p>
        </div>

        @if($featured)
        <div class="card" style="margin-bottom:40px;display:grid;grid-template-columns:1fr 1fr;overflow:hidden">
            <div class="card-img-wrap" style="aspect-ratio:auto;min-height:320px">
                <img src="{{ $featured->featured_image ? asset('storage/'.$featured->featured_image) : asset('assets/customer/img/placeholder.jpg') }}" class="card-img" alt="{{ $featured->title }}" style="position:absolute;inset:0">
                <span class="card-badge red">{{ $featured->category->name ?? 'Featured' }}</span>
            </div>
            <div style="padding:40px;display:flex;flex-direction:column;justify-content:center">
                <div class="card-cat" style="margin-bottom:8px">{{ $featured->category->name ?? 'Blog' }}</div>
                <h2 style="font-size:1.5rem;font-weight:700;margin-bottom:12px;line-height:1.3;color:var(--navy)">
                    <a href="{{ route('blog.show',$featured->slug) }}" style="color:inherit">{{ $featured->title }}</a>
                </h2>
                <p style="color:var(--gray);margin-bottom:16px;line-height:1.7;font-family:'Roboto',sans-serif">
                    {{ Str::limit(strip_tags($featured->excerpt ?? $featured->content), 200) }}
                </p>
                <div class="card-meta" style="margin-bottom:16px">
                    <span><i class="bi bi-person"></i> {{ $featured->author->name ?? 'GODEVI' }}</span>
                    <span><i class="bi bi-calendar"></i> {{ $featured->published_at?->format('d M Y') }}</span>
                    <span><i class="bi bi-eye"></i> {{ $featured->views ?? 0 }} views</span>
                </div>
                <a href="{{ route('blog.show',$featured->slug) }}" class="btn btn-red">Read Article <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        @endif

        <div class="card-grid">
            @forelse($posts as $post)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $post->featured_image ? asset('storage/'.$post->featured_image) : asset('assets/customer/img/placeholder.jpg') }}" class="card-img" alt="{{ $post->title }}" loading="lazy">
                </div>
                <div class="card-body">
                    <div class="card-meta">
                        <span><i class="bi bi-calendar"></i> {{ $post->published_at?->format('d M Y') }}</span>
                        <span><i class="bi bi-person"></i> {{ $post->author->name ?? 'GODEVI' }}</span>
                        <span><i class="bi bi-eye"></i> {{ $post->views ?? 0 }}</span>
                    </div>
                    <h3 class="card-title"><a href="{{ route('blog.show',$post->slug) }}">{{ $post->title }}</a></h3>
                    <p style="font-size:.9rem;color:var(--gray);line-height:1.6;font-family:'Roboto',sans-serif">
                        {{ Str::limit(strip_tags($post->excerpt ?? $post->content), 120) }}
                    </p>
                </div>
                <div class="card-footer">
                    <span class="card-badge red" style="position:static;padding:4px 12px;font-size:.72rem">{{ $post->category->name ?? 'Blog' }}</span>
                    <a href="{{ route('blog.show',$post->slug) }}" class="btn btn-outline-dark btn-sm">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            @empty
            <div style="text-align:center;grid-column:1/-1;padding:60px 0">
                <i class="bi bi-journal-x" style="font-size:3rem;color:var(--gray)"></i>
                <p style="color:var(--gray);margin-top:12px">No blog posts available yet.</p>
            </div>
            @endforelse
        </div>

        <div style="margin-top:40px">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
