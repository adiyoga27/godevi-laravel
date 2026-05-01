@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Stay</span>
            <h2 class="section-title">Authentic Homestays</h2>
            <p class="section-subtitle">Live with local families and experience authentic Balinese daily life</p>
        </div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;justify-content:center">
            <input type="text" id="search" placeholder="Search homestays..." class="form-input" style="max-width:280px" value="{{ request('search') }}">
            <select id="category" class="form-input" style="max-width:200px">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ request('category')==$cat->slug?'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button onclick="filterHomestays()" class="btn btn-red btn-sm"><i class="bi bi-funnel"></i> Filter</button>
        </div>

        <div class="card-grid">
            @forelse($homestays as $hs)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $hs->default_img ? asset('storage/'.$hs->default_img) : asset('assets/customer/img/placeholder.jpg') }}" class="card-img" alt="{{ $hs->name }}" loading="lazy">
                    <span class="card-badge navy">Rp {{ number_format($hs->price_per_night,0,',','.') }}/night</span>
                </div>
                <div class="card-body">
                    <div class="card-cat">{{ $hs->category->name ?? 'Homestay' }}</div>
                    <h3 class="card-title"><a href="{{ route('homestays.show',$hs->slug) }}">{{ $hs->name }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-people"></i> Up to {{ $hs->max_guests }} guests</span>
                        @if($hs->is_breakfast)
                        <span><i class="bi bi-cup-hot"></i> Breakfast</span>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-price">Rp {{ number_format($hs->price_per_night,0,',','.') }} <small>/night</small></div>
                    <a href="{{ route('homestays.show',$hs->slug) }}" class="btn btn-outline-dark btn-sm">Details <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            @empty
            <div style="text-align:center;grid-column:1/-1;padding:60px 0">
                <i class="bi bi-house-x" style="font-size:3rem;color:var(--gray)"></i>
                <p style="color:var(--gray);margin-top:12px">No homestays found matching your criteria.</p>
            </div>
            @endforelse
        </div>

        <div style="margin-top:40px">{{ $homestays->links() }}</div>
    </div>
</section>
<script>
function filterHomestays(){let p=new URLSearchParams();let s=document.getElementById('search').value;let c=document.getElementById('category').value;if(s)p.set('search',s);if(c)p.set('category',c);window.location='{{ route("homestays.index") }}?'+p.toString();}
</script>
@endsection
