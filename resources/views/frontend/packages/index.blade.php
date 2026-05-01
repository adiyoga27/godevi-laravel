@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Tours</span>
            <h2 class="section-title">Tour Packages</h2>
            <p class="section-subtitle">Curated experiences that take you deep into Bali's village life and culture</p>
        </div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;justify-content:center">
            <input type="text" id="search" placeholder="Search packages..." class="form-input" style="max-width:280px" value="{{ request('search') }}">
            <select id="category" class="form-input" style="max-width:200px">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ request('category')==$cat->slug?'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select id="sort" class="form-input" style="max-width:200px">
                <option value="newest" {{ request('sort','newest')=='newest'?'selected':'' }}>Newest</option>
                <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Price: High to Low</option>
            </select>
            <button onclick="filterPackages()" class="btn btn-red btn-sm"><i class="bi bi-funnel"></i> Filter</button>
        </div>

        <div class="card-grid">
            @forelse($packages as $pkg)
            <div class="card">
                <div class="card-img-wrap">
                    <img src="{{ $pkg->default_img ? asset('storage/'.$pkg->default_img) : asset('assets/customer/img/placeholder.jpg') }}" class="card-img" alt="{{ $pkg->name }}" loading="lazy">
                    <span class="card-badge red">{{ $pkg->duration ?? 'Full Day' }}</span>
                </div>
                <div class="card-body">
                    <div class="card-cat">{{ $pkg->category->name ?? 'Package' }}</div>
                    <h3 class="card-title"><a href="{{ route('packages.show',$pkg->slug) }}">{{ $pkg->name }}</a></h3>
                    <div class="card-meta">
                        <span><i class="bi bi-people"></i> Min {{ $pkg->min_persons }} pax</span>
                        @if($pkg->max_persons)
                        <span><i class="bi bi-person-plus"></i> Max {{ $pkg->max_persons }} pax</span>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-price">Rp {{ number_format($pkg->price,0,',','.') }} <small>/person</small></div>
                    <a href="{{ route('packages.show',$pkg->slug) }}" class="btn btn-red btn-sm">Book Now <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            @empty
            <div style="text-align:center;grid-column:1/-1;padding:60px 0">
                <i class="bi bi-backpack2" style="font-size:3rem;color:var(--gray)"></i>
                <p style="color:var(--gray);margin-top:12px">No packages available matching your criteria.</p>
            </div>
            @endforelse
        </div>

        <div style="margin-top:40px">{{ $packages->links() }}</div>
    </div>
</section>
<script>
function filterPackages(){let p=new URLSearchParams();let s=document.getElementById('search').value;let c=document.getElementById('category').value;let so=document.getElementById('sort').value;if(s)p.set('search',s);if(c)p.set('category',c);if(so)p.set('sort',so);window.location='{{ route("packages.index") }}?'+p.toString();}
</script>
@endsection
