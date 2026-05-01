@extends('layouts.admin')
@section('title', 'Edit Category')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.blog.categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header"><h3 class="card-title">Edit: {{ $category->name }}</h3></div><div class="card-body">
<form action="{{ route('admin.blog.categories.update',$category->id) }}" method="POST">@csrf @method('PUT')
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ $category->name }}" required></div></div>
    <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ $category->slug }}" required></div></div>
    <div class="col-md-6"><div class="form-group"><label>Color</label><input type="color" name="color" class="form-control" style="width:80px;height:38px" value="{{ $category->color ?? '#6c757d' }}"></div></div>
    <div class="col-md-6"><div class="form-group"><label>Description</label><textarea name="description" class="summernote form-control" rows="2">{{ $category->description }}</textarea></div></div>
</div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
<a href="{{ route('admin.blog.categories.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection
