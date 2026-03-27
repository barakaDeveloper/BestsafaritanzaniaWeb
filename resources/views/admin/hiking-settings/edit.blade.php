@extends('admin.layout')

@section('title', 'Edit Hiking Page Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.hiking-settings.index') }}">Hiking Page Settings</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit {{ ucfirst(str_replace('_', ' ', $setting->page_key)) }} Page Settings</h1>
        <p>Update hiking page content</p>
    </div>
    <a href="{{ route('admin.hiking-settings.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>
</div>

<form action="{{ route('admin.hiking-settings.update', $setting->id) }}" method="POST" class="admin-form">
    @csrf
    @method('PUT')

    <div class="form-section">
        <h3>Hero Section</h3>
        <div class="form-grid">
            <div class="form-group">
                <label>Hero Title</label>
                <input type="text" name="hero_title" value="{{ $setting->hero_title }}">
            </div>
            <div class="form-group">
                <label>Hero Subtitle</label>
                <input type="text" name="hero_subtitle" value="{{ $setting->hero_subtitle }}">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>Introduction Content</h3>
        <div class="form-group full-width">
            <label>Intro Content</label>
            <textarea name="intro_content" rows="4">{{ $setting->intro_content }}</textarea>
        </div>
    </div>

    <div class="form-section">
        <h3>Why Choose Us Features (JSON)</h3>
        <div class="form-group full-width">
            <label>Features (JSON format)</label>
            <textarea name="why_choose_us" rows="8" placeholder='[{"icon": "fa-certificate", "title": "Title", "description": "Description"}]'>{{ json_encode($setting->why_choose_us, JSON_PRETTY_PRINT) }}</textarea>
            <small class="form-hint">Enter as JSON array with icon, title, and description for each feature.</small>
        </div>
    </div>

    <div class="form-section">
        <h3>Best Time Content (JSON)</h3>
        <div class="form-group full-width">
            <label>Best Time Content (JSON format)</label>
            <textarea name="best_time_content" rows="8" placeholder='{"dry_season": {"title": "Title", "description": "..."}}'>{{ json_encode($setting->best_time_content, JSON_PRETTY_PRINT) }}</textarea>
        </div>
    </div>

    <div class="form-section">
        <h3>Difficulty Levels (JSON)</h3>
        <div class="form-group full-width">
            <label>Difficulty Levels (JSON format)</label>
            <textarea name="difficulty_levels" rows="12" placeholder='[{"level": "easy", "badge": "Moderate", "duration": "5-6 Days", "route": "Route Name", "description": "..."}]'>{{ json_encode($setting->difficulty_levels, JSON_PRETTY_PRINT) }}</textarea>
        </div>
    </div>

    <div class="form-section">
        <h3>CTA Section</h3>
        <div class="form-grid">
            <div class="form-group">
                <label>CTA Title</label>
                <input type="text" name="cta_title" value="{{ $setting->cta_title }}">
            </div>
            <div class="form-group">
                <label>CTA Subtitle</label>
                <input type="text" name="cta_subtitle" value="{{ $setting->cta_subtitle }}">
            </div>
            <div class="form-group">
                <label>Button Text</label>
                <input type="text" name="cta_button_text" value="{{ $setting->cta_button_text }}">
            </div>
            <div class="form-group">
                <label>Button URL</label>
                <input type="text" name="cta_button_url" value="{{ $setting->cta_button_url }}">
            </div>
            <div class="form-group">
                <label>Secondary Button Text</label>
                <input type="text" name="cta_secondary_text" value="{{ $setting->cta_secondary_text }}">
            </div>
            <div class="form-group">
                <label>Secondary Button URL</label>
                <input type="text" name="cta_secondary_url" value="{{ $setting->cta_secondary_url }}">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>Status</h3>
        <div class="checkbox-group">
            <label class="switch-label">
                <input type="checkbox" name="is_active" value="1" {{ $setting->is_active ? 'checked' : '' }}>
                <span>Active</span>
            </label>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Settings</button>
        <a href="{{ route('admin.hiking-settings.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>

@endsection
