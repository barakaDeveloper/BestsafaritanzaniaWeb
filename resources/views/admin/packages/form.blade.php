@extends('admin.layout')

@section('title', isset($package) ? 'Edit: ' . $package->name : 'Create Package')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.packages.index') }}">Packages</a>
    </li>
    <li class="breadcrumb-item active">{{ isset($package) ? Str::limit($package->name, 30) : 'Add New' }}</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>{{ isset($package) ? 'Edit Package' : 'Create New Package' }}</h1>
        <p>{{ isset($package) ? 'Update package information' : 'Add a new safari tour package' }}</p>
    </div>
    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<form method="POST" action="{{ isset($package) ? route('admin.packages.update', $package) : route('admin.packages.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($package))
        @method('PUT')
    @endif

    <div class="row g-4">
        <!-- Main Form -->
        <div class="col-lg-8">
            <!-- Basic Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle text-primary"></i>
                    Package Information
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Package Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $package->name ?? '') }}" placeholder="e.g., Serengeti 5-Day Safari" required>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">— Select Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('category_id', $package->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="4" placeholder="Write a compelling package description…" required>{{ old('description', $package->description ?? '') }}</textarea>
                        @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price (USD) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f8fafc;border-color:var(--border);">$</span>
                                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
                                       step="0.01" value="{{ old('price', $package->price ?? '') }}" placeholder="0.00" required>
                            </div>
                            @error('price') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="duration_days" class="form-label">Duration (Days) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="duration_days" id="duration_days" class="form-control @error('duration_days') is-invalid @enderror"
                                       value="{{ old('duration_days', $package->duration_days ?? '') }}" placeholder="5" required>
                                <span class="input-group-text" style="background:#f8fafc;border-color:var(--border);">days</span>
                            </div>
                            @error('duration_days') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="max_group_size" class="form-label">Max Group Size</label>
                            <input type="number" name="max_group_size" id="max_group_size" class="form-control @error('max_group_size') is-invalid @enderror"
                                   value="{{ old('max_group_size', $package->max_group_size ?? '') }}" placeholder="10">
                            @error('max_group_size') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="difficulty_level" class="form-label">Difficulty Level</label>
                            <select name="difficulty_level" id="difficulty_level" class="form-select @error('difficulty_level') is-invalid @enderror">
                                <option value="">— Select Level —</option>
                                <option value="Easy" {{ (old('difficulty_level', $package->difficulty_level ?? '') == 'Easy') ? 'selected' : '' }}>Easy</option>
                                <option value="Moderate" {{ (old('difficulty_level', $package->difficulty_level ?? '') == 'Moderate') ? 'selected' : '' }}>Moderate</option>
                                <option value="Challenging" {{ (old('difficulty_level', $package->difficulty_level ?? '') == 'Challenging') ? 'selected' : '' }}>Challenging</option>
                            </select>
                            @error('difficulty_level') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="itinerary" class="form-label">Itinerary</label>
                        <textarea name="itinerary" id="itinerary" class="form-control @error('itinerary') is-invalid @enderror"
                                  rows="5" placeholder="Day-by-day itinerary…">{{ old('itinerary', $package->itinerary ?? '') }}</textarea>
                        @error('itinerary') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        <div class="form-text">Describe the day-by-day schedule for this package.</div>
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
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="active" id="active"
                               value="1" {{ (old('active', $package->active ?? 1) == 1) ? 'checked' : '' }}>
                        <label class="form-check-label fw-600" for="active">Active / Visible</label>
                    </div>
                    <div class="form-text mb-4">When active, this package is visible on the website.</div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($package) ? 'Update Package' : 'Create Package' }}
                        </button>
                        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">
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
                    <div id="imagePreviewWrap" class="mb-3 {{ (isset($package) && $package->image) ? '' : 'd-none' }}">
                        <div class="img-preview-wrap" style="width:100%;">
                            <img id="imagePreview"
                                 src="{{ (isset($package) && $package->image) ? asset('storage/' . $package->image) : '' }}"
                                 alt="Preview"
                                 style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);"
                                 onerror="this.onerror=null;this.closest('#imagePreviewWrap').classList.add('d-none');document.getElementById('uploadArea').style.display='block';">
                            <button type="button" class="remove-img" onclick="removeImage()" title="Remove image">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>

                    <div class="upload-area" id="uploadArea"
                         style="{{ (isset($package) && $package->image) ? 'display:none;' : '' }}"
                         onclick="document.getElementById('image').click()">
                        <i class="bi bi-cloud-upload" style="font-size:2rem; color:var(--text-muted);"></i>
                        <p class="mb-1 mt-2 fw-600" style="font-size:.875rem;">Click to upload image</p>
                        <p class="mb-0 text-muted" style="font-size:.75rem;">JPG, PNG, WebP · Max 5MB</p>
                    </div>

                    <input type="file" name="image" id="image" class="d-none @error('image') is-invalid @enderror" accept="image/*">
                    @error('image') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    <div class="form-text mt-2">Recommended: 1200×800px</div>
                </div>
            </div>

            @if(isset($package))
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightning-fill text-warning"></i>
                    Quick Actions
                </div>
                <div class="card-body p-0">
                    <div class="border-bottom p-3">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $package->id }}'), '{{ addslashes($package->name) }}');">
                            <i class="bi bi-trash me-1"></i> Delete Package
                        </button>
                    </div>
                    <div class="p-3">
                        <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-outline-secondary btn-sm w-100" target="_blank">
                            <i class="bi bi-eye me-1"></i> View on Website
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</form>

@if(isset($package))
<!-- Delete form outside the main form to prevent auto-delete -->
<form action="{{ route('admin.packages.destroy', $package) }}" method="POST" id="delete-form-{{ $package->id }}" class="d-none">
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
