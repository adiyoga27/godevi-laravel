@extends('layouts.admin')
@section('title', 'Blog Posts')
@section('breadcrumb')
<li class="breadcrumb-item active">Blog</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Blog Posts</h3>
        <div class="card-tools">
            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Post</a>
        </div>
    </div>
    <div class="card-body">
        <table id="blogTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Published</th><th>Views</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#blogTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.blog.data") }}',
    columns:[
        {data:'id'},{data:'title'},{data:'author'},{data:'category'},
        {data:'status',orderable:false},{data:'published_at'},{data:'views'},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
