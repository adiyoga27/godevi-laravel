@extends('layouts.admin')
@section('title', 'Blog Categories')
@section('breadcrumb')<li class="breadcrumb-item active">Categories</li>@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Blog Categories</h3>
        <div class="card-tools"><a href="{{ route('admin.blog.categories.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Category</a></div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Posts</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td><span class="badge" style="background:{{ $cat->color ?? '#6c757d' }}">{{ $cat->name }}</span></td>
                <td>{{ $cat->slug }}</td>
                <td>{{ $cat->posts->count() }}</td>
                <td>
                    <a href="{{ route('admin.blog.categories.edit',$cat->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                    <button class="btn btn-danger btn-sm btn-delete" data-url="{{ route('admin.blog.categories.destroy',$cat->id) }}"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
