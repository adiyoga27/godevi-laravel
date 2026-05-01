@extends('layouts.admin')
@section('title', 'Homestays')
@section('breadcrumb')
<li class="breadcrumb-item active">Homestays</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Homestays</h3>
        <div class="card-tools">
            <a href="{{ route('admin.homestays.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Homestay</a>
        </div>
    </div>
    <div class="card-body">
        <table id="homestayTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Village</th><th>Owner</th><th>Price/Night</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#homestayTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.homestays.data") }}',
    columns:[
        {data:'id'},{data:'name'},{data:'category'},{data:'village'},{data:'owner_name'},
        {data:'price_per_night',orderable:false},{data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
