@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="page-title">SEO Settings</h1>
            <p class="page-subtitle">Configure SEO meta tags and site-wide SEO settings</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.seo.update') }}" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <!-- Homepage Settings -->
                <div class="card mb-4">
                    <div class="card-header primary">
                        <i class="bi bi-house-door"></i> Homepage SEO
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="homepage_title" class="form-label">Page Title</label>
                            <input type="text" name="homepage_title" id="homepage_title" class="form-control" 
                                   value="{{ old('homepage_title', $seoSettings->homepage_title ?? 'BEST Safari Tanzania - Unforgettable African Adventure') }}">
                            <small class="text-muted">55-60 characters recommended</small>
                        </div>

                        <div class="mb-3">
                            <label for="homepage_description" class="form-label">Meta Description</label>
                            <textarea name="homepage_description" id="homepage_description" class="form-control" rows="2">{{ old('homepage_description', $seoSettings->homepage_description ?? '') }}</textarea>
                            <small class="text-muted">150-160 characters recommended</small>
                        </div>

                        <div class="mb-3">
                            <label for="homepage_keywords" class="form-label">Keywords</label>
                            <input type="text" name="homepage_keywords" id="homepage_keywords" class="form-control" 
                                   value="{{ old('homepage_keywords', $seoSettings->homepage_keywords ?? '') }}"
                                   placeholder="safari, tanzania, tours, wildlife, adventure">
                        </div>
                    </div>
                </div>

                <!-- Destinations Settings -->
                <div class="card mb-4">
                    <div class="card-header primary">
                        <i class="bi bi-geo-alt"></i> Destinations Page SEO
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="destinations_title" class="form-label">Page Title</label>
                            <input type="text" name="destinations_title" id="destinations_title" class="form-control" 
                                   value="{{ old('destinations_title', $seoSettings->destinations_title ?? 'Safari Destinations in Tanzania') }}">
                        </div>

                        <div class="mb-3">
                            <label for="destinations_description" class="form-label">Meta Description</label>
                            <textarea name="destinations_description" id="destinations_description" class="form-control" rows="2">{{ old('destinations_description', $seoSettings->destinations_description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Packages Settings -->
                <div class="card mb-4">
                    <div class="card-header primary">
                        <i class="bi bi-suitcase"></i> Packages Page SEO
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="packages_title" class="form-label">Page Title</label>
                            <input type="text" name="packages_title" id="packages_title" class="form-control" 
                                   value="{{ old('packages_title', $seoSettings->packages_title ?? 'Safari Tour Packages') }}">
                        </div>

                        <div class="mb-3">
                            <label for="packages_description" class="form-label">Meta Description</label>
                            <textarea name="packages_description" id="packages_description" class="form-control" rows="2">{{ old('packages_description', $seoSettings->packages_description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Blog Settings -->
                <div class="card mb-4">
                    <div class="card-header primary">
                        <i class="bi bi-pencil-square"></i> Blog Page SEO
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="blog_title" class="form-label">Page Title</label>
                            <input type="text" name="blog_title" id="blog_title" class="form-control" 
                                   value="{{ old('blog_title', $seoSettings->blog_title ?? 'Safari Blog - Travel Tips & Guides') }}">
                        </div>

                        <div class="mb-3">
                            <label for="blog_description" class="form-label">Meta Description</label>
                            <textarea name="blog_description" id="blog_description" class="form-control" rows="2">{{ old('blog_description', $seoSettings->blog_description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Global Settings -->
                <div class="card mb-4">
                    <div class="card-header primary">
                        <i class="bi bi-gear"></i> Global Settings
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="site_name" class="form-label">Site Name</label>
                            <input type="text" name="site_name" id="site_name" class="form-control" 
                                   value="{{ old('site_name', $seoSettings->site_name ?? 'BEST Safari Tanzania') }}">
                        </div>

                        <div class="mb-3">
                            <label for="robots_index" class="form-label">Search Engines</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="robots_index" id="robots_index" 
                                       value="1" {{ (old('robots_index', $seoSettings->robots_index ?? 1) == 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="robots_index">
                                    Allow search engines to index this site
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="robots_follow" class="form-label">Link Following</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="robots_follow" id="robots_follow" 
                                       value="1" {{ (old('robots_follow', $seoSettings->robots_follow ?? 1) == 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="robots_follow">
                                    Allow search engines to follow links
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Copy Notice -->
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-lightbulb"></i> SEO Tips</h6>
                        <ul class="small mb-0">
                            <li>Title: 50-60 characters</li>
                            <li>Meta: 150-160 characters</li>
                            <li>Use target keywords</li>
                            <li>Keep it unique per page</li>
                            <li>Include location names</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save SEO Settings
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
