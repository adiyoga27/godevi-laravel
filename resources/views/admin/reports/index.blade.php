@extends('layouts.admin')
@section('title', 'Reports')
@section('breadcrumb')
<li class="breadcrumb-item active">Reports</li>
@endsection
@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.reports') }}" method="GET" class="form-inline">
            <div class="form-group mr-2">
                <select name="period" class="form-control">
                    <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Today</option>
                    <option value="week" {{ $period == 'week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ $period == 'month' ? 'selected' : '' }}>This Month</option>
                    <option value="year" {{ $period == 'year' ? 'selected' : '' }}>This Year</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Revenue</span>
                <span class="info-box-number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Bookings</span>
                <span class="info-box-number">{{ $totalBookings }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">{{ ucfirst($period) }} Bookings</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-hover">
            <thead><tr><th>Ref</th><th>Customer</th><th>Item</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @foreach($bookings as $b)
            <tr>
                <td>{{ $b->booking_ref }}</td>
                <td>{{ $b->customer_name }}</td>
                <td>{{ $b->item_name }}</td>
                <td>Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                <td>@include('admin.bookings._status', ['status' => $b->payment_status])</td>
                <td>{{ $b->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
