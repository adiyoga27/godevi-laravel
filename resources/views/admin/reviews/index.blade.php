@extends('layouts.admin')
@section('title', 'Reviews')
@section('breadcrumb')
<li class="breadcrumb-item active">Reviews</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">All Reviews</h3></div>
    <div class="card-body">
        <table id="reviewsTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>User</th><th>Product</th><th>Rating</th><th>Comment</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#reviewsTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.reviews.data") }}',
    columns:[
        {data:'id',width:'5%'},{data:'user',orderable:false},{data:'reviewable',orderable:false},
        {data:'rating',orderable:false},{data:'comment',orderable:false},{data:'status',orderable:false},
        {data:'created_at'},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
