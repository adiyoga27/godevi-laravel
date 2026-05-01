@extends('layouts.admin')
@section('title', 'Edit User')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit User: {{ $user->name }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>New Password (leave blank)</label><input type="password" name="password" class="form-control"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Role</label><select name="role" class="form-control">@foreach($roles as $r)<option value="{{ $r->name }}" {{ $user->roles->first()?->name == $r->name ? 'selected' : '' }}>{{ $r->name }}</option>@endforeach</select></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
