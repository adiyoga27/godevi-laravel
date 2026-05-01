@extends('layouts.admin')
@section('title', 'Edit Tag')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.blog.tags.index') }}">Tags</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header"><h3 class="card-title">Edit: {{ $tag->name }}</h3></div><div class="card-body">
<form action="{{ route('admin.blog.tags.update',$tag->id) }}" method="POST">@csrf @method('PUT')
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ $tag->name }}" required></div></div>
    <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ $tag->slug }}" required></div></div>
</div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
<a href="{{ route('admin.blog.tags.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection
