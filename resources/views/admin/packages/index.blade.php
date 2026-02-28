@extends('admin.layout')

@section('title', 'Packages')

@section('breadcrumb')
    <li class="breadcrumb-item active">Packages</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1><i class="bi bi-suitcase-fill text-primary me-2"></i>Packages</h1>
        <p>Manage safari tour packages available on your website.</p>
    </div>
    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Package
    </a>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.packages.index') }}" class="row g-3 align-items-end" id="searchForm">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <div class="search-bar">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control" name="search" id="packageSearch"
                           placeholder="Search by name or description…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select class="form-select" name="category" id="packageCategory">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::byType('package')->get() as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->hasAny(['search','category']))
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary" id="clearSearch">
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
        <i class="bi bi-suitcase-fill text-primary"></i>
        All Packages
        <span class="ms-auto badge bg-secondary" id="totalPackages">{{ $packages->total() }} total</span>
    </div>

    <div id="packagesTableContainer">
        @if($packages->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="packagesTable">
                    <thead>
                        <tr>
                            <th style="width:64px;">Image</th>
                            <th>Package Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th style="width:150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="packagesTableBody">
                        @foreach($packages as $package)
                            <tr>
                                <td>
                                    @if($package->image)
                                        <img src="{{ asset('storage/' . $package->image) }}"
                                             alt="{{ $package->name }}"
                                             class="table-img"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="table-img-placeholder" style="display:none;">
                                            <i class="bi bi-suitcase"></i>
                                        </div>
                                    @else
                                        <div class="table-img-placeholder">
                                            <i class="bi bi-suitcase"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('admin.packages.edit', $package) }}"
                                           class="fw-600 text-dark text-decoration-none" style="font-size:.875rem;">
                                            {{ $package->name }}
                                        </a>
                                        <div class="text-muted" style="font-size:.75rem; margin-top:2px;">
                                            {{ Str::limit($package->description, 55) }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($package->category)
                                        <span class="badge bg-info">{{ $package->category->name }}</span>
                                    @else
                                        <span class="text-muted" style="font-size:.8rem;">Uncategorized</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-700" style="font-size:.9rem; color:var(--primary);">
                                        ${{ number_format($package->price, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="d-flex align-items-center gap-1" style="font-size:.82rem;">
                                        <i class="bi bi-clock text-muted"></i>
                                        {{ $package->duration_days ?? 'N/A' }} days
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $package->active ? 'success' : 'secondary' }}">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.35rem;vertical-align:middle;"></i>
                                        {{ $package->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.packages.edit', $package) }}"
                                           class="btn btn-sm btn-warning btn-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="d-inline"
                                              id="delete-form-{{ $package->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete"
                                                    onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $package->id }}'), '{{ addslashes($package->name) }}');">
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
                    <i class="bi bi-suitcase"></i>
                </div>
                <h5>No packages found</h5>
                <p id="emptyMessage">
                    @if(request()->hasAny(['search','category']))
                        Try adjusting your search or filter.
                    @else
                        Start by adding your first safari package.
                    @endif
                </p>
                <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Package
                </a>
            </div>
        @endif
    </div>
</div>

<div id="paginationContainer">
    @if($packages->hasPages())
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center flex-wrap gap-1 mt-4">
            {{ $packages->links('pagination::bootstrap-5') }}
        </ul>
    </nav>
    @endif
</div>

@endsection

@section('scripts')
<script>
    // Live AJAX Search
    let searchTimeout;
    const searchInput = document.getElementById('packageSearch');
    const categorySelect = document.getElementById('packageCategory');
    const tableContainer = document.getElementById('packagesTableContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    const totalBadge = document.getElementById('totalPackages');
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
            fetch(`{{ route('admin.packages.search') }}?${params.toString()}`, {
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
