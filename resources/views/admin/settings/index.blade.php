@extends('layouts.admin')
@section('title', 'Settings')
@section('breadcrumb')
<li class="breadcrumb-item active">Settings</li>
@endsection
@section('content')
@foreach($groups as $group => $settings)
<div class="card mb-4">
    <div class="card-header"><h3 class="card-title">{{ ucfirst($group) }} Settings</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @foreach($settings as $setting)
            <div class="form-group"><label>{{ $setting->label ?? $setting->key }}</label>
                @if($setting->type == 'textarea')
                <textarea name="{{ $setting->key }}" class="form-control">{{ $setting->value }}</textarea>
                @else
                <input type="text" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">
                @endif
            </div>
            @endforeach
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save {{ ucfirst($group) }} Settings</button>
        </form>
    </div>
</div>
@endforeach
@endsection
