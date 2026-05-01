@extends('layouts.app')
@section('content')

    <div class="page-title-area ptb-100">
        <div class="container">
            <div class="page-title-content">
                <h1>Search Results</h1>
                <ul>
                    <li class="item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="item"><a href="#"><i class='bx bx-chevrons-right'></i>Search: {{ $query }}</a></li>
                </ul>
            </div>
        </div>
        <div class="bg-image">
            <img src="{{ asset('assets/customer/img/page-title-area/faq.jpg') }}" alt="Demo Image">
        </div>
    </div>

    <section class="search-section ptb-100 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-4">
                    <form action="{{ route('search') }}" method="GET" class="search-form-inline">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" value="{{ $query }}" placeholder="Search events, homestays, packages, blog...">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-danger"><i class='bx bx-search-alt'></i> Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if($events->count())
            <div class="section-title">
                <h3>Events ({{ $events->count() }})</h3>
            </div>
            <div class="row mb-5">
                @foreach($events as $event)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="item-single mb-30">
                            <div class="image">
                                <img src="{{ $event->images->first() ? asset('storage/events/' . $event->images->first()->file) : asset('assets/customer/img/default.jpg') }}" 
                                    style="height:200px; width:100%; object-fit:cover;" alt="{{ $event->name }}">
                            </div>
                            <div class="content">
                                <h3><a href="{{ route('events.show', $event->slug) }}">{{ $event->name }}</a></h3>
                                <span class="price">@if($event->is_free) Free @else Rp {{ number_format($event->price, 0, ',', '.') }} @endif</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            @if($homestays->count())
            <div class="section-title">
                <h3>Homestays ({{ $homestays->count() }})</h3>
            </div>
            <div class="row mb-5">
                @foreach($homestays as $homestay)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="item-single mb-30">
                            <div class="image">
                                <img src="{{ $homestay->images->first() ? asset('storage/homestays/' . $homestay->images->first()->file) : asset('assets/customer/img/default.jpg') }}" 
                                    style="height:200px; width:100%; object-fit:cover;" alt="{{ $homestay->name }}">
                            </div>
                            <div class="content">
                                <h3><a href="{{ route('homestays.show', $homestay->slug) }}">{{ $homestay->name }}</a></h3>
                                <span class="price">Rp {{ number_format($homestay->price, 0, ',', '.') }}/night</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            @if($packages->count())
            <div class="section-title">
                <h3>Tour Packages ({{ $packages->count() }})</h3>
            </div>
            <div class="row mb-5">
                @foreach($packages as $package)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="item-single mb-30">
                            <div class="image">
                                <img src="{{ $package->images->first() ? asset('storage/packages/' . $package->images->first()->file) : asset('assets/customer/img/default.jpg') }}" 
                                    style="height:200px; width:100%; object-fit:cover;" alt="{{ $package->name }}">
                            </div>
                            <div class="content">
                                <h3><a href="{{ route('packages.show', $package->slug) }}">{{ $package->name }}</a></h3>
                                <span class="price">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            @if($posts->count())
            <div class="section-title">
                <h3>Blog Posts ({{ $posts->count() }})</h3>
            </div>
            <div class="row mb-5">
                @foreach($posts as $post)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="item-single mb-30">
                            <div class="image">
                                <img src="{{ asset('storage/blogs/' . $post->featured_image) }}" 
                                    style="height:200px; width:100%; object-fit:cover;" alt="{{ $post->title }}">
                            </div>
                            <div class="content">
                                <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                                <p>{{ \Illuminate\Support\Str::words(strip_tags($post->content), 15) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            @if($events->isEmpty() && $homestays->isEmpty() && $packages->isEmpty() && $posts->isEmpty())
            <div class="text-center py-5">
                <h3>No results found for "{{ $query }}"</h3>
                <p>Try a different search term or browse our categories.</p>
            </div>
            @endif
        </div>
    </section>

@endsection
