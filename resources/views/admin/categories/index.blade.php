@extends('admin.layout')

@section('title', 'Categories')

@section('breadcrumb')
    <li class="breadcrumb-item active">Categories</li>
@endsection

@section('styles')
<style>
    .category-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
        transition: background .2s;
    }

    .category-item:hover {
        background: #f8fafc;
    }

    .category-item:last-child {
        border-bottom: none;
    }

    .category-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .category-icon.dest { background: #dcfce7; color: #16a34a; }
    .category-icon.pkg  { background: #dbeafe; color: #2563eb; }
    .category-icon.post { background: #fef3c7; color: #d97706; }

    .category-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        background: #f1f5f9;
        border-radius: 12px;
        font-size: .7rem;
        font-weight: 700;
        color: var(--text-muted);
        padding: 0 8px;
    }

    .category-content {
        flex-grow: 1;
        min-width: 0;
        overflow: hidden;
    }

    .category-description {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        word-wrap: break-word;
        word-break: break-word;
        max-width: 100%;
        line-height: 1.4;
    }

    .category-actions {
        display: flex;
        gap: 4px;
        flex-shrink: 0;
        margin-top: 4px;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1><i class="bi bi-tags-fill text-primary me-2"></i>Categories</h1>
        <p>Organize your content with categories.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-1"></i> Add Category
    </button>
</div>

<div class="row g-4">
    <!-- Destination Categories -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <div style="width:28px;height:28px;background:#dcfce7;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-geo-alt-fill" style="color:#16a34a;font-size:.85rem;"></i>
                </div>
                <span>Destination Categories</span>
                @php $destCategories = $categories->where('type', 'destination'); @endphp
                <span class="ms-auto badge bg-secondary">{{ $destCategories->count() }}</span>
            </div>
            @if($destCategories->count())
                <div class="card-body p-0">
                    @foreach($destCategories as $category)
                        <div class="category-item">
                            <div class="category-icon dest">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="category-content">
                                <div class="fw-600" style="font-size:.875rem;">{{ $category->name }}</div>
                                @if($category->description)
                                    <div class="text-muted category-description" style="font-size:.72rem;">{{ $category->description }}</div>
                                @endif
                            </div>
                            <div class="category-actions">
                                <button type="button" class="btn btn-sm btn-warning btn-icon"
                                        onclick="editCategory({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description) }}', '{{ $category->type }}')"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                                      onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card-body text-center py-4">
                    <div style="width:48px;height:48px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="bi bi-geo-alt" style="color:#16a34a;font-size:1.2rem;"></i>
                    </div>
                    <p class="text-muted mb-0" style="font-size:.82rem;">No destination categories yet</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Package Categories -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <div style="width:28px;height:28px;background:#dbeafe;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-suitcase-fill" style="color:#2563eb;font-size:.85rem;"></i>
                </div>
                <span>Package Categories</span>
                @php $pkgCategories = $categories->where('type', 'package'); @endphp
                <span class="ms-auto badge bg-secondary">{{ $pkgCategories->count() }}</span>
            </div>
            @if($pkgCategories->count())
                <div class="card-body p-0">
                    @foreach($pkgCategories as $category)
                        <div class="category-item">
                            <div class="category-icon pkg">
                                <i class="bi bi-suitcase"></i>
                            </div>
                            <div class="category-content">
                                <div class="fw-600" style="font-size:.875rem;">{{ $category->name }}</div>
                                @if($category->description)
                                    <div class="text-muted category-description" style="font-size:.72rem;">{{ $category->description }}</div>
                                @endif
                            </div>
                            <div class="category-actions">
                                <button type="button" class="btn btn-sm btn-warning btn-icon"
                                        onclick="editCategory({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description) }}', '{{ $category->type }}')"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                                      onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card-body text-center py-4">
                    <div style="width:48px;height:48px;background:#dbeafe;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="bi bi-suitcase" style="color:#2563eb;font-size:1.2rem;"></i>
                    </div>
                    <p class="text-muted mb-0" style="font-size:.82rem;">No package categories yet</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Blog Categories -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <div style="width:28px;height:28px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-file-richtext-fill" style="color:#d97706;font-size:.85rem;"></i>
                </div>
                <span>Blog Categories</span>
                @php $postCategories = $categories->where('type', 'post'); @endphp
                <span class="ms-auto badge bg-secondary">{{ $postCategories->count() }}</span>
            </div>
            @if($postCategories->count())
                <div class="card-body p-0">
                    @foreach($postCategories as $category)
                        <div class="category-item">
                            <div class="category-icon post">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div class="category-content">
                                <div class="fw-600" style="font-size:.875rem;">{{ $category->name }}</div>
                                @if($category->description)
                                    <div class="text-muted category-description" style="font-size:.72rem;">{{ $category->description }}</div>
                                @endif
                            </div>
                            <div class="category-actions">
                                <button type="button" class="btn btn-sm btn-warning btn-icon"
                                        onclick="editCategory({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description) }}', '{{ $category->type }}')"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                                      onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card-body text-center py-4">
                    <div style="width:48px;height:48px;background:#fef3c7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="bi bi-file-text" style="color:#d97706;font-size:1.2rem;"></i>
                    </div>
                    <p class="text-muted mb-0" style="font-size:.82rem;">No blog categories yet</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add/Edit Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none; border-radius:16px; overflow:hidden;">
            <form method="POST" id="categoryForm" action="{{ route('admin.categories.store') }}">
                @csrf
                <input type="hidden" name="_method" id="categoryMethod" value="POST">
                <div class="modal-header" style="background:linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color:white; border:none; padding:20px 24px;">
                    <h5 class="modal-title fw-700" id="modalTitle">
                        <i class="bi bi-plus-circle me-2"></i>Add New Category
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:24px;">
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name…" required>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="">— Select Type —</option>
                            <option value="destination">Destination</option>
                            <option value="package">Package</option>
                            <option value="post">Blog Post</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Optional description…"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border); padding:16px 24px;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="categorySubmitBtn">
                        <i class="bi bi-check-lg me-1"></i> Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function editCategory(id, name, description, type) {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Edit Category';
        document.getElementById('name').value = name;
        document.getElementById('type').value = type;
        document.getElementById('description').value = description;
        document.getElementById('categoryForm').action = '/admin/categories/' + id;
        document.getElementById('categoryMethod').value = 'PUT';
        document.getElementById('categorySubmitBtn').innerHTML = '<i class="bi bi-check-lg me-1"></i> Update Category';
        new bootstrap.Modal(document.getElementById('addCategoryModal')).show();
    }

    // Reset form when modal is closed
    document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-plus-circle me-2"></i>Add New Category';
        document.getElementById('categoryForm').action = '{{ route("admin.categories.store") }}';
        document.getElementById('categoryMethod').value = 'POST';
        document.getElementById('categorySubmitBtn').innerHTML = '<i class="bi bi-check-lg me-1"></i> Save Category';
        document.getElementById('name').value = '';
        document.getElementById('type').value = '';
        document.getElementById('description').value = '';
    });
</script>
@endsection
