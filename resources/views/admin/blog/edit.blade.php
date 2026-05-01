@extends('layouts.admin')
@section('title', 'Edit Blog Post')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Blog Post: {{ $post->title }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.blog.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Category</label><select name="category_id" class="form-control"><option value="">Select</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $post->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option><option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Published</option><option value="archived" {{ $post->status == 'archived' ? 'selected' : '' }}>Archived</option></select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Published At</label><input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"></div></div>
                <div class="col-12"><div class="form-group"><label>Excerpt</label><textarea name="excerpt" class="form-control" rows="2" maxlength="300">{{ old('excerpt', $post->excerpt) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Content</label><textarea name="content" class="summernote form-control" rows="10">{{ old('content', $post->content) }}</textarea></div></div>
                <div class="col-md-6"><div class="form-group"><label>Featured Image</label><input type="file" name="featured_image" class="form-control-file img-upload">
@if($post->featured_image)<img src="{{ asset('storage/'.$post->featured_image) }}" class="img-preview mt-2" style="max-width:200px;border-radius:4px"><br><small class="text-muted">Current image</small>@else<img class="img-preview mt-2" style="max-width:200px;display:none;border-radius:4px">@endif</div></div>
                <div class="col-md-6"><div class="form-group"><label>Village</label><select name="village_id" class="form-control"><option value="">No Village</option>@foreach($villages as $v)<option value="{{ $v->id }}" {{ $post->village_id == $v->id ? 'selected' : '' }}>{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $post->meta_title) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Description (max 160)</label><input type="text" name="meta_description" class="form-control" maxlength="160" value="{{ old('meta_description', $post->meta_description) }}"></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
