@extends('admin.layout')

@section('title', 'Media Library')

@section('breadcrumb')
    <li class="breadcrumb-item active">Media Library</li>
@endsection

@section('styles')
<style>
    .media-card {
        border-radius: var(--radius);
        overflow: hidden;
        border: 1px solid var(--border);
        transition: all .25s cubic-bezier(.4,0,.2,1);
        background: white;
    }

    .media-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }

    .media-card .media-thumb {
        height: 180px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .media-card .media-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s ease;
    }

    .media-card:hover .media-thumb img {
        transform: scale(1.05);
    }

    .media-card .media-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,.5);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        opacity: 0;
        transition: opacity .25s ease;
    }

    .media-card:hover .media-overlay {
        opacity: 1;
    }

    .media-card .media-overlay .btn {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        font-size: .9rem;
        border: 2px solid rgba(255,255,255,.3);
        backdrop-filter: blur(4px);
    }

    .media-card .media-info {
        padding: 12px 14px;
        border-top: 1px solid var(--border);
    }

    .media-card .media-info .media-name {
        font-size: .78rem;
        font-weight: 600;
        color: var(--text-dark);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 4px;
    }

    .media-card .media-info .media-meta {
        font-size: .7rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .media-card .media-check {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 5;
    }

    .media-card .media-check .form-check-input {
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255,255,255,.8);
        background: rgba(255,255,255,.3);
        backdrop-filter: blur(4px);
        cursor: pointer;
    }

    .media-card .media-check .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .upload-drop-zone {
        border: 2px dashed var(--border);
        border-radius: var(--radius);
        padding: 40px;
        text-align: center;
        transition: all .25s;
        background: #fafbfc;
        cursor: pointer;
    }

    .upload-drop-zone:hover, .upload-drop-zone.dragover {
        border-color: var(--primary);
        background: var(--primary-pale);
    }

    .upload-drop-zone i {
        font-size: 2.5rem;
        color: var(--text-muted);
        transition: all .25s;
    }

    .upload-drop-zone:hover i {
        color: var(--primary);
        transform: translateY(-4px);
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1><i class="bi bi-images text-primary me-2"></i>Media Library</h1>
        <p>Upload and manage media files for your website.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="bi bi-cloud-upload me-1"></i> Upload Media
    </button>
</div>

<!-- Media Grid -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-images text-primary"></i>
        Media Gallery
        <span class="ms-auto badge bg-secondary">{{ $media->total() }} files</span>
    </div>

    @if($media->count())
        <div class="card-body">
            <div class="row g-3" id="mediaGrid">
                @foreach($media as $item)
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                        <div class="media-card">
                            <div class="media-thumb">
                                <div class="media-check">
                                    <input class="form-check-input row-checkbox" type="checkbox" value="{{ $item->id }}">
                                </div>
                                @if(str_contains($item->mime_type, 'image'))
                                    <img src="{{ asset('storage/' . $item->file_path) }}"
                                         alt="{{ $item->alt_text }}"
                                         loading="lazy"
                                         onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22180%22><rect fill=%22%23f1f5f9%22 width=%22200%22 height=%22180%22/><text x=%22100%22 y=%2295%22 text-anchor=%22middle%22 fill=%22%2394a3b8%22 font-size=%2214%22>Image Error</text></svg>';">
                                @else
                                    <div class="text-muted text-center">
                                        <i class="bi bi-file-earmark" style="font-size: 2.5rem;"></i>
                                        <p class="mt-1 mb-0" style="font-size:.72rem; text-transform:uppercase; font-weight:600; letter-spacing:.5px;">
                                            {{ strtoupper(pathinfo($item->file_path, PATHINFO_EXTENSION)) }}
                                        </p>
                                    </div>
                                @endif
                                <div class="media-overlay">
                                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                       class="btn btn-light btn-sm" title="View Full Size">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-light btn-sm"
                                            onclick="copyToClipboard('{{ asset('storage/' . $item->file_path) }}')"
                                            title="Copy URL">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.media.destroy', $item) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this file?')" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="media-info">
                                <div class="media-name" title="{{ basename($item->file_path) }}">
                                    {{ basename($item->file_path) }}
                                </div>
                                <div class="media-meta">
                                    <span><i class="bi bi-hdd me-1"></i>{{ round($item->file_size / 1024, 1) }} KB</span>
                                    <span><i class="bi bi-clock me-1"></i>{{ $item->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-images"></i>
            </div>
            <h5>No media files yet</h5>
            <p>Upload your first image or file to get started.</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload me-1"></i> Upload Media
            </button>
        </div>
    @endif
</div>

@if($media->hasPages())
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center flex-wrap gap-1 mt-4">
        {{ $media->links('pagination::bootstrap-5') }}
    </ul>
</nav>
@endif

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none; border-radius:16px; overflow:hidden;">
            <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <div class="modal-header" style="background:linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color:white; border:none; padding:20px 24px;">
                    <h5 class="modal-title fw-700"><i class="bi bi-cloud-upload me-2"></i>Upload Media File</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:24px;">
                    <!-- Upload Drop Zone -->
                    <div class="upload-drop-zone mb-3" id="modalDropZone" onclick="document.getElementById('file').click()">
                        <i class="bi bi-cloud-arrow-up d-block mb-2"></i>
                        <p class="fw-600 mb-1" style="font-size:.9rem;">Drop files here or click to browse</p>
                        <p class="text-muted mb-0" style="font-size:.78rem;">Supports: Images, PDF, Documents · Max 10MB</p>
                    </div>

                    <!-- Preview -->
                    <div id="uploadPreview" class="mb-3 d-none text-center">
                        <img id="uploadPreviewImg" src="" alt="Preview"
                             style="max-height:150px; border-radius:10px; border:2px solid var(--border);">
                        <p id="uploadFileName" class="mt-2 mb-0 fw-600" style="font-size:.82rem;"></p>
                    </div>

                    <input type="file" name="file" id="file" class="d-none" required accept="image/*,.pdf,.doc,.docx">

                    <div class="mb-0">
                        <label for="alt_text" class="form-label">Alt Text (for images)</label>
                        <input type="text" name="alt_text" id="alt_text" class="form-control" placeholder="Describe the image for accessibility…">
                        <div class="form-text">Helps with SEO and accessibility.</div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border); padding:16px 24px;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-upload me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Copy URL to clipboard
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Show brief toast
            const toast = document.createElement('div');
            toast.className = 'alert alert-success position-fixed';
            toast.style.cssText = 'bottom:20px;right:20px;z-index:9999;padding:10px 18px;font-size:.82rem;';
            toast.innerHTML = '<i class="bi bi-check-circle me-1"></i> URL copied to clipboard!';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        });
    }

    // Upload preview
    const fileInput = document.getElementById('file');
    const uploadPreview = document.getElementById('uploadPreview');
    const uploadPreviewImg = document.getElementById('uploadPreviewImg');
    const uploadFileName = document.getElementById('uploadFileName');
    const dropZone = document.getElementById('modalDropZone');

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                uploadFileName.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        uploadPreviewImg.src = e.target.result;
                        uploadPreviewImg.style.display = 'inline-block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    uploadPreviewImg.style.display = 'none';
                }
                uploadPreview.classList.remove('d-none');
                dropZone.style.display = 'none';
            }
        });
    }

    // Drag & drop for modal
    if (dropZone) {
        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    }
</script>
@endsection
