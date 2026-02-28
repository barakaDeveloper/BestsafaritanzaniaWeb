@extends('admin.layout')

@section('title', isset($post) ? 'Edit: ' . $post->title : 'Write New Post')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.posts.index') }}">Blog Posts</a>
    </li>
    <li class="breadcrumb-item active">{{ isset($post) ? Str::limit($post->title, 30) : 'Write New' }}</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>{{ isset($post) ? 'Edit Post' : 'Write New Post' }}</h1>
        <p>{{ isset($post) ? 'Update your blog post' : 'Create engaging blog content' }}</p>
    </div>
    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Posts
    </a>
</div>

<form method="POST" action="{{ isset($post) ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($post))
        @method('PUT')
    @endif

    <div class="row g-4">
        <!-- Main Form -->
        <div class="col-lg-8">
            <!-- Post Content -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-pencil-square text-primary"></i>
                    Post Content
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label for="title" class="form-label">Post Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $post->title ?? '') }}" placeholder="Enter an engaging post title…" required>
                        @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="excerpt" class="form-label">Excerpt</label>
                        <textarea name="excerpt" id="excerpt" class="form-control @error('excerpt') is-invalid @enderror"
                                  rows="2" placeholder="Brief summary of the post…">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                        @error('excerpt') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        <div class="form-text">Shown in post listings and search results.</div>
                    </div>

                    <div class="mb-0">
                        <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror"
                                  rows="12" placeholder="Write your post content…" required>{{ old('content', $post->content ?? '') }}</textarea>
                        @error('content') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        <div class="form-text">HTML formatting is supported.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Publish -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-send text-primary"></i>
                    Publish
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">— Select Category —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (old('category_id', $post->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="published" id="published"
                               value="1" {{ (old('published', $post->published ?? 0) == 1) ? 'checked' : '' }}>
                        <label class="form-check-label fw-600" for="published">Publish Now</label>
                    </div>
                    <div class="form-text mb-4">Uncheck to save as draft.</div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($post) ? 'Update Post' : 'Create Post' }}
                        </button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-image text-primary"></i>
                    Featured Image
                </div>
                <div class="card-body">
                    <!-- Current Image Preview -->
                    @php
                        $hasImage = isset($post) && ($post->featured_image || $post->image);
                        $imagePath = isset($post) ? ($post->featured_image ?: $post->image) : null;
                    @endphp
                    <div id="imagePreviewWrap" class="mb-3 {{ $hasImage ? '' : 'd-none' }}">
                        <div class="img-preview-wrap" style="width:100%;">
                            <img id="imagePreview"
                                 src="{{ $hasImage ? asset('storage/' . $imagePath) : '' }}"
                                 alt="Preview"
                                 style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);"
                                 onerror="this.onerror=null;this.closest('#imagePreviewWrap').classList.add('d-none');document.getElementById('uploadArea').style.display='block';">
                            <button type="button" class="remove-img" onclick="removeImage()" title="Remove image">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>

                    <div class="upload-area" id="uploadArea"
                         style="{{ $hasImage ? 'display:none;' : '' }}"
                         onclick="document.getElementById('image').click()">
                        <i class="bi bi-cloud-upload" style="font-size:2rem; color:var(--text-muted);"></i>
                        <p class="mb-1 mt-2 fw-600" style="font-size:.875rem;">Click to upload image</p>
                        <p class="mb-0 text-muted" style="font-size:.75rem;">JPG, PNG, WebP · Max 5MB</p>
                    </div>

                    <input type="file" name="image" id="image" class="d-none @error('image') is-invalid @enderror" accept="image/*">
                    @error('image') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    <div class="form-text mt-2">Recommended: 1200×630px for social sharing.</div>
                </div>
            </div>

            @if(isset($post))
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightning-fill text-warning"></i>
                    Quick Actions
                </div>
                <div class="card-body p-0">
                    <div class="border-bottom p-3">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $post->id }}'), '{{ addslashes($post->title) }}');">
                            <i class="bi bi-trash me-1"></i> Delete Post
                        </button>
                    </div>
                    <div class="p-3">
                        <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-secondary btn-sm w-100" target="_blank">
                            <i class="bi bi-eye me-1"></i> View on Website
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</form>

@if(isset($post))
<!-- Delete form outside the main form to prevent auto-delete -->
<form action="{{ route('admin.posts.destroy', $post) }}" method="POST" id="delete-form-{{ $post->id }}" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endif

@endsection

@section('scripts')
<script>
    // Image preview
    const imageInput   = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewWrap  = document.getElementById('imagePreviewWrap');
    const uploadArea   = document.getElementById('uploadArea');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                imagePreview.src = e.target.result;
                previewWrap.classList.remove('d-none');
                uploadArea.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    function removeImage() {
        imagePreview.src = '';
        previewWrap.classList.add('d-none');
        uploadArea.style.display = 'block';
        imageInput.value = '';
    }

    // Drag & drop
    uploadArea.addEventListener('dragover', e => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            imageInput.files = dt.files;
            imageInput.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection
