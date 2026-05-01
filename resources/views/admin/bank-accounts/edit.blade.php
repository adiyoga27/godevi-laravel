@extends('layouts.admin')
@section('title', 'Edit Bank Account')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.bank-accounts.index') }}">Bank Accounts</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Bank Account</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.bank-accounts.update', $bankAccount->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Bank Name</label><input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $bankAccount->bank_name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Account Name</label><input type="text" name="bank_acc_name" class="form-control" value="{{ old('bank_acc_name', $bankAccount->bank_acc_name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Account No</label><input type="text" name="bank_acc_no" class="form-control" value="{{ old('bank_acc_no', $bankAccount->bank_acc_no) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Village</label><select name="village_id" class="form-control" required><option value="">Select</option>@foreach($villages as $v)<option value="{{ $v->id }}" {{ $bankAccount->village_id == $v->id ? 'selected' : '' }}>{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $bankAccount->is_active ? 'checked' : '' }}><label class="form-check-label">Is Active</label></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
