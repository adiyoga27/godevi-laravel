@extends('layouts.admin')
@section('title', 'Tour Packages')
@section('breadcrumb')
<li class="breadcrumb-item active">Packages</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Tour Packages</h3>
        <div class="card-tools">
            <a href="{{ route('admin.packages.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Package</a>
        </div>
    </div>
    <div class="card-body">
        <table id="packagesTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Village</th><th>Duration</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#packagesTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.packages.data") }}',
    columns:[
        {data:'id'},{data:'name'},{data:'category'},{data:'village'},
        {data:'duration'},{data:'price',orderable:false},{data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
