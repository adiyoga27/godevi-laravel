@extends('layouts.admin')
@section('title', 'Bank Accounts')
@section('breadcrumb')
<li class="breadcrumb-item active">Bank Accounts</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Bank Accounts</h3>
        <div class="card-tools">
            <a href="{{ route('admin.bank-accounts.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Bank Account</a>
        </div>
    </div>
    <div class="card-body">
        <table id="bankAccountsTable" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead><tr><th>ID</th><th>Bank Name</th><th>Account Name</th><th>Account No</th><th>Village</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
$('#bankAccountsTable').DataTable({
    processing:true, serverSide:true, responsive:true,
    ajax:'{{ route("admin.bank-accounts.data") }}',
    columns:[
        {data:'id',width:'5%'},{data:'bank_name'},{data:'bank_acc_name'},{data:'bank_acc_no'},
        {data:'village',orderable:false},{data:'is_active',orderable:false},{data:'action',orderable:false,searchable:false}
    ],
    order:[[0,'desc']], pageLength:25
});
</script>
@endpush
@endsection
