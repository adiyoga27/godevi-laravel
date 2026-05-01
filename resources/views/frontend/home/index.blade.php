@extends('layouts.app')
@section('content')

{{-- HERO SLIDER --}}
<section class="hero-slider">
    <div class="slider-wrapper">
        @php
        $slides = [
            ['img' => 'storage/sliders/slide-1.jpg', 'title' => 'Authentic Village Experience', 'desc' => 'Discover the real Bali through its traditional villages, culture, and warm hospitality.'],
            ['img' => 'storage/sliders/slide-2.jpg', 'title' => 'Local Economic Improvement', 'desc' => 'Empowering local communities through sustainable tourism initiatives across Bali villages.'],
            ['img' => 'storage/sliders/slide-3.jpg', 'title' => 'Socially Responsible Tourism', 'desc' => 'Travel with purpose — respect local culture, protect the environment, and give back.'],
            ['img' => 'storage/sliders/slide-4.jpg', 'title' => 'Worry Free Travel Service', 'desc' => 'Let us handle everything — curated experiences, trusted homestays, and seamless bookings.'],
        ];
        @endphp
        @foreach($slides as $i => $slide)
        <div class="slide {{ $i===0?'active':'' }}" id="slide{{ $i }}">
            <img src="{{ asset($slide['img']) }}" alt="{{ $slide['title'] }}" loading="{{ $i===0?'eager':'lazy' }}">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1>{{ $slide['title'] }}</h1>
                <p>{{ $slide['desc'] }}</p>
                <div class="slide-buttons">
                    <a href="{{ route('villages.index') }}" class="btn btn-red btn-lg">Explore Villages</a>
                    <a href="{{ route('packages.index') }}" class="btn btn-outline btn-lg">View Packages</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button class="slider-prev" onclick="changeSlide(-1)"><i class="bi bi-chevron-left"></i></button>
    <button class="slider-next" onclick="changeSlide(1)"><i class="bi bi-chevron-right"></i></button>
    <div class="slider-dots">
        @foreach($slides as $i => $slide)
        <span class="dot {{ $i===0?'active':'' }}" onclick="goSlide({{ $i }})"></span>
        @endforeach
    </div>
</section>

{{-- EXPLORE VILLAGES --}}
@if($villages->count())
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Explore Village</span>
            <h2 class="section-title">Discover Authentic Bali Villages</h2>
            <p class="section-subtitle">Each village has its own unique culture, traditions, and stories waiting to be discovered</p>
        </div>
        <div class="village-grid">
            @foreach($villages->take(8) as $village)
            <a href="{{ route('villages.show', $village->slug) }}" class="village-card">
                <img src="{{ $village->default_img ? asset('storage/'.$village->default_img) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600' }}" alt="{{ $village->village_name }}" loading="lazy">
                <div class="village-overlay"></div>
                <div class="village-info">
                    <h3>{{ $village->village_name }}</h3>
                    <p>{{ strip_tags($village->description ?? '') }}</p>
                    <span class="btn btn-sm">Explore Now</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- OUR SERVICES --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Services</span>
            <h2 class="section-title">What We Offer</h2>
            <p class="section-subtitle">Comprehensive tourism solutions for authentic village experiences</p>
        </div>
        <div class="service-grid">
            <div class="service-card" onclick="window.location='{{ route('services') }}'">
                <div class="service-icon"><img src="{{ asset('assets/customer/img/etc/perencanaan.svg') }}" alt="Planning"></div>
                <h4>Tourism Planning, Strategy & Revitalization</h4>
            </div>
            <div class="service-card" onclick="window.location='{{ route('services') }}'">
                <div class="service-icon"><img src="{{ asset('assets/customer/img/etc/sdm.svg') }}" alt="HR"></div>
                <h4>Human Resources Development</h4>
            </div>
            <div class="service-card" onclick="window.location='{{ route('services') }}'">
                <div class="service-icon"><img src="{{ asset('assets/customer/img/etc/branding.svg') }}" alt="Branding"></div>
                <h4>Destination Branding & Digital Marketing</h4>
            </div>
            <div class="service-card" onclick="window.location='{{ route('services') }}'">
                <div class="service-icon"><img src="{{ asset('assets/customer/img/etc/insight.svg') }}" alt="Insight"></div>
                <h4>Consumer Trend & Tourism Insight</h4>
            </div>
        </div>
        <div style="text-align:center;margin-top:30px">
            <a href="{{ route('services') }}" class="btn btn-outline-dark">View All Services</a>
        </div>
    </div>
</section>

{{-- EVENTS --}}
@if($events->count())
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Upcoming</span>
            <h2 class="section-title">Cultural Events & Festivals</h2>
            <p class="section-subtitle">Immerse yourself in Bali's vibrant culture through traditional ceremonies and festivals</p>
        </div>
        <div class="card-grid">
            @foreach($events->take(6) as $event)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $event->default_img ? asset('storage/'.$event->default_img) : 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=600' }}" class="card-img" alt="{{ $event->name }}" loading="lazy">
                    <span class="card-badge red">{{ $event->category->name ?? 'Event' }}</span>
                </div>
                <div class="card-body">
                    <div class="card-cat">{{ $event->is_free ? 'FREE' : 'Paid' }}</div>
                    <h3 class="card-title"><a href="{{ route('events.show', $event->slug) }}">{{ $event->name }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-calendar3"></i> {{ $event->date_event->format('d M Y') }}</span>
                        <span><i class="bi bi-geo-alt"></i> {{ $event->location }}</span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-price">@if($event->is_free) Free @else Rp {{ number_format($event->price,0,',','.') }} @endif</div>
                    <a href="{{ route('events.show', $event->slug) }}" class="btn btn-outline-dark btn-sm">Details</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- HOMESTAYS --}}
@if($homestays->count())
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Stay</span>
            <h2 class="section-title">Traditional Homestays</h2>
            <p class="section-subtitle">Live like a local in authentic Balinese homestays with warm family hospitality</p>
        </div>
        <div class="card-grid">
            @foreach($homestays->take(6) as $hs)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $hs->default_img ? asset('storage/'.$hs->default_img) : 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=600' }}" class="card-img" alt="{{ $hs->name }}" loading="lazy">
                    <span class="card-badge navy">Rp {{ number_format($hs->price_per_night,0,',','.') }}/night</span>
                </div>
                <div class="card-body">
                    <div class="card-cat">{{ $hs->category->name ?? 'Homestay' }}</div>
                    <h3 class="card-title"><a href="{{ route('homestays.show', $hs->slug) }}">{{ $hs->name }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-people"></i> Up to {{ $hs->max_guests }} guests</span>
                        @if($hs->is_breakfast)<span><i class="bi bi-cup-hot"></i> Breakfast</span>@endif
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-price">Rp {{ number_format($hs->price_per_night,0,',','.') }} <small>/night</small></div>
                    <a href="{{ route('homestays.show', $hs->slug) }}" class="btn btn-outline-dark btn-sm">Details</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- BLOG / NEWS --}}
@if($posts->count())
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <span class="section-label">News Blogs</span>
            <h2 class="section-title">Latest Stories & Updates</h2>
            <p class="section-subtitle">Insights, travel tips, and stories from Bali's most beautiful villages</p>
        </div>
        <div class="card-grid" style="grid-template-columns:repeat(auto-fill,minmax(380px,1fr))">
            @foreach($posts->take(4) as $post)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $post->featured_image ? asset('storage/'.$post->featured_image) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600' }}" class="card-img" alt="{{ $post->title }}" loading="lazy">
                </div>
                <div class="card-body">
                    <div class="card-meta">
                        <span><i class="bi bi-person"></i> {{ $post->author->name ?? 'GODEVI' }}</span>
                        <span><i class="bi bi-clock"></i> {{ $post->published_at?->format('d M Y') }}</span>
                        <span><i class="bi bi-eye"></i> {{ $post->views }} views</span>
                    </div>
                    <h3 class="card-title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                    <p style="color:var(--gray);font-size:.88rem;line-height:1.7">{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 150) }}</p>
                </div>
                <div class="card-footer">
                    <span style="font-size:.82rem;color:var(--gray)">{{ $post->category->name ?? 'Blog' }}</span>
                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-dark btn-sm">Read More</a>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:30px">
            <a href="{{ route('blog.index') }}" class="btn btn-outline-dark">View All Posts</a>
        </div>
    </div>
</section>
@endif

{{-- TESTIMONIALS --}}
@if($reviews->count())
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Testimonials</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Real feedback from travelers who experienced authentic Bali with GODEVI</p>
        </div>
        <div class="testimonial-grid">
            @foreach($reviews->take(6) as $review)
            <div class="testimonial-card">
                <p class="testimonial-text">"{{ $review->comment }}"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">{{ strtoupper(substr($review->user->name ?? 'G', 0, 1)) }}</div>
                    <div>
                        <div class="testimonial-name">{{ $review->user->name ?? 'Guest' }}</div>
                        <div class="stars">
                            @for($i=1;$i<=5;$i++)<i class="bi bi-star{{ $i<=$review->rating?'-fill':'' }}"></i>@endfor
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="section">
    <div class="container">
        <div class="cta">
            <h2>Ready to Experience Real Bali?</h2>
            <p>Start planning your authentic village journey today. Discover hidden gems, meet locals, and create unforgettable memories.</p>
            <a href="{{ route('packages.index') }}" class="btn btn-lg">Start Exploring <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

@endsection
