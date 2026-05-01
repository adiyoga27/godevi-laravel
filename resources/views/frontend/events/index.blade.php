@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Discover</span>
            <h2 class="section-title">Cultural Events & Festivals</h2>
            <p class="section-subtitle">Experience authentic Balinese ceremonies, performances, and celebrations</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:40px;justify-content:center">
            <input type="text" id="search" placeholder="Search events..." class="form-input" style="max-width:260px" value="{{ request('search') }}">
            <select id="category" class="form-input" style="max-width:200px"><option value="">All Categories</option>@foreach($categories as $c)<option value="{{ $c->slug }}" {{ request('category')==$c->slug?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>
            <button onclick="filter()" class="btn btn-red btn-sm">Filter</button>
        </div>
        <div class="card-grid">
            @forelse($events as $event)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $event->default_img ? asset('storage/'.$event->default_img) : 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=600' }}" class="card-img" alt="{{ $event->name }}" loading="lazy">
                    <span class="card-badge {{ $event->is_free?'navy':'red' }}">{{ $event->is_free?'FREE':'Rp '.number_format($event->price,0,',','.') }}</span>
                </div>
                <div class="card-body">
                    <div class="card-cat">{{ $event->category->name ?? 'Event' }}</div>
                    <h3 class="card-title"><a href="{{ route('events.show',$event->slug) }}">{{ $event->name }}</a></h3>
                    <div class="card-meta"><span><i class="bi bi-calendar3"></i> {{ $event->date_event->format('d M Y') }}</span><span><i class="bi bi-geo-alt"></i> {{ $event->location }}</span></div>
                </div>
                <div class="card-footer">
                    <div class="card-price">@if($event->is_free) Free @else Rp {{ number_format($event->price,0,',','.') }} @endif</div>
                    <a href="{{ route('events.show',$event->slug) }}" class="btn btn-outline-dark btn-sm">Details</a>
                </div>
            </div>
            @empty
            <div style="text-align:center;grid-column:1/-1;padding:60px 0"><i class="bi bi-calendar-x" style="font-size:3rem;color:#ccc"></i><p style="color:var(--gray);margin-top:10px">No events found</p></div>
            @endforelse
        </div>
        <div style="margin-top:40px">{{ $events->links() }}</div>
    </div>
</section>
<script>function filter(){let p=new URLSearchParams();let s=document.getElementById('search').value;let c=document.getElementById('category').value;if(s)p.set('search',s);if(c)p.set('category',c);window.location='{{ route("events.index") }}?'+p.toString()}</script>
@endsection
