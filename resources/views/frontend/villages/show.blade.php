@extends('layouts.app')
@section('content')

@php
    $villageName = $village->village_detail->village_name ?? $village->village_name ?? '';
    $villageAddress = $village->village_detail->village_address ?? $village->village_address ?? '';
    $villageDesc = $village->description ?? $village->description ?? '';
    $villageImg = $village->avatar ? asset('storage/users/' . $village->avatar) : asset('storage/villages/' . ($village->default_img ?? 'default.jpg'));
    $eventsCount = $village->events ? $village->events->count() : 0;
    $homestaysCount = $village->homestays ? $village->homestays->count() : 0;
    $packagesCount = isset($packages) ? $packages->count() : 0;
@endphp

<section style="position:relative; min-height:500px; display:flex; align-items:flex-end; background:url('{{ $villageImg }}') center/cover; padding:140px 0 60px;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(0,0,0,.15) 0%, rgba(0,0,0,.75) 100%);"></div>
    <div class="container" style="position:relative; z-index:1;">
        <span class="section-label" style="background:rgba(255,255,255,.15); color:#fff; backdrop-filter:blur(8px);">Village</span>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem); font-weight:800; color:#fff; margin-top:12px; letter-spacing:-.01em;">{{ $villageName }}</h1>
        @if($villageAddress)
        <p style="color:rgba(255,255,255,.8); font-size:1rem; margin-top:10px; max-width:600px;"><i class="bi bi-geo-alt"></i> {{ $villageAddress }}</p>
        @endif
    </div>
</section>

<section class="section" style="padding-top:60px;">
    <div class="container">

        <div class="reveal stats-grid" style="margin-bottom:60px;">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-calendar-event"></i></div>
                <div class="stat-number">{{ $eventsCount }}</div>
                <div class="stat-label">Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-house-heart"></i></div>
                <div class="stat-number">{{ $homestaysCount }}</div>
                <div class="stat-label">Homestays</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-backpack"></i></div>
                <div class="stat-number">{{ $packagesCount }}</div>
                <div class="stat-label">Tour Packages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div class="stat-number">{{ $village->village_detail->population ?? '--' }}</div>
                <div class="stat-label">Population</div>
            </div>
        </div>

        @if($villageDesc)
        <div  style="margin-bottom:60px;">
            <h2 style="font-size:1.6rem; font-weight:700; margin-bottom:20px;">About {{ $villageName }}</h2>
            <div style="color:var(--gray); line-height:1.9; font-size:1rem; max-width:800px;">
                {!! $villageDesc !!}
            </div>
        </div>
        @endif

        <div  style="margin-bottom:60px;">
            <h2 style="font-size:1.6rem; font-weight:700; margin-bottom:20px;">Location</h2>
            <div id="map" style="width:100%; height:400px; border-radius:var(--radius); overflow:hidden; border:1px solid var(--border);"></div>
        </div>

        @if(isset($packages) && $packages->count())
        <div >
            <div class="section-header">
                <span class="section-label">Tour Packages</span>
                <h2 class="section-title">Experiences in {{ $villageName }}</h2>
                <p class="section-subtitle">Discover authentic activities and tours in this village</p>
            </div>
            <div class="card-grid">
                @foreach($packages as $pack)
                <div class="card">
                    <div class="card-img-wrap">
                        <img class="card-img" src="{{ asset('storage/packages/' . $pack->default_img) }}" alt="{{ $pack->name }}">
                        <div class="card-img-overlay"></div>
                        <span class="card-badge accent">{{ $pack->cat_name ?? $pack->category->name ?? 'Tour' }}</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><a href="{{ route('packages.show', $pack->slug) }}">{{ $pack->name }}</a></h3>
                        <div class="card-meta">
                            <span><i class="bi bi-clock"></i> {{ $pack->cat_name ?? $pack->category->name ?? '' }}</span>
                            <span><i class="bi bi-people"></i> Per Person</span>
                        </div>
                        <p style="font-size:.88rem; color:var(--gray); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                            {{ strip_tags(substr($pack->description ?? $pack->description ?? '', 0, 120)) }}.
                        </p>
                        <div class="card-price" style="margin-top:8px;">
                            @if($pack->discount > 0)
                                <span style="text-decoration:line-through; color:var(--gray); font-size:.8rem; font-weight:400;">Rp {{ number_format($pack->price,0,',','.') }}</span>
                                <span style="color:#dc2626;">Rp {{ number_format($pack->discount,0,',','.') }}</span>
                            @elseif($pack->is_free ?? false)
                                Free
                            @else
                                Rp {{ number_format($pack->price,0,',','.') }}
                            @endif
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('packages.show', $pack->slug) }}" class="btn btn-outline btn-sm">View Details</a>
                        <a href="{{ route('bookings.store.package', $pack->id) }}" class="btn btn-red btn-sm">Book Now</a>
                    </div>
                </div>
                @endforeach
            </div>
            @if(method_exists($packages, 'lastPage') && $packages->lastPage() > 1)
            <div style="text-align:center; margin-top:40px;">
                @for ($i = 1; $i <= $packages->lastPage(); $i++)
                    <a href="{{ $packages->url($i) }}" class="btn btn-sm {{ $packages->currentPage() == $i ? 'btn-red' : 'btn-outline' }}" style="margin:0 4px;">{{ $i }}</a>
                @endfor
                @if($packages->hasMorePages())
                    <a href="{{ $packages->nextPageUrl() }}" class="btn btn-outline btn-sm" style="margin:0 4px;">Next <i class="bi bi-chevron-right"></i></a>
                @endif
            </div>
            @endif
        </div>
        @endif

        <div class="cta" style="margin-top:60px;">
            <div class="cta-content">
                <h2>Want to Visit {{ $villageName }}?</h2>
                <p>Contact us to plan your authentic village experience in Bali.</p>
                <a href="{{ route('contact') }}" class="btn">Contact Us</a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script type="text/javascript">
    function initMap() {
        var latStr = "{{ $village->village_detail->lat ?? $village->lat ?? '-8.409518' }}";
        var lngStr = "{{ $village->village_detail->lng ?? $village->lng ?? '115.188916' }}";
        var latCoor = parseFloat(latStr.replace(',', '.'));
        var lngCoor = parseFloat(lngStr.replace(',', '.'));
        var myLatLng = { lat: latCoor, lng: lngCoor };
        var map = new google.maps.Map(document.getElementById('map'), {
            center: myLatLng,
            zoom: 10
        });
        new google.maps.Marker({
            map: map,
            title: '{{ addslashes($villageName) }}',
            position: new google.maps.LatLng(latCoor, lngCoor)
        });
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAgAQOKoaiYIXHi0UxM76u3B50dVJLBZKk&callback=initMap" async defer></script>
@endpush
