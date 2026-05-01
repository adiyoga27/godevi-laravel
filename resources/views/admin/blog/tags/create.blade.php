@extends('layouts.admin')
@section('title', 'Create Tag')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.blog.tags.index') }}">Tags</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header"><h3 class="card-title">Create Tag</h3></div><div class="card-body">
<form action="{{ route('admin.blog.tags.store') }}" method="POST">@csrf
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div></div>
    <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" placeholder="Auto-generated if empty"></div></div>
</div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
<a href="{{ route('admin.blog.tags.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection
