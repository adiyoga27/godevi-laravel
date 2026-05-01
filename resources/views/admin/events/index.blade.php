@extends('layouts.admin')
@section('title', 'Events')
@section('breadcrumb')
<li class="breadcrumb-item active">Events</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Events</h3>
        <div class="card-tools">
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Event</a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover" id="eventsTable" style="width:100%">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Village</th><th>Date</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#eventsTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.events.data") }}',
    columns:[
        {data:'id'},{data:'name'},{data:'category'},{data:'village'},
        {data:'date_event'},{data:'price',orderable:false},{data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
