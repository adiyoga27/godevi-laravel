@extends('layouts.admin')
@section('title', 'Create User')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Create User</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Role</label><select name="role" class="form-control">@foreach($roles as $r)<option value="{{ $r->name }}">{{ $r->name }}</option>@endforeach</select></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
