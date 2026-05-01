@extends('layouts.admin')
@section('title', 'Create Blog Post')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Create Blog Post</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" placeholder="Auto-generated if empty"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Category</label><select name="category_id" class="form-control"><option value="">Select</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="draft">Draft</option><option value="published">Published</option></select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Published At</label><input type="datetime-local" name="published_at" class="form-control"></div></div>
                <div class="col-12"><div class="form-group"><label>Excerpt</label><textarea name="excerpt" class="form-control" rows="2" maxlength="300"></textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Content</label><textarea name="content" class="summernote form-control" rows="10"></textarea></div></div>
                <div class="col-md-6"><div class="form-group"><label>Featured Image</label><input type="file" name="featured_image" class="form-control-file img-upload">
<img class="img-preview mt-2" style="max-width:200px;display:none;border-radius:4px"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Village</label><select name="village_id" class="form-control"><option value="">No Village</option>@foreach($villages as $v)<option value="{{ $v->id }}">{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Description (max 160)</label><input type="text" name="meta_description" class="form-control" maxlength="160"></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
