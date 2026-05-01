@extends('layouts.app')
@section('content')

@php
    $localeId = App::getLocale() == 'id' && $package->translations->isNotEmpty() && $package->translations->isNotEmpty();
    $desc = $localeId ? ($package->translations->first()->description ?? $package->description ?? '') : ($package->description ?? $package->description ?? '');
    $itineraries = $localeId ? ($package->translations->first()->itineraries ?? $package->itineraries ?? '') : ($package->itineraries ?? '');
    $inclusion = $localeId ? ($package->translations->first()->inclusion ?? $package->inclusion ?? '') : ($package->inclusion ?? '');
    $terms = $localeId ? ($package->translations->first()->terms ?? $package->terms ?? '') : ($package->terms ?? '');
    $duration = $localeId ? ($package->translations->first()->duration ?? $package->duration ?? '') : ($package->duration ?? '');
@endphp

<section style="position:relative; min-height:500px; display:flex; align-items:flex-end; background:url('{{ asset('storage/packages/' . $package->default_img) }}') center/cover; padding:140px 0 60px;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(0,0,0,.15) 0%, rgba(0,0,0,.75) 100%);"></div>
    <div class="container" style="position:relative; z-index:1;">
        <span class="section-label" style="background:rgba(255,255,255,.15); color:#fff; backdrop-filter:blur(8px);">Tour Package</span>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem); font-weight:800; color:#fff; margin-top:12px; letter-spacing:-.01em;">{{ $package->name }}</h1>
        <div style="display:flex; gap:20px; margin-top:16px; flex-wrap:wrap;">
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-tag"></i> {{ $package->category->name ?? 'Package' }}</span>
            @if($duration)
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-clock"></i> {{ strip_tags($duration) }}</span>
            @endif
            <span style="color:rgba(255,255,255,.85); font-size:.9rem;"><i class="bi bi-geo-alt"></i> {{ $package->village->village_address ?? 'Bali, Indonesia' }}</span>
        </div>
    </div>
</section>

<section class="section" style="padding-top:60px;">
    <div class="container">
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:32px; align-items:start;">

            <div>
                @if(isset($package->category_id) && $package->category_id != 5)
                <div class="card" style="margin-bottom:24px;">
                    <div class="card-body" style="padding:24px;">
                        <div style="display:flex; gap:16px; flex-wrap:wrap; justify-content:space-between; align-items:center;">
                            <div>
                                <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Price per Person</div>
                                <div style="font-size:1.5rem; font-weight:700;">
                                    @if($package->discount > 0)
                                        <span style="text-decoration:line-through; color:var(--gray); font-size:.85rem; font-weight:400;">Rp {{ number_format($package->price,0,',','.') }}</span><br>
                                        <span style="color:#dc2626;">Rp {{ number_format($package->discount,0,',','.') }}</span>
                                    @elseif($package->is_free ?? false)
                                        Free
                                    @else
                                        Rp {{ number_format($package->price,0,',','.') }}
                                    @endif
                                </div>
                            </div>
                            @if($duration)
                            <div style="text-align:center;">
                                <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Duration</div>
                                <div style="font-size:1.1rem; font-weight:600;"><i class="bi bi-clock" style="color:var(--red);"></i> {{ strip_tags($duration) }}</div>
                            </div>
                            @endif
                            <div style="text-align:center;">
                                <div style="font-size:.82rem; color:var(--gray); text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px;">Category</div>
                                <div style="font-size:1.1rem; font-weight:600;"><i class="bi bi-bookmark" style="color:var(--red);"></i> {{ $package->category->name ?? 'Tour' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($desc)
                <div >
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;">About This Package</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem;">
                        {!! $desc !!}
                    </div>
                </div>
                @endif

                @if($itineraries)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-map" style="color:var(--red);"></i> Itinerary</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $itineraries !!}
                    </div>
                </div>
                @endif

                @if($inclusion)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-check-circle" style="color:var(--red);"></i> What's Included</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $inclusion !!}
                    </div>
                </div>
                @endif

                @if($terms)
                <div  style="margin-top:40px;">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-journal-text" style="color:var(--red);"></i> Terms & Conditions</h3>
                    <div style="color:var(--gray); line-height:1.8; font-size:.95rem; padding-left:20px; border-left:3px solid var(--red);">
                        {!! $terms !!}
                    </div>
                </div>
                @endif
            </div>

            <div style="position:sticky; top:100px;">
                <div class="card">
                    <div class="card-body" style="padding:28px;">
                        <h3 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Book This Package</h3>
                        <div style="margin-bottom:20px;">
                            @if($package->discount > 0)
                                <span style="text-decoration:line-through; color:var(--gray); font-size:.85rem;">Rp {{ number_format($package->price,0,',','.') }}</span>
                                <div class="card-price" style="color:#dc2626;">Rp {{ number_format($package->discount,0,',','.') }} <small>/ Person</small></div>
                            @elseif($package->is_free ?? false)
                                <div class="card-price">Free</div>
                            @else
                                <div class="card-price">Rp {{ number_format($package->price,0,',','.') }} <small>/ Person</small></div>
                            @endif
                        </div>
                        <form action="{{ route('bookings.store.package', $package->id) }}" method="POST">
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
                                <label class="form-label" for="pax">Number of Persons</label>
                                <input type="number" name="pax" id="pax" class="form-input" min="1" value="1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="date">Preferred Date</label>
                                <input type="date" name="date" id="date" class="form-input" required>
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
                        <h4 style="font-weight:700; margin-bottom:16px;">Related Packages</h4>
                        @foreach($related->take(4) as $rec)
                        <a href="{{ route('packages.show', $rec->slug) }}" style="display:flex; gap:12px; padding:12px 0; border-bottom:1px solid var(--border); text-decoration:none; color:inherit; transition:var(--transition);">
                            <img src="{{ asset('storage/packages/' . $rec->default_img) }}" alt="{{ $rec->name }}" style="width:65px; height:65px; border-radius:10px; object-fit:cover; flex-shrink:0;">
                            <div>
                                <div style="font-weight:600; font-size:.88rem; line-height:1.35; margin-bottom:4px;">{{ $rec->name }}</div>
                                <div style="font-size:.78rem; color:var(--gray);">
                                    {{ $rec->cat_name ?? $rec->category->name ?? '' }}
                                    @if($rec->is_free ?? false) &middot; Free @else &middot; Rp {{ number_format($rec->discount ?: $rec->price,0,',','.') }} @endif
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
            <h2 class="section-title">Related Tour Packages</h2>
            <p class="section-subtitle">Explore other authentic village experiences</p>
        </div>
        <div class="card-grid">
            @foreach($related->take(3) as $rec)
            <div class="card">
                <div class="card-img-wrap">
                    <img class="card-img" src="{{ asset('storage/packages/' . $rec->default_img) }}" alt="{{ $rec->name }}">
                    <div class="card-img-overlay"></div>
                    <span class="card-badge accent">{{ $rec->cat_name ?? $rec->category->name ?? 'Tour' }}</span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><a href="{{ route('packages.show', $rec->slug) }}">{{ $rec->name }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-clock"></i> {{ $rec->cat_name ?? $rec->category->name ?? '' }}</span>
                    </div>
                    <div class="card-price">
                        @if($rec->is_free ?? false) Free @else Rp {{ number_format($rec->discount ?: $rec->price,0,',','.') }} @endif <small>/ Person</small>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('packages.show', $rec->slug) }}" class="btn btn-outline btn-sm">View Details</a>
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
