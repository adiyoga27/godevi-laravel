@extends('layouts.app')
@section('content')

<section style="position:relative; min-height:450px; display:flex; align-items:flex-end; background:url('{{ asset('storage/blogs/' . $post->post_thumbnail) }}') center/cover; padding:140px 0 60px;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(0,0,0,.15) 0%, rgba(0,0,0,.8) 100%);"></div>
    <div class="container" style="position:relative; z-index:1; max-width:800px;">
        <span class="section-label" style="background:rgba(255,255,255,.15); color:#fff; backdrop-filter:blur(8px);">{{ $post->category->name ?? 'Blog' }}</span>
        <h1 style="font-size:clamp(1.6rem,3vw,2.4rem); font-weight:800; color:#fff; margin-top:16px; letter-spacing:-.01em; line-height:1.2;">{{ $post->post_title }}</h1>
        <div style="display:flex; gap:20px; margin-top:16px; flex-wrap:wrap; align-items:center;">
            <span style="color:rgba(255,255,255,.85); font-size:.88rem;"><i class="bi bi-person-circle"></i> {{ $post->user->name ?? 'Admin' }}</span>
            <span style="color:rgba(255,255,255,.85); font-size:.88rem;"><i class="bi bi-calendar"></i> {{ $post->created_at->format('M d, Y') }}</span>
            @if(isset($post->views))
            <span style="color:rgba(255,255,255,.85); font-size:.88rem;"><i class="bi bi-eye"></i> {{ $post->views }} views</span>
            @endif
        </div>
    </div>
</section>

<section class="section" style="padding-top:60px;">
    <div class="container" style="max-width:800px;">

        @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-error" style="margin-bottom:20px;">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
        @endif

        <article  style="color:var(--gray); line-height:2; font-size:1.02rem;">
            {!! $post->post_content !!}
        </article>

        <hr style="border-color:var(--border); margin:40px 0;">

        @if(isset($comments))
        <div  style="margin-top:20px;">
            <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:24px;">{{ count($comments) }} Comments</h3>
            @foreach($comments as $comment)
            <div style="display:flex; gap:14px; padding:20px 0; border-bottom:1px solid var(--border);">
                <img src="{{ $comment->users && $comment->users->avatar ? asset('storage/users/'.$comment->users->avatar) : asset('assets/customer/img/user1.jpg') }}" alt="Avatar" style="width:48px; height:48px; border-radius:50%; object-fit:cover; flex-shrink:0;">
                <div>
                    <div style="font-weight:600; font-size:.92rem;">{{ $comment->users ? $comment->users->name : 'Anonymous' }}</div>
                    <div style="font-size:.78rem; color:var(--gray); margin-bottom:6px;">{{ $comment->created_at->format('F d, Y h:i a') }}</div>
                    <p style="font-size:.92rem; color:var(--text); line-height:1.7; margin:0;">{{ $comment->comment }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div  style="margin-top:40px;">
            @auth
                <h3 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Leave a Reply</h3>
                <form action="{{ route('blog.comment.store', $post->slug) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="comment">Your Comment</label>
                        <textarea name="comment" id="comment" class="form-input" rows="4" placeholder="Share your thoughts..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-red">Post Comment</button>
                </form>
            @else
                <div class="card" style="background:var(--primary-light); border:1px solid var(--red);">
                    <div class="card-body" style="text-align:center; padding:24px;">
                        <p style="margin:0; color:var(--red); font-weight:500;">Please <a href="{{ route('login') }}" style="font-weight:700;">Login</a> to leave a comment.</p>
                    </div>
                </div>
            @endauth
        </div>
        @endif
    </div>
</section>

@if(isset($related) && $related->count())
<section class="section" style="background:var(--bg);">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Read More</span>
            <h2 class="section-title">Related Posts</h2>
            <p class="section-subtitle">Continue exploring our stories and guides</p>
        </div>
        <div class="card-grid">
            @foreach($related->take(3) as $rec)
            <div class="card">
                <div class="card-img-wrap">
                    <img class="card-img" src="{{ asset('storage/blogs/' . $rec->post_thumbnail) }}" alt="{{ $rec->post_title }}">
                    <div class="card-img-overlay"></div>
                    <span class="card-badge primary">{{ $rec->category->name ?? 'Blog' }}</span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><a href="{{ route('blog.show', $rec->slug) }}">{{ $rec->post_title }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-person-circle"></i> {{ $rec->user->name ?? 'Admin' }}</span>
                        <span><i class="bi bi-calendar"></i> {{ $rec->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('blog.show', $rec->slug) }}" class="btn btn-outline btn-sm">Read More</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
