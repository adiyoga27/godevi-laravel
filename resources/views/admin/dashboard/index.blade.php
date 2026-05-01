@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $todayBookings }}</h3><p>Today Bookings</p></div>
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>Rp {{ number_format($monthRevenue, 0, ',', '.') }}</h3><p>Revenue This Month</p></div>
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            <a href="{{ route('admin.reports') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $pendingPayments }}</h3><p>Pending Payments</p></div>
            <div class="icon"><i class="fas fa-clock"></i></div>
            <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $totalActive }}</h3><p>Active Listings</p></div>
            <div class="icon"><i class="fas fa-list"></i></div>
            <a href="#" class="small-box-footer">&nbsp;</a>
        </div>
    </div>
</div>

@role('admin')
<div class="row">
    <div class="col-lg-4 col-6">
        <div class="small-box bg-gradient-danger">
            <div class="inner"><h3>{{ $bookingBreakdown['Packages'] ?? 0 }}</h3><p>Packages</p></div>
            <div class="icon"><i class="fas fa-suitcase"></i></div>
            <a href="{{ route('admin.packages.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-gradient-info">
            <div class="inner"><h3>{{ $bookingBreakdown['Events'] ?? 0 }}</h3><p>Events</p></div>
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            <a href="{{ route('admin.events.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-gradient-success">
            <div class="inner"><h3>{{ $bookingBreakdown['Homestays'] ?? 0 }}</h3><p>Homestays</p></div>
            <div class="icon"><i class="fas fa-home"></i></div>
            <a href="{{ route('admin.homestays.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
@endrole

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Bookings (Last 30 Days)</h3></div>
            <div class="card-body"><canvas id="bookingsChart" style="min-height:250px;height:250px;max-height:250px;max-width:100%"></canvas></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Booking Types</h3></div>
            <div class="card-body"><canvas id="typeChart" style="min-height:200px;height:200px"></canvas></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Recent Bookings</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-hover">
            <thead><tr><th>Ref</th><th>Customer</th><th>Item</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($recentBookings as $b)
            <tr>
                <td><a href="{{ route('admin.bookings.show', $b->id) }}">{{ $b->booking_ref }}</a></td>
                <td>{{ $b->customer_name }}</td>
                <td>{{ $b->item_name }}</td>
                <td>Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                <td>@include('admin.bookings._status', ['status' => $b->payment_status])</td>
                <td>{{ $b->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No bookings yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
new Chart(document.getElementById('bookingsChart').getContext('2d'),{type:'line',data:{labels:@json(array_keys($last30Days)),datasets:[{label:'Bookings',data:@json(array_values($last30Days)),borderColor:'#17a2b8',backgroundColor:'rgba(23,162,184,0.1)',tension:0.3,fill:true}]},options:{responsive:true,maintainAspectRatio:false}});
new Chart(document.getElementById('typeChart').getContext('2d'),{type:'doughnut',data:{labels:@json(array_keys($bookingBreakdown)),datasets:[{data:@json(array_values($bookingBreakdown)),backgroundColor:['#28a745','#17a2b8','#ffc107']}]}});
</script>
@endpush
@endsection
