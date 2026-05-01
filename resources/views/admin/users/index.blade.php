@extends('layouts.admin')
@section('title', 'Users')
@section('breadcrumb')
<li class="breadcrumb-item active">Users</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Users</h3>
        <div class="card-tools">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add User</a>
        </div>
    </div>
    <div class="card-body">
        <table id="usersTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#usersTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.users.data") }}',
    columns:[
        {data:'id'},{data:'name'},{data:'email'},
        {data:'roles',orderable:false},{data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
