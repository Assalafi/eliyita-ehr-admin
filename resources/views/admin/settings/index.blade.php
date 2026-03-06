@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color:#01542B">System Settings</h4>
            <p class="text-muted mb-0">Manage your system name, logo, SEO meta tags, and contact information.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fe fe-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('system-settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @foreach($settings as $group => $items)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold" style="color:#01542B">
                    @if($group === 'general')
                        <i class="fe fe-settings me-2"></i>General Settings
                    @elseif($group === 'seo')
                        <i class="fe fe-globe me-2"></i>SEO & Meta Tags
                    @elseif($group === 'contact')
                        <i class="fe fe-phone me-2"></i>Contact Information
                    @else
                        <i class="fe fe-sliders me-2"></i>{{ ucfirst($group) }}
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($items as $setting)
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-dark">{{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}</label>

                        @if($setting->type === 'image')
                            <div class="d-flex align-items-center gap-3 mb-2">
                                @if($setting->value)
                                    <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->key }}"
                                         style="max-height:60px; max-width:120px; border-radius:8px; border:1px solid #dee2e6; object-fit:contain; padding:4px; background:#f8f9fa;">
                                @else
                                    <div style="width:60px;height:60px;border-radius:8px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;border:1px dashed #ccc;">
                                        <i class="fe fe-image" style="font-size:20px;color:#aaa"></i>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="{{ $setting->key }}" class="form-control" accept="image/*">
                            <small class="text-muted">Upload PNG, JPG, SVG. Leave empty to keep current.</small>

                        @elseif($setting->type === 'textarea')
                            <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3" placeholder="Enter {{ strtolower($setting->label ?? $setting->key) }}">{{ $setting->value }}</textarea>

                        @elseif($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" class="form-select">
                                <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>Disabled</option>
                            </select>

                        @else
                            <input type="text" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}" placeholder="Enter {{ strtolower($setting->label ?? $setting->key) }}">
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach

        <div class="d-flex justify-content-end gap-2 mb-5">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            <button type="submit" class="btn px-4 text-white" style="background:#01542B">
                <i class="fe fe-save me-1"></i> Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
