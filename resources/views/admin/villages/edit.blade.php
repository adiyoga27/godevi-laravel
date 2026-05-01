@extends('layouts.admin')
@section('title', 'Edit Village')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.villages.index') }}">Villages</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Village: {{ $village->village_name }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.villages.update', $village->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Village Name</label><input type="text" name="village_name" class="form-control" value="{{ old('village_name', $village->village_name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $village->slug) }}" required></div></div>
                <div class="col-12"><div class="form-group"><label>Description</label><textarea name="description" class="summernote form-control" rows="5">{{ old('description', $village->description) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Address</label><textarea name="village_address" class="form-control" rows="2">{{ old('village_address', $village->village_address) }}</textarea></div></div>
                <div class="col-md-4"><div class="form-group"><label>Latitude</label><input type="text" name="lat" class="form-control" value="{{ old('lat', $village->lat) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Longitude</label><input type="text" name="lng" class="form-control" value="{{ old('lng', $village->lng) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Contact Person</label><input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $village->contact_person) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $village->meta_title) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Description (max 160)</label><input type="text" name="meta_description" class="form-control" maxlength="160" value="{{ old('meta_description', $village->meta_description) }}"></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.villages.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
