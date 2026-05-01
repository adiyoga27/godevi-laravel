@extends('layouts.admin')
@section('title', 'Bookings')
@section('breadcrumb')
<li class="breadcrumb-item active">Bookings</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Bookings</h3>
        <div class="card-tools">
            <select id="statusFilter" class="form-control form-control-sm" style="width:auto;display:inline;">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>
    <div class="card-body">
        <table id="bookingsTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>Ref</th><th>Customer</th><th>Item</th><th>Pax</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
var table = $('#bookingsTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:{url:'{{ route("admin.bookings.data") }}',data:function(d){d.status=$('#statusFilter').val();}},
    columns:[
        {data:'booking_ref'},{data:'customer_name'},{data:'item_name'},{data:'pax'},
        {data:'total_amount',orderable:false},{data:'payment_status',orderable:false},{data:'created_at'},{data:'action',orderable:false,searchable:false}
    ],
    order:[[6,'desc']], pageLength:25
});
$('#statusFilter').change(function(){table.ajax.reload();});
</script>
@endpush
@endsection
