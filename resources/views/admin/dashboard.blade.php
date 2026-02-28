@extends('admin.layout')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Overview</li>
@endsection

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1>Welcome back, {{ Auth::user()->name }} 👋</h1>
        <p>Here's what's happening with your safari website today.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Destination
        </a>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-outline-primary">
            <i class="bi bi-plus-lg me-1"></i> New Package
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card green">
            <div class="stat-icon green">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Destinations</div>
                <div class="stat-value">{{ $stats['total_destinations'] }}</div>
                <div class="stat-sub">
                    <span class="text-success fw-600"><i class="bi bi-circle-fill" style="font-size:.4rem;vertical-align:middle;"></i> {{ $stats['active_destinations'] }} active</span>
                    &nbsp;·&nbsp; {{ $stats['total_destinations'] - $stats['active_destinations'] }} inactive
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card blue">
            <div class="stat-icon blue">
                <i class="bi bi-suitcase-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Packages</div>
                <div class="stat-value">{{ $stats['total_packages'] }}</div>
                <div class="stat-sub">
                    <span class="text-success fw-600"><i class="bi bi-circle-fill" style="font-size:.4rem;vertical-align:middle;"></i> {{ $stats['active_packages'] }} active</span>
                    &nbsp;·&nbsp; {{ $stats['total_packages'] - $stats['active_packages'] }} inactive
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card amber">
            <div class="stat-icon amber">
                <i class="bi bi-file-richtext-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Blog Posts</div>
                <div class="stat-value">{{ $stats['total_posts'] }}</div>
                <div class="stat-sub">
                    <span class="text-success fw-600"><i class="bi bi-circle-fill" style="font-size:.4rem;vertical-align:middle;"></i> {{ $stats['published_posts'] }} published</span>
                    &nbsp;·&nbsp; {{ $stats['total_posts'] - $stats['published_posts'] }} drafts
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card purple">
            <div class="stat-icon purple">
                <i class="bi bi-images"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Media Files</div>
                <div class="stat-value">{{ \App\Models\Media::count() }}</div>
                <div class="stat-sub">
                    <a href="{{ route('admin.media.index') }}" class="text-primary fw-600" style="text-decoration:none;">
                        Manage library <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Overview Chart -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart-fill text-primary"></i>
                <span>Content Overview</span>
                <span class="ms-auto badge bg-secondary">
                    @php
                        $totalContent = $stats['total_destinations'] + $stats['total_packages'] + $stats['total_posts'];
                    @endphp
                    {{ $totalContent }} total items
                </span>
            </div>
            <div class="card-body">
                @php
                    $activeContent = $stats['active_destinations'] + $stats['active_packages'] + $stats['published_posts'];
                    $pct = $totalContent > 0 ? round(($activeContent / $totalContent) * 100) : 0;
                @endphp

                <!-- Visual Chart Bars -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="text-center mb-3">
                            <div style="position:relative; width:100px; height:100px; margin:0 auto;">
                                <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform:rotate(-90deg);">
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                          fill="none" stroke="#e2e8f0" stroke-width="3"/>
                                    @php $dp = $stats['total_destinations'] > 0 ? round(($stats['active_destinations']/$stats['total_destinations'])*100) : 0; @endphp
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                          fill="none" stroke="#16a34a" stroke-width="3"
                                          stroke-dasharray="{{ $dp }}, 100" stroke-linecap="round"/>
                                </svg>
                                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                                    <span class="fw-700" style="font-size:1.1rem;">{{ $dp }}%</span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="fw-600" style="font-size:.82rem;">Destinations</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $stats['active_destinations'] }}/{{ $stats['total_destinations'] }} active</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center mb-3">
                            <div style="position:relative; width:100px; height:100px; margin:0 auto;">
                                <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform:rotate(-90deg);">
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                          fill="none" stroke="#e2e8f0" stroke-width="3"/>
                                    @php $pp = $stats['total_packages'] > 0 ? round(($stats['active_packages']/$stats['total_packages'])*100) : 0; @endphp
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                          fill="none" stroke="#3b82f6" stroke-width="3"
                                          stroke-dasharray="{{ $pp }}, 100" stroke-linecap="round"/>
                                </svg>
                                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                                    <span class="fw-700" style="font-size:1.1rem;">{{ $pp }}%</span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="fw-600" style="font-size:.82rem;">Packages</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $stats['active_packages'] }}/{{ $stats['total_packages'] }} active</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center mb-3">
                            <div style="position:relative; width:100px; height:100px; margin:0 auto;">
                                <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform:rotate(-90deg);">
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                          fill="none" stroke="#e2e8f0" stroke-width="3"/>
                                    @php $bp = $stats['total_posts'] > 0 ? round(($stats['published_posts']/$stats['total_posts'])*100) : 0; @endphp
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                          fill="none" stroke="#f59e0b" stroke-width="3"
                                          stroke-dasharray="{{ $bp }}, 100" stroke-linecap="round"/>
                                </svg>
                                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                                    <span class="fw-700" style="font-size:1.1rem;">{{ $bp }}%</span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="fw-600" style="font-size:.82rem;">Blog Posts</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $stats['published_posts'] }}/{{ $stats['total_posts'] }} published</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Bars -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="fw-600"><i class="bi bi-circle-fill text-success" style="font-size:.45rem;vertical-align:middle;"></i> Destinations</small>
                        <small class="text-muted">{{ $stats['active_destinations'] }}/{{ $stats['total_destinations'] }}</small>
                    </div>
                    <div class="progress" style="height:8px; border-radius:4px; background:#f1f5f9;">
                        <div class="progress-bar" style="width:{{ $dp }}%; border-radius:4px; background:linear-gradient(90deg,#16a34a,#22c55e);"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="fw-600"><i class="bi bi-circle-fill text-primary" style="font-size:.45rem;vertical-align:middle;"></i> Packages</small>
                        <small class="text-muted">{{ $stats['active_packages'] }}/{{ $stats['total_packages'] }}</small>
                    </div>
                    <div class="progress" style="height:8px; border-radius:4px; background:#f1f5f9;">
                        <div class="progress-bar" style="width:{{ $pp }}%; border-radius:4px; background:linear-gradient(90deg,#2563eb,#3b82f6);"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="fw-600"><i class="bi bi-circle-fill" style="font-size:.45rem;vertical-align:middle;color:#f59e0b;"></i> Blog Posts</small>
                        <small class="text-muted">{{ $stats['published_posts'] }}/{{ $stats['total_posts'] }}</small>
                    </div>
                    <div class="progress" style="height:8px; border-radius:4px; background:#f1f5f9;">
                        <div class="progress-bar" style="width:{{ $bp }}%; border-radius:4px; background:linear-gradient(90deg,#d97706,#f59e0b);"></div>
                    </div>
                </div>

                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-600" style="font-size:.875rem;">Overall Active Rate</span>
                    <span class="badge bg-success" style="font-size:.85rem; padding:6px 14px;">{{ $pct }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-lightning-fill text-warning"></i>
                Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.destinations.create') }}" class="btn btn-outline-primary text-start d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:#dcfce7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-geo-alt text-success"></i>
                        </div>
                        <span>Add New Destination</span>
                    </a>
                    <a href="{{ route('admin.packages.create') }}" class="btn btn-outline-primary text-start d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:#dbeafe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-suitcase text-primary"></i>
                        </div>
                        <span>Add New Package</span>
                    </a>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-primary text-start d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-pencil-square" style="color:#d97706;"></i>
                        </div>
                        <span>Write Blog Post</span>
                    </a>
                    <a href="{{ route('admin.media.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:#ede9fe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-cloud-upload" style="color:#7c3aed;"></i>
                        </div>
                        <span>Upload Media</span>
                    </a>
                    <a href="{{ route('admin.seo.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:#ffe4e6;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-graph-up-arrow" style="color:#e11d48;"></i>
                        </div>
                        <span>SEO Settings</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row g-4 mb-4">
    <!-- Recent Destinations -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header primary">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Recent Destinations</span>
                <a href="{{ route('admin.destinations.index') }}" class="ms-auto btn btn-sm"
                   style="background:rgba(255,255,255,.15); color:white; border:none; font-size:.75rem; border-radius:6px;">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentDestinations as $destination)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom"
                         style="border-color:#f1f5f9 !important; transition: background .2s;">
                        @if($destination->image)
                            <img src="{{ asset('storage/' . $destination->image) }}"
                                 alt="{{ $destination->name }}"
                                 class="table-img"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22><rect fill=%22%23eaf6ee%22 width=%2248%22 height=%2248%22 rx=%2210%22/><text x=%2224%22 y=%2228%22 text-anchor=%22middle%22 fill=%22%231a7a3c%22 font-size=%2216%22>🌍</text></svg>';">
                        @else
                            <div class="table-img-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <a href="{{ route('admin.destinations.edit', $destination) }}"
                               class="fw-600 text-dark text-decoration-none d-block text-truncate"
                               style="font-size:.875rem;">
                                {{ $destination->name }}
                            </a>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $destination->updated_at->diffForHumans() }}
                            </small>
                        </div>
                        <span class="badge bg-{{ $destination->active ? 'success' : 'secondary' }} flex-shrink-0">
                            {{ $destination->active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state py-5">
                        <div class="empty-state-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5>No destinations yet</h5>
                        <p>Start by adding your first destination.</p>
                        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add Destination
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Blog Posts -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header primary">
                <i class="bi bi-file-richtext-fill"></i>
                <span>Recent Blog Posts</span>
                <a href="{{ route('admin.posts.index') }}" class="ms-auto btn btn-sm"
                   style="background:rgba(255,255,255,.15); color:white; border:none; font-size:.75rem; border-radius:6px;">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentPosts as $post)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom"
                         style="border-color:#f1f5f9 !important;">
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}"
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
                        <div class="flex-grow-1 min-w-0">
                            <a href="{{ route('admin.posts.edit', $post) }}"
                               class="fw-600 text-dark text-decoration-none d-block text-truncate"
                               style="font-size:.875rem;">
                                {{ $post->title }}
                            </a>
                            <small class="text-muted">
                                @if($post->published && $post->published_at)
                                    <i class="bi bi-calendar3 me-1"></i>{{ $post->published_at->diffForHumans() }}
                                @else
                                    <i class="bi bi-pencil me-1"></i>Draft
                                @endif
                            </small>
                        </div>
                        <span class="badge bg-{{ $post->published ? 'success' : 'warning' }} flex-shrink-0">
                            {{ $post->published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state py-5">
                        <div class="empty-state-icon">
                            <i class="bi bi-file-richtext"></i>
                        </div>
                        <h5>No posts yet</h5>
                        <p>Start writing your first blog post.</p>
                        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Write Post
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Recent Packages & Tips -->
<div class="row g-4">
    <!-- Recent Packages -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header primary">
                <i class="bi bi-suitcase-fill"></i>
                <span>Recent Packages</span>
                <a href="{{ route('admin.packages.index') }}" class="ms-auto btn btn-sm"
                   style="background:rgba(255,255,255,.15); color:white; border:none; font-size:.75rem; border-radius:6px;">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentPackages as $package)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom"
                         style="border-color:#f1f5f9 !important;">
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
                        <div class="flex-grow-1 min-w-0">
                            <a href="{{ route('admin.packages.edit', $package) }}"
                               class="fw-600 text-dark text-decoration-none d-block text-truncate"
                               style="font-size:.875rem;">
                                {{ $package->name }}
                            </a>
                            <small class="text-muted">
                                @if($package->price)
                                    <i class="bi bi-currency-dollar me-1"></i>${{ number_format($package->price) }}
                                @endif
                                @if($package->duration_days)
                                    &nbsp;·&nbsp; <i class="bi bi-clock me-1"></i>{{ $package->duration_days }} days
                                @endif
                            </small>
                        </div>
                        <span class="badge bg-{{ $package->active ? 'success' : 'secondary' }} flex-shrink-0">
                            {{ $package->active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state py-5">
                        <div class="empty-state-icon">
                            <i class="bi bi-suitcase"></i>
                        </div>
                        <h5>No packages yet</h5>
                        <p>Start by adding your first safari package.</p>
                        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add Package
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tips -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightbulb-fill text-warning"></i>
                Pro Tips
            </div>
            <div class="card-body p-0">
                @php
                    $tips = [
                        ['icon' => 'bi-image', 'color' => '#3b82f6', 'text' => 'Use high-quality images (1200×800px) for best results on all devices.'],
                        ['icon' => 'bi-search', 'color' => '#8b5cf6', 'text' => 'Keep meta titles under 60 characters for better SEO ranking.'],
                        ['icon' => 'bi-tags', 'color' => '#f59e0b', 'text' => 'Assign categories to organize your content effectively.'],
                        ['icon' => 'bi-pencil-square', 'color' => '#10b981', 'text' => 'Publish blog posts regularly to boost organic traffic.'],
                        ['icon' => 'bi-phone', 'color' => '#ef4444', 'text' => 'Preview your site on mobile after making updates.'],
                    ];
                @endphp
                @foreach($tips as $tip)
                    <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom"
                         style="border-color:#f1f5f9 !important;">
                        <div style="width:34px; height:34px; border-radius:8px; background:{{ $tip['color'] }}12;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi {{ $tip['icon'] }}" style="color:{{ $tip['color'] }}; font-size:.9rem;"></i>
                        </div>
                        <p class="mb-0" style="font-size:.82rem; color:var(--text-muted); line-height:1.5;">
                            {{ $tip['text'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection
