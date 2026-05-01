@extends('layouts.admin')
@section('title', 'Edit Event')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.events.index') }}">Events</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Event: {{ $event->name }}</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $event->name) }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $event->slug) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Category</label><select name="category_id" class="form-control" required><option value="">Select</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $event->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-group"><label>Village</label><select name="village_id" class="form-control"><option value="">No Village</option>@foreach($villages as $v)<option value="{{ $v->id }}" {{ $event->village_id == $v->id ? 'selected' : '' }}>{{ $v->village_name }}</option>@endforeach</select></div></div>
                <div class="col-md-6"><div class="form-group"><label>Date</label><input type="datetime-local" name="date_event" class="form-control" value="{{ old('date_event', $event->date_event ? $event->date_event->format('Y-m-d\TH:i') : '') }}" required></div></div>
                <div class="col-md-6"><div class="form-group"><label>End Date</label><input type="datetime-local" name="date_event_end" class="form-control" value="{{ old('date_event_end', $event->date_event_end ? $event->date_event_end->format('Y-m-d\TH:i') : '') }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Duration</label><input type="text" name="duration" class="form-control" value="{{ old('duration', $event->duration) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Location</label><input type="text" name="location" class="form-control" value="{{ old('location', $event->location) }}" required></div></div>
                <div class="col-md-4"><div class="form-group"><label>Capacity</label><input type="number" name="capacity" class="form-control" value="{{ old('capacity', $event->capacity) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Price</label><input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $event->price) }}" required></div></div>
                <div class="col-md-4"><div class="form-group"><label>Discount</label><input type="number" name="discount" class="form-control" step="0.01" value="{{ old('discount', $event->discount) }}"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Image</label><input type="file" name="default_img" class="form-control-file img-upload">
@if($event->default_img)<img src="{{ asset('storage/'.$event->default_img) }}" class="img-preview mt-2" style="max-width:200px;border-radius:4px"><br><small class="text-muted">Current image</small>@else<img class="img-preview mt-2" style="max-width:200px;display:none;border-radius:4px">@endif</div></div>
                <div class="col-12"><div class="form-group"><label>Description</label><textarea name="description" class="summernote form-control" rows="5">{{ old('description', $event->description) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Itinerary</label><textarea name="itinerary" class="summernote form-control" rows="3">{{ old('itinerary', $event->itinerary) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Inclusion</label><textarea name="inclusion" class="summernote form-control" rows="3">{{ old('inclusion', $event->inclusion) }}</textarea></div></div>
                <div class="col-12"><div class="form-group"><label>Exclusion</label><textarea name="exclusion" class="summernote form-control" rows="3">{{ old('exclusion', $event->exclusion) }}</textarea></div></div>
                <div class="col-md-6"><div class="form-check mb-3"><input type="checkbox" name="is_free" value="1" class="form-check-input" {{ $event->is_free ? 'checked' : '' }}><label class="form-check-label">Is Free</label></div></div>
                <div class="col-md-6"><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $event->is_active ? 'checked' : '' }}><label class="form-check-label">Is Active</label></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $event->meta_title) }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Meta Description (max 160)</label><input type="text" name="meta_description" class="form-control" maxlength="160" value="{{ old('meta_description', $event->meta_description) }}"></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
