@extends('admin.layout')

@section('title', 'Blog Posts')

@section('breadcrumb')
    <li class="breadcrumb-item active">Blog Posts</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1><i class="bi bi-file-richtext-fill text-primary me-2"></i>Blog Posts</h1>
        <p>Create and manage blog content for your website.</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Write New Post
    </a>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="row g-3 align-items-end" id="searchForm">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <div class="search-bar">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control" name="search" id="postSearch"
                           placeholder="Search posts…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category" id="postCategory">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::byType('post')->get() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" id="postStatus">
                    <option value="">All Status</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->hasAny(['search','category','status']))
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary" id="clearSearch">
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
        <i class="bi bi-file-richtext-fill text-primary"></i>
        All Posts
        <span class="ms-auto badge bg-secondary" id="totalPosts">{{ $posts->total() }} total</span>
    </div>

    <div id="postsTableContainer">
        @if($posts->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="postsTable">
                    <thead>
                        <tr>
                            <th style="width:64px;">Image</th>
                            <th>Post Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Published Date</th>
                            <th style="width:150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="postsTableBody">
                        @foreach($posts as $post)
                            <tr>
                                <td>
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}"
                                             alt="{{ $post->title }}"
                                             class="table-img"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="table-img-placeholder" style="display:none;">
                                            <i class="bi bi-file-text"></i>
                                        </div>
                                    @elseif($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}"
                                             alt="{{ $post->title }}"
                                             class="table-img"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="table-img-placeholder" style="display:none;">
                                            <i class="bi bi-file-text"></i>
                                        </div>
                                    @else
                                        <div class="table-img-placeholder">
                                            <i class="bi bi-file-text"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                           class="fw-600 text-dark text-decoration-none" style="font-size:.875rem;">
                                            {{ $post->title }}
                                        </a>
                                        <div class="text-muted" style="font-size:.75rem; margin-top:2px;">
                                            {{ Str::limit(strip_tags($post->content), 55) }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($post->category)
                                        <span class="badge bg-info">{{ $post->category->name }}</span>
                                    @else
                                        <span class="text-muted" style="font-size:.8rem;">Uncategorized</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:26px;height:26px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.6rem;font-weight:700;flex-shrink:0;">
                                            {{ strtoupper(substr($post->author->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span style="font-size:.82rem;">{{ $post->author->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $post->published ? 'success' : 'warning' }}">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.35rem;vertical-align:middle;"></i>
                                        {{ $post->published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    @if($post->published_at)
                                        <span class="text-muted" style="font-size:.8rem;">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $post->published_at->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted" style="font-size:.8rem;">
                                            <i class="bi bi-pencil me-1"></i>Not published
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                           class="btn btn-sm btn-warning btn-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="d-inline"
                                              id="delete-form-{{ $post->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete"
                                                    onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $post->id }}'), '{{ addslashes($post->title) }}');">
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
                    <i class="bi bi-file-richtext"></i>
                </div>
                <h5>No posts found</h5>
                <p id="emptyMessage">
                    @if(request()->hasAny(['search','category','status']))
                        Try adjusting your search or filter.
                    @else
                        Start writing your first blog post.
                    @endif
                </p>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Write Post
                </a>
            </div>
        @endif
    </div>
</div>

<div id="paginationContainer">
    @if($posts->hasPages())
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center flex-wrap gap-1 mt-4">
            {{ $posts->links('pagination::bootstrap-5') }}
        </ul>
    </nav>
    @endif
</div>

@endsection

@section('scripts')
<script>
    // Live AJAX Search
    let searchTimeout;
    const searchInput = document.getElementById('postSearch');
    const categorySelect = document.getElementById('postCategory');
    const statusSelect = document.getElementById('postStatus');
    const tableContainer = document.getElementById('postsTableContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    const totalBadge = document.getElementById('totalPosts');
    const clearBtn = document.getElementById('clearSearch');

    function performSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const searchTerm = searchInput ? searchInput.value : '';
            const categoryId = categorySelect ? categorySelect.value : '';
            const statusValue = statusSelect ? statusSelect.value : '';
            
            // Show loading indicator
            if (tableContainer) {
                tableContainer.style.opacity = '0.5';
            }

            // Build URL with search parameters
            const params = new URLSearchParams();
            if (searchTerm) params.append('search', searchTerm);
            if (categoryId) params.append('category', categoryId);
            if (statusValue) params.append('status', statusValue);

            // Make AJAX request
            fetch(`{{ route('admin.posts.search') }}?${params.toString()}`, {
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
                    clearBtn.style.display = (searchTerm || categoryId || statusValue) ? 'flex' : 'none';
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
    if (statusSelect) {
        statusSelect.addEventListener('change', performSearch);
    }
</script>
@endsection
