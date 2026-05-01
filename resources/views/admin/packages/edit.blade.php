@extends('layouts.admin')
@section('title', 'Edit Package')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.packages.index') }}">Packages</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Package: {{ $package->name }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $package->name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $package->slug) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Category</label><select name="category_id" class="form-control" required><option value="">Select</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $package->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Village</label><select name="village_id" class="form-control"><option value="">No Village</option>@foreach($villages as $v)<option value="{{ $v->id }}" {{ $package->village_id == $v->id ? 'selected' : '' }}>{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Duration</label><input type="text" name="duration" class="form-control" value="{{ old('duration', $package->duration) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Price</label><input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $package->price) }}" required></div></div>
                <div class="col-md-4"><div class="form-group"><label>Discount</label><input type="number" name="discount" class="form-control" step="0.01" value="{{ old('discount', $package->discount) }}"></div></div>
                <div class="col-md-2"><div class="form-group"><label>Min Pax</label><input type="number" name="min_persons" class="form-control" value="{{ old('min_persons', $package->min_persons) }}"></div></div>
                <div class="col-md-2"><div class="form-group"><label>Max Pax</label><input type="number" name="max_persons" class="form-control" value="{{ old('max_persons', $package->max_persons) }}"></div></div>
                <div class="col-12"><div class="form-group"><label>Description</label><textarea name="description" class="summernote form-control" rows="3">{{ old('description', $package->description) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Itineraries</label><textarea name="itineraries" class="summernote form-control" rows="3">{{ old('itineraries', $package->itineraries) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Inclusion</label><textarea name="inclusion" class="summernote form-control" rows="2">{{ old('inclusion', $package->inclusion) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Exclusion</label><textarea name="exclusion" class="summernote form-control" rows="2">{{ old('exclusion', $package->exclusion) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Terms</label><textarea name="terms" class="summernote form-control" rows="2">{{ old('terms', $package->terms) }}</textarea></div></div>
                <div class="col-md-6"><div class="form-group"><label>Image</label><input type="file" name="default_img" class="form-control-file img-upload">
@if($package->default_img)<img src="{{ asset('storage/'.$package->default_img) }}" class="img-preview mt-2" style="max-width:200px;border-radius:4px"><br><small class="text-muted">Current image</small>@else<img class="img-preview mt-2" style="max-width:200px;display:none;border-radius:4px">@endif</div></div>
                <div class="col-md-6"><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $package->is_active ? 'checked' : '' }}><label class="form-check-label">Is Active</label></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $package->meta_title) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Description (max 160)</label><input type="text" name="meta_description" class="form-control" maxlength="160" value="{{ old('meta_description', $package->meta_description) }}"></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
