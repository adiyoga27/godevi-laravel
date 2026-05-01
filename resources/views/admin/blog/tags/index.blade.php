@extends('layouts.admin')
@section('title', 'Blog Tags')
@section('breadcrumb')<li class="breadcrumb-item active">Tags</li>@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Blog Tags</h3>
        <div class="card-tools"><a href="{{ route('admin.blog.tags.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Tag</a></div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Posts</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($tags as $tag)
            <tr>
                <td>{{ $tag->id }}</td><td>{{ $tag->name }}</td><td>{{ $tag->slug }}</td><td>{{ $tag->posts->count() }}</td>
                <td>
                    <a href="{{ route('admin.blog.tags.edit',$tag->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                    <button class="btn btn-danger btn-sm btn-delete" data-url="{{ route('admin.blog.tags.destroy',$tag->id) }}"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
