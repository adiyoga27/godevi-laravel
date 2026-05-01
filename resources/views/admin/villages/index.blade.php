@extends('layouts.admin')
@section('title', 'Villages')
@section('breadcrumb')
<li class="breadcrumb-item active">Villages</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">All Villages</h3></div>
    <div class="card-body">
        <table id="villagesTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Name</th><th>Owner</th><th>Contact</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#villagesTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.villages.data") }}',
    columns:[
        {data:'id'},{data:'village_name'},{data:'owner'},{data:'contact_person'},
        {data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
