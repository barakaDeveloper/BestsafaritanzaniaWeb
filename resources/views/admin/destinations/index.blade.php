@extends('admin.layout')

@section('title', 'Destinations')

@section('breadcrumb')
    <li class="breadcrumb-item active">Destinations</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1><i class="bi bi-geo-alt-fill text-primary me-2"></i>Destinations</h1>
        <p>Manage safari destinations displayed on your website.</p>
    </div>
    <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Destination
    </a>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.destinations.index') }}" class="row g-3 align-items-end" id="searchForm">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <div class="search-bar">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control" name="search" id="destinationSearch"
                           placeholder="Search by name…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select class="form-select" name="category" id="destinationCategory">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::byType('destination')->get() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->hasAny(['search','category']))
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary" id="clearSearch">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-geo-alt-fill text-primary"></i>
        All Destinations
        <span class="ms-auto badge bg-secondary" id="totalDestinations">{{ $destinations->total() }} total</span>
    </div>

    <div id="destinationsTableContainer">
        @if($destinations->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width:64px;">Image</th>
                            <th>Destination</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th style="width:150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="destinationsTableBody">
                        @foreach($destinations as $destination)
                            <tr>
                                <td>
                                    @if($destination->image)
                                        <img src="{{ asset('storage/' . $destination->image) }}"
                                             alt="{{ $destination->name }}"
                                             class="table-img"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="table-img-placeholder" style="display:none;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @else
                                        <div class="table-img-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('admin.destinations.edit', $destination) }}"
                                           class="fw-600 text-dark text-decoration-none" style="font-size:.875rem;">
                                            {{ $destination->name }}
                                        </a>
                                        @if($destination->excerpt)
                                            <div class="text-muted" style="font-size:.75rem; margin-top:2px;">
                                                {{ Str::limit($destination->excerpt, 60) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($destination->category)
                                        <span class="badge bg-info">{{ $destination->category->name }}</span>
                                    @else
                                        <span class="text-muted" style="font-size:.8rem;">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-600" style="font-size:.875rem;">
                                        <i class="bi bi-eye text-muted me-1" style="font-size:.75rem;"></i>{{ number_format($destination->views ?? 0) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $destination->active ? 'success' : 'danger' }}">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.35rem;vertical-align:middle;"></i>
                                        {{ $destination->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted" style="font-size:.8rem;">
                                        <i class="bi bi-clock me-1"></i>{{ $destination->updated_at->format('M d, Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.destinations.edit', $destination) }}"
                                           class="btn btn-sm btn-warning btn-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="{{ route('destinations.show', $destination->slug) }}"
                                           class="btn btn-sm btn-outline-secondary btn-icon" target="_blank" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.destinations.destroy', $destination) }}"
                                              method="POST" class="d-inline"
                                              id="delete-form-{{ $destination->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete"
                                                    onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $destination->id }}'), '{{ addslashes($destination->name) }}');">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" id="emptyState">
                <div class="empty-state-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h5>No destinations found</h5>
                <p id="emptyMessage">
                    @if(request()->hasAny(['search','category']))
                        Try adjusting your search or filter.
                    @else
                        Start by adding your first destination.
                    @endif
                </p>
                <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Destination
                </a>
            </div>
        @endif
    </div>
</div>

<div id="paginationContainer">
    @if($destinations->hasPages())
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center flex-wrap gap-1 mt-4">
            {{ $destinations->links('pagination::bootstrap-5') }}
        </ul>
    </nav>
    @endif
</div>

@endsection

@section('scripts')
<script>
    // Live AJAX Search
    let searchTimeout;
    const searchInput = document.getElementById('destinationSearch');
    const categorySelect = document.getElementById('destinationCategory');
    const tableContainer = document.getElementById('destinationsTableContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    const totalBadge = document.getElementById('totalDestinations');
    const clearBtn = document.getElementById('clearSearch');

    function performSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const searchTerm = searchInput ? searchInput.value : '';
            const categoryId = categorySelect ? categorySelect.value : '';
            
            // Show loading indicator
            if (tableContainer) {
                tableContainer.style.opacity = '0.5';
            }

            // Build URL with search parameters
            const params = new URLSearchParams();
            if (searchTerm) params.append('search', searchTerm);
            if (categoryId) params.append('category', categoryId);

            // Make AJAX request
            fetch(`{{ route('admin.destinations.search') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Update table container
                if (tableContainer && data.html) {
                    tableContainer.innerHTML = data.html;
                    tableContainer.style.opacity = '1';
                }
                
                // Update total count
                if (totalBadge) {
                    totalBadge.textContent = data.total + ' total';
                }
                
                // Update pagination
                if (paginationContainer) {
                    if (data.hasPages && data.pagination) {
                        paginationContainer.innerHTML = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center flex-wrap gap-1 mt-4">' + data.pagination + '</ul></nav>';
                    } else {
                        paginationContainer.innerHTML = '';
                    }
                }

                // Update clear button visibility
                if (clearBtn) {
                    clearBtn.style.display = (searchTerm || categoryId) ? 'flex' : 'none';
                }
            })
            .catch(error => {
                console.error('Search error:', error);
                if (tableContainer) {
                    tableContainer.style.opacity = '1';
                }
            });
        }, 300); // 300ms delay for faster response
    }

    // Event listeners for live search
    if (searchInput) {
        searchInput.addEventListener('input', performSearch);
    }
    if (categorySelect) {
        categorySelect.addEventListener('change', performSearch);
    }
</script>
@endsection
