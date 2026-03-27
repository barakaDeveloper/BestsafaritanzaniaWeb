@extends('admin.layout')

@section('title', 'Hiking Page Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Hiking Page Settings</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Hiking Page Settings</h1>
        <p>Manage content for hiking pages</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Page</th>
                <th>Hero Title</th>
                <th>CTA Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($settings as $setting)
            <tr>
                <td>
                    <strong>{{ ucfirst(str_replace('_', ' ', $setting->page_key)) }}</strong>
                </td>
                <td>{{ $setting->hero_title ?? 'Not set' }}</td>
                <td>{{ $setting->cta_title ?? 'Not set' }}</td>
                <td>
                    @if($setting->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.hiking-settings.edit', $setting->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
