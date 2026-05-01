@extends('layouts.admin')
@section('title', 'Add Our Team')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.our-team.index') }}">Our Team</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Add Team Member</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.our-team.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Position</label><input type="text" name="position" class="form-control" required></div></div>
                <div class="col-12"><div class="form-group"><label>Bio</label><textarea name="bio" class="summernote form-control" rows="3"></textarea></div></div>
                <div class="col-md-6"><div class="form-group"><label>Photo</label><input type="file" name="photo" class="form-control-file img-upload">
<img class="img-preview mt-2" style="max-width:200px;display:none;border-radius:4px"></div></div>
                <div class="col-md-3"><div class="form-group"><label>LinkedIn</label><input type="url" name="linkedin" class="form-control"></div></div>
                <div class="col-md-3"><div class="form-group"><label>Instagram</label><input type="url" name="instagram" class="form-control"></div></div>
                <div class="col-md-3"><div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="0"></div></div>
                <div class="col-md-3"><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" checked><label class="form-check-label">Is Active</label></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
            <a href="{{ route('admin.our-team.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
