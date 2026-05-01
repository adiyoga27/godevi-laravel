@extends('layouts.admin')
@section('title', 'Edit Homestay')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.homestays.index') }}">Homestays</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Homestay: {{ $homestay->name }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.homestays.update', $homestay->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $homestay->name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $homestay->slug) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Category</label><select name="category_id" class="form-control" required><option value="">Select</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $homestay->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-group"><label>Village</label><select name="village_id" class="form-control"><option value="">No Village</option>@foreach($villages as $v)<option value="{{ $v->id }}" {{ $homestay->village_id == $v->id ? 'selected' : '' }}>{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-group"><label>Owner Name</label><input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $homestay->owner_name) }}" required></div></div>
                <div class="col-md-3"><div class="form-group"><label>Check-in</label><input type="text" name="check_in_time" class="form-control" value="{{ old('check_in_time', $homestay->check_in_time) }}" required></div></div>
                <div class="col-md-3"><div class="form-group"><label>Check-out</label><input type="text" name="check_out_time" class="form-control" value="{{ old('check_out_time', $homestay->check_out_time) }}" required></div></div>
                <div class="col-md-4"><div class="form-group"><label>Price/Night</label><input type="number" name="price_per_night" class="form-control" step="0.01" value="{{ old('price_per_night', $homestay->price_per_night) }}" required></div></div>
                <div class="col-md-4"><div class="form-group"><label>Discount</label><input type="number" name="discount" class="form-control" step="0.01" value="{{ old('discount', $homestay->discount) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Max Guests</label><input type="number" name="max_guests" class="form-control" value="{{ old('max_guests', $homestay->max_guests) }}"></div></div>
                <div class="col-12"><div class="form-group"><label>Description</label><textarea name="description" class="summernote form-control" rows="3">{{ old('description', $homestay->description) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Location</label><textarea name="location" class="form-control" rows="2">{{ old('location', $homestay->location) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Facilities</label><textarea name="facilities" class="summernote form-control" rows="2">{{ old('facilities', $homestay->facilities) }}</textarea></div></div>
                <div class="col-md-6"><div class="form-group"><label>Image</label><input type="file" name="default_img" class="form-control-file img-upload">
@if($homestay->default_img)<img src="{{ asset('storage/'.$homestay->default_img) }}" class="img-preview mt-2" style="max-width:200px;border-radius:4px"><br><small class="text-muted">Current image</small>@else<img class="img-preview mt-2" style="max-width:200px;display:none;border-radius:4px">@endif</div></div>
                <div class="col-md-6">
                    <div class="form-check mb-3"><input type="checkbox" name="is_breakfast" value="1" class="form-check-input" {{ $homestay->is_breakfast ? 'checked' : '' }}><label class="form-check-label">Breakfast Included</label></div>
                    <div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $homestay->is_active ? 'checked' : '' }}><label class="form-check-label">Is Active</label></div>
                </div>
                <div class="col-md-6"><div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $homestay->meta_title) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Description (max 160)</label><input type="text" name="meta_description" class="form-control" maxlength="160" value="{{ old('meta_description', $homestay->meta_description) }}"></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.homestays.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
