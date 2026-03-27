@extends('admin.layout')

@section('title', 'Hiking Tours')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Hiking Tours</h1>
        <p>Manage your mountain climbing tours</p>
    </div>
    <a href="{{ route('admin.hiking.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Tour
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 80px;">Image</th>
                        <th>Title</th>
                        <th style="width: 120px;">Mountain</th>
                        <th style="width: 80px;">Days</th>
                        <th style="width: 100px;">Type</th>
                        <th style="width: 80px;">Status</th>
                        <th style="width: 100px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tours as $tour)
                    <tr>
                        <td>{{ $tour->id }}</td>
                        <td>
                            @if($tour->image)
                            <img src="{{ asset($tour->image) }}" alt="{{ $tour->title }}" class="table-img">
                            @else
                            <span class="text-muted small"><i class="bi bi-image"></i></span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $tour->title }}</div>
                            @if($tour->is_featured)
                            <span class="badge bg-warning text-dark mt-1"><i class="bi bi-star-fill me-1"></i>Featured</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $tour->mountain === 'kilimanjaro' ? 'bg-success' : 'bg-warning' }}">
                                {{ $tour->mountain === 'kilimanjaro' ? 'Kilimanjaro' : 'Meru' }}
                            </span>
                        </td>
                        <td>{{ $tour->duration_days }}</td>
                        <td>
                            @if($tour->tour_type === 'group')
                            <span class="badge bg-info">Group</span>
                            @elseif($tour->tour_type === 'private')
                            <span class="badge bg-purple">Private</span>
                            @else
                            <span class="badge bg-secondary">Both</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.hiking.toggleActive', $tour) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $tour->is_active ? 'btn-success' : 'btn-danger' }}">
                                    <i class="bi {{ $tour->is_active ? 'bi-check-circle' : 'bi-x-circle' }} me-1"></i>
                                    {{ $tour->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.hiking.edit', $tour) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.hiking.destroy', $tour) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this tour?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bi bi-mountains display-6 d-block mb-2"></i>
                                No hiking tours found.
                                <a href="{{ route('admin.hiking.create') }}">Create one</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($tours->hasPages())
<div class="mt-4">
    {{ $tours->links() }}
</div>
@endif

<style>
.table-img {
    width: 50px;
    height: 35px;
    object-fit: cover;
    border-radius: 4px;
}
.badge.bg-purple {
    background-color: #6f42c1 !important;
}
.bg-warning {
    background-color: #ffc107 !important;
}
.btn-group .btn {
    padding: 0.25rem 0.5rem;
}
.btn-group .btn i {
    font-size: 0.875rem;
}
</style>

@endsection
