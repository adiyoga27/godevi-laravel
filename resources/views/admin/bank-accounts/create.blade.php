@extends('layouts.admin')
@section('title', 'Create Bank Account')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.bank-accounts.index') }}">Bank Accounts</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Create Bank Account</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.bank-accounts.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Bank Name</label><input type="text" name="bank_name" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Account Name</label><input type="text" name="bank_acc_name" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Account No</label><input type="text" name="bank_acc_no" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Village</label><select name="village_id" class="form-control" required><option value="">Select</option>@foreach($villages as $v)<option value="{{ $v->id }}">{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" checked><label class="form-check-label">Is Active</label></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
