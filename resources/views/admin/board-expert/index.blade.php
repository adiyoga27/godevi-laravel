@extends('layouts.admin')
@section('title', 'Board Expert')
@section('breadcrumb')
<li class="breadcrumb-item active">Board Expert</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Board Expert</h3>
        <div class="card-tools">
            <a href="{{ route('admin.board-expert.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Expert</a>
        </div>
    </div>
    <div class="card-body">
        <table id="boardExpertTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Photo</th><th>Name</th><th>Position</th><th>Sort Order</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#boardExpertTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.board-expert.data") }}',
    columns:[
        {data:'id',width:'5%'},{data:'photo',orderable:false,searchable:false},{data:'name'},{data:'position'},
        {data:'sort_order'},{data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[4,'asc'],[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
