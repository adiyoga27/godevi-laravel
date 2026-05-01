@extends('layouts.admin')
@section('title', 'Edit Board Expert')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.board-expert.index') }}">Board Expert</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Board Expert: {{ $member->name }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.board-expert.update', $member->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $member->name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Position</label><input type="text" name="position" class="form-control" value="{{ old('position', $member->position) }}" required></div></div>
                <div class="col-12"><div class="form-group"><label>Bio</label><textarea name="bio" class="summernote form-control" rows="3">{{ old('bio', $member->bio) }}</textarea></div></div>
                <div class="col-md-6"><div class="form-group"><label>Photo</label><input type="file" name="photo" class="form-control-file">@if($member->photo)<small class="text-muted d-block">Current: {{ $member->photo }}</small>@endif</div></div>
                <div class="col-md-3"><div class="form-group"><label>LinkedIn</label><input type="url" name="linkedin" class="form-control" value="{{ old('linkedin', $member->linkedin) }}"></div></div>
                <div class="col-md-3"><div class="form-group"><label>Instagram</label><input type="url" name="instagram" class="form-control" value="{{ old('instagram', $member->instagram) }}"></div></div>
                <div class="col-md-3"><div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $member->sort_order) }}"></div></div>
                <div class="col-md-3"><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $member->is_active ? 'checked' : '' }}><label class="form-check-label">Is Active</label></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.board-expert.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
