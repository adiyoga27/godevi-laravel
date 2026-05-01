@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Explore Village</span>
            <h2 class="section-title">Discover Authentic Villages</h2>
            <p class="section-subtitle">Each village tells a unique story of Bali's rich cultural heritage and warm community spirit</p>
        </div>

        <div class="village-grid">
            @forelse($villages as $village)
            <a href="{{ route('villages.show',$village->slug) }}" class="village-card">
                <img src="{{ $village->default_img ? asset('storage/'.$village->default_img) : asset('assets/customer/img/placeholder.jpg') }}" alt="{{ $village->village_name }}" loading="lazy">
                <div class="village-overlay"></div>
                <div class="village-info">
                    <h3>{{ $village->village_name }}</h3>
                    <p>{{ Str::limit(strip_tags($village->description ?? ''), 80) }}</p>
                    <span class="btn btn-sm">Explore Now <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            @empty
            <div style="text-align:center;grid-column:1/-1;padding:60px 0">
                <i class="bi bi-geo-alt" style="font-size:3rem;color:var(--gray)"></i>
                <p style="color:var(--gray);margin-top:12px">No villages available to explore yet.</p>
            </div>
            @endforelse
        </div>

        <div style="margin-top:40px">{{ $villages->links() }}</div>
    </div>
</section>
@endsection
