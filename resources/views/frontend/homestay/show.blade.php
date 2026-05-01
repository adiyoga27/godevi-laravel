@extends('layouts.app')
@section('content')

@php
    $desc = ($homestay->translations->isNotEmpty() && $homestay->translations->isNotEmpty() && App::getLocale() == 'id') ? $homestay->translations->first()->description : ($homestay->description ?? '');
    $loc = ($homestay->translations->isNotEmpty() && $homestay->translations->isNotEmpty() && App::getLocale() == 'id') ? ($homestay->translations->first()->location ?? null) : $homestay->location;
    $facilities = ($homestay->translations->isNotEmpty() && $homestay->translations->isNotEmpty() && App::getLocale() == 'id') ? ($homestay->translations->first()->facilities ?? null) : $homestay->facilities;
    $activities = ($homestay->translations->isNotEmpty() && $homestay->translations->isNotEmpty() && App::getLocale() == 'id') ? ($homestay->translations->first()->additional_activities ?? null) : $homestay->additional_activities;
    $notes = ($homestay->translations->isNotEmpty() && $homestay->translations->isNotEmpty() && App::getLocale() == 'id') ? ($homestay->translations->first()->additional_notes ?? null) : $homestay->additional_notes;
@endphp

<section style="position:relative; min-height:500px; display:flex; align-items:flex-end; background:url('{{ asset('storage/homestays/' . $homestay->default_img) }}') center/cover; padding:140px 0 60px;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(0,0,0,.15) 0%, rgba(0,0,0,.75) 100%);"></div>
    <div class="container" style="position:relative; z-index:1;">
        <span class="section-label" style="background:rgba(255,255,255,.15); color:#fff; backdrop-filter:blur(8px);">Homestay</span>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem); font-weight:800; color:#fff; margin-top:12px; letter-spacing:-.01em;">{{ $homestay->name }}</h1>
        <div style="display:flex; gap:20px; margin-top:16px; flex-wrap:wrap;">
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-geo-alt"></i> {{ $homestay->location ?? 'Bali, Indonesia' }}</span>
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-people"></i> Max Guests: {{ $homestay->max_guest ?? 'N/A' }}</span>
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-person"></i> {{ $homestay->owner_name ?? 'Local Host' }}</span>
            @if($homestay->is_breakfast)
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-cup-hot"></i> Breakfast Included</span>
            @endif
        </div>
    </div>
</section>

<section class="section" style="padding-top:60px;">
    <div class="container">
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:32px; align-items:start;">

            <div>
                <div class="card" style="margin-bottom:24px;">
                    <div class="card-body" style="padding:24px;">
                        <div style="display:flex; gap:16px; flex-wrap:wrap; justify-content:space-between; align-items:center;">
                            <div>
                                <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Price per Night</div>
                                <div style="font-size:1.5rem; font-weight:700;">
                                    @if($homestay->discount)
                                        <span style="text-decoration:line-through; color:var(--gray); font-size:.85rem; font-weight:400;">Rp {{ number_format($homestay->price,0,',','.') }}</span><br>
                                        <span style="color:#dc2626;">Rp {{ number_format($homestay->discount,0,',','.') }}</span>
                                    @elseif($homestay->is_free ?? false)
                                        Free
                                    @else
                                        Rp {{ number_format($homestay->price,0,',','.') }}
                                    @endif
                                </div>
                            </div>
                            <div style="text-align:center;">
                                <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Check-in</div>
                                <div style="font-size:1.1rem; font-weight:600;"><i class="bi bi-box-arrow-in-right" style="color:var(--red);"></i> {{ $homestay->check_in_time ?? '14:00' }}</div>
                            </div>
                            <div style="text-align:center;">
                                <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Check-out</div>
                                <div style="font-size:1.1rem; font-weight:600;"><i class="bi bi-box-arrow-right" style="color:var(--red);"></i> {{ $homestay->check_out_time ?? '12:00' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($desc)
                <div >
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;">About This Homestay</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem;">
                        {!! $desc !!}
                    </div>
                </div>
                @endif

                @if($loc)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-geo-alt" style="color:var(--red);"></i> Location</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $loc !!}
                    </div>
                </div>
                @endif

                @if($facilities)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-check-circle" style="color:var(--red);"></i> Facilities</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $facilities !!}
                    </div>
                </div>
                @endif

                @if($activities)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-activity" style="color:var(--red);"></i> Additional Activities</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $activities !!}
                    </div>
                </div>
                @endif

                @if($notes)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-journal-text" style="color:var(--red);"></i> Additional Notes</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $notes !!}
                    </div>
                </div>
                @endif
            </div>

            <div style="position:sticky; top:100px;">
                <div class="card">
                    <div class="card-body" style="padding:28px;">
                        <h3 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Book This Homestay</h3>
                        <div style="margin-bottom:20px;">
                            @if($homestay->discount)
                                <span style="text-decoration:line-through; color:var(--gray); font-size:.85rem;">Rp {{ number_format($homestay->price,0,',','.') }}</span>
                                <div class="card-price" style="color:#dc2626;">Rp {{ number_format($homestay->discount,0,',','.') }} <small>/ Night</small></div>
                            @elseif($homestay->is_free ?? false)
                                <div class="card-price">Free</div>
                            @else
                                <div class="card-price">Rp {{ number_format($homestay->price,0,',','.') }} <small>/ Night</small></div>
                            @endif
                        </div>
                        <form action="{{ route('bookings.store.homestay', $homestay->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="customer_name">Full Name</label>
                                <input type="text" name="customer_name" id="customer_name" class="form-input" placeholder="Your name" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="customer_email">Email</label>
                                <input type="email" name="customer_email" id="customer_email" class="form-input" placeholder="your@email.com" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="customer_phone">Phone</label>
                                <input type="tel" name="customer_phone" id="customer_phone" class="form-input" placeholder="+62..." required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="check_in">Check-in Date</label>
                                <input type="date" name="check_in" id="check_in" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="check_out">Check-out Date</label>
                                <input type="date" name="check_out" id="check_out" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="pax">Number of Guests</label>
                                <input type="number" name="pax" id="pax" class="form-input" min="1" value="1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="notes">Special Requests (optional)</label>
                                <textarea name="notes" id="notes" class="form-input" rows="2" placeholder="Any special requests..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-accent btn-lg" style="width:100%; justify-content:center;">
                                <i class="bi bi-cart"></i> Book Now
                            </button>
                        </form>
                    </div>
                </div>

                @if(isset($related) && $related->count())
                <div class="card" style="margin-top:24px;">
                    <div class="card-body">
                        <h4 style="font-weight:700; margin-bottom:16px;">Related Homestays</h4>
                        @foreach($related->take(4) as $rec)
                        <a href="{{ route('homestays.show', $rec->slug) }}" style="display:flex; gap:12px; padding:12px 0; border-bottom:1px solid var(--border); text-decoration:none; color:inherit; transition:var(--transition);">
                            <img src="{{ asset('storage/homestays/' . $rec->default_img) }}" alt="{{ $rec->name }}" style="width:65px; height:65px; border-radius:10px; object-fit:cover; flex-shrink:0;">
                            <div>
                                <div style="font-weight:600; font-size:.88rem; line-height:1.35; margin-bottom:4px;">{{ $rec->name }}</div>
                                <div style="font-size:.78rem; color:var(--gray);">
                                    @if($rec->is_free ?? false) Free @else Rp {{ number_format($rec->discount ?: $rec->price,0,',','.') }} @endif / Night
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>
</section>

@if(isset($related) && $related->count())
<section class="section" style="background:var(--bg);">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Discover More</span>
            <h2 class="section-title">Similar Homestays</h2>
            <p class="section-subtitle">Find your perfect stay in our villages</p>
        </div>
        <div class="card-grid">
            @foreach($related->take(3) as $rec)
            <div class="card">
                <div class="card-img-wrap">
                    <img class="card-img" src="{{ asset('storage/homestays/' . $rec->default_img) }}" alt="{{ $rec->name }}">
                    <div class="card-img-overlay"></div>
                    <span class="card-badge primary">Homestay</span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><a href="{{ route('homestays.show', $rec->slug) }}">{{ $rec->name }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-geo-alt"></i> {{ $rec->location }}</span>
                    </div>
                    <div class="card-price">
                        @if($rec->is_free ?? false) Free @else Rp {{ number_format($rec->discount ?: $rec->price,0,',','.') }} @endif <small>/ Night</small>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('homestays.show', $rec->slug) }}" class="btn btn-outline btn-sm">View Details</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
    @media (max-width:768px) {
        div[style*="grid-template-columns:2fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
