@extends('layouts.admin')
@section('title', 'Create Category')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.blog.categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header"><h3 class="card-title">Create Category</h3></div><div class="card-body">
<form action="{{ route('admin.blog.categories.store') }}" method="POST">@csrf
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div></div>
    <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" placeholder="Auto-generated if empty"></div></div>
    <div class="col-md-6"><div class="form-group"><label>Color (hex)</label><input type="color" name="color" class="form-control" style="width:80px;height:38px"></div></div>
    <div class="col-md-6"><div class="form-group"><label>Description</label><textarea name="description" class="summernote form-control" rows="2"></textarea></div></div>
</div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
<a href="{{ route('admin.blog.categories.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection
