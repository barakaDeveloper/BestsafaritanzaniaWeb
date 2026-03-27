@extends('admin.layout')

<?php
/** @var \App\Models\Destination $destination */
/** @var \Illuminate\Database\Eloquent\Collection $categories */
?>

@section('title', 'Edit: ' . $destination->name)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.destinations.index') }}">Destinations</a>
    </li>
    <li class="breadcrumb-item active">{{ Str::limit($destination->name, 30) }}</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Destination</h1>
        <p>{{ $destination->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('destinations.show', $destination->slug) }}" target="_blank"
           class="btn btn-outline-secondary">
            <i class="bi bi-eye me-1"></i> View Live
        </a>
        <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data" id="destinationForm">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <!-- Main Form -->
        <div class="col-lg-8">

            <!-- Basic Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle text-primary"></i>
                    Basic Information
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="name">Destination Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name"
                                   value="{{ old('name', $destination->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="category_id">Category</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id">
                                <option value="">— Select Category —</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $destination->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="subtitle">Subtitle / Tagline</label>
                            <input type="text" class="form-control @error('subtitle') is-invalid @enderror"
                                   id="subtitle" name="subtitle" value="{{ old('subtitle', $destination->subtitle) }}"
                                   placeholder="e.g. Tanzania's Scenic Gem | Wildlife & Mountain Views">
                            @error('subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="excerpt">Short Excerpt</label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                      id="excerpt" name="excerpt" rows="2" maxlength="500"
                                      placeholder="A brief one-line description shown in listings…">{{ old('excerpt', $destination->excerpt) }}</textarea>
                            @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Shown in destination cards and search results (<span id="excerptCount">{{ strlen($destination->excerpt ?? '') }}</span>/500 chars).</div>
                            <div id="excerptError" class="text-danger" style="font-size: 0.875rem; display: none;">Character limit exceeded! Maximum 500 characters allowed.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Full Description <span class="text-danger">*</span></label>
                            <textarea class="form-control rich-editor @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="6" required
                                      placeholder="Detailed description of the destination…">{{ old('description', $destination->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="location">Location</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                   id="location" name="location" value="{{ old('location', $destination->location) }}"
                                   placeholder="e.g. Arusha (Start & End)">
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="price_min">Min Price ($)</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('price_min') is-invalid @enderror"
                                   id="price_min" name="price_min" value="{{ old('price_min', $destination->price_min) }}"
                                   placeholder="800">
                            @error('price_min') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="price_max">Max Price ($)</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('price_max') is-invalid @enderror"
                                   id="price_max" name="price_max" value="{{ old('price_max', $destination->price_max) }}"
                                   placeholder="3500">
                            @error('price_max') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="camping_available" name="camping_available"
                                       {{ old('camping_available', $destination->camping_available) ? 'checked' : '' }}>
                                <label class="form-check-label" for="camping_available">
                                    <i class="fas fa-campground text-success me-1"></i> Camping Available
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="lodges_available" name="lodges_available"
                                       {{ old('lodges_available', $destination->lodges_available) ? 'checked' : '' }}>
                                <label class="form-check-label" for="lodges_available">
                                    <i class="fas fa-hotel text-success me-1"></i> Lodges Available
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overview Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-eye text-primary"></i> Overview Section
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="overview_intro">Overview Introduction</label>
                            <textarea class="form-control rich-editor @error('overview_intro') is-invalid @enderror"
                                      id="overview_intro" name="overview_intro" rows="4"
                                      placeholder="Opening paragraph for the overview section…">{{ old('overview_intro', $destination->overview_intro) }}</textarea>
                            @error('overview_intro') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="overview">Full Overview Content</label>
                            <textarea class="form-control rich-editor @error('overview') is-invalid @enderror"
                                      id="overview" name="overview" rows="6"
                                      placeholder="Complete overview content with paragraphs…">{{ old('overview', $destination->overview) }}</textarea>
                            @error('overview') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Key Highlights</label>
                            <div id="highlights-container">
                                @php
                                $highlights = old('overview_highlights', $destination->overview_highlights ?? ['']);
                                if (empty($highlights)) $highlights = [''];
                                @endphp
                                @foreach($highlights as $index => $highlight)
                                <div class="input-group mb-2 highlight-item">
                                    <span class="input-group-text"><i class="fas fa-star text-warning"></i></span>
                                    <input type="text" class="form-control" name="overview_highlights[]"
                                           value="{{ $highlight }}" placeholder="e.g. Over 400 bird species">
                                    @if($index > 0 || count($highlights) > 1)
                                    <button type="button" class="btn btn-outline-danger remove-highlight">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="add-highlight">
                                <i class="bi bi-plus-lg me-1"></i> Add Highlight
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Overview Image</label>
                            @if($destination->overview_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $destination->overview_image) }}" 
                                     alt="Overview" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                            @endif
                            <input type="file" class="form-control @error('overview_image') is-invalid @enderror"
                                   id="overview_image" name="overview_image" accept="image/*">
                            @error('overview_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Things To Do Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-list-check text-primary"></i> Things To Do Section
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="things_intro">Section Introduction</label>
                            <textarea class="form-control @error('things_intro') is-invalid @enderror"
                                      id="things_intro" name="things_intro" rows="2"
                                      placeholder="Brief introduction to activities…">{{ old('things_intro', $destination->things_intro) }}</textarea>
                            @error('things_intro') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Activities List</label>
                            
                            <div id="activities-container">
                                @php
                                $activities = old('activities_list', $destination->activities_list ?? []);
                                if (empty($activities)) $activities = [['icon' => 'fas fa-car', 'title' => '', 'description' => '']];
                                @endphp
                                @foreach($activities as $index => $activity)
                                <div class="activity-item card mb-3" data-index="{{ $index }}">
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                <label class="form-label small">Icon Class</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="activities_list[{{ $index }}][icon]"
                                                       value="{{ $activity['icon'] ?? 'fas fa-car' }}"
                                                       placeholder="fas fa-car">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small">Activity Title</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="activities_list[{{ $index }}][title]"
                                                       value="{{ $activity['title'] ?? '' }}"
                                                       placeholder="e.g. Game Drives">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small">Description</label>
                                                <textarea class="form-control form-control-sm" rows="2"
                                                          name="activities_list[{{ $index }}][description]"
                                                          placeholder="Describe the activity…">{{ $activity['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-activity">
                                            <i class="bi bi-trash me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary" id="add-activity">
                                <i class="bi bi-plus-lg me-1"></i> Add Activity
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="things">Legacy Content (Fallback)</label>
                            <textarea class="form-control rich-editor @error('things') is-invalid @enderror"
                                      id="things" name="things" rows="4"
                                      placeholder="Used if structured activities are empty…">{{ old('things', $destination->things) }}</textarea>
                            @error('things') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- How To Get There Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-geo-alt text-primary"></i> How To Get There Section
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="get_there_intro">Section Introduction</label>
                            <textarea class="form-control @error('get_there_intro') is-invalid @enderror"
                                      id="get_there_intro" name="get_there_intro" rows="2"
                                      placeholder="Brief introduction to transportation options…">{{ old('get_there_intro', $destination->get_there_intro) }}</textarea>
                            @error('get_there_intro') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Transportation Options</label>
                            
                            <div id="transportation-container">
                                @php
                                $transport = old('transportation_options', $destination->transportation_options ?? []);
                                if (empty($transport)) $transport = [['icon' => 'fas fa-car', 'title' => '', 'description' => '']];
                                @endphp
                                @foreach($transport as $index => $option)
                                <div class="transport-item card mb-3" data-index="{{ $index }}">
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                <label class="form-label small">Icon Class</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="transportation_options[{{ $index }}][icon]"
                                                       value="{{ $option['icon'] ?? 'fas fa-car' }}"
                                                       placeholder="fas fa-car">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small">Option Title</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="transportation_options[{{ $index }}][title]"
                                                       value="{{ $option['title'] ?? '' }}"
                                                       placeholder="e.g. Road Transfers">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small">Description</label>
                                                <textarea class="form-control form-control-sm" rows="2"
                                                          name="transportation_options[{{ $index }}][description]"
                                                          placeholder="Describe the transportation option…">{{ $option['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-transport">
                                            <i class="bi bi-trash me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary" id="add-transport">
                                <i class="bi bi-plus-lg me-1"></i> Add Transportation Option
                            </button>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="map_coordinates">Map Coordinates</label>
                            <input type="text" class="form-control @error('map_coordinates') is-invalid @enderror"
                                   id="map_coordinates" name="map_coordinates" value="{{ old('map_coordinates', $destination->map_coordinates) }}"
                                   placeholder="-3.366667, 36.683333">
                            @error('map_coordinates') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Format: Latitude, Longitude</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="map_zoom">Map Zoom Level</label>
                            <input type="number" min="1" max="20" class="form-control @error('map_zoom') is-invalid @enderror"
                                   id="map_zoom" name="map_zoom" value="{{ old('map_zoom', $destination->map_zoom ?? '10') }}">
                            @error('map_zoom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="get_there">Legacy Content (Fallback)</label>
                            <textarea class="form-control rich-editor @error('get_there') is-invalid @enderror"
                                      id="get_there" name="get_there" rows="3"
                                      placeholder="Used if structured options are empty…">{{ old('get_there', $destination->get_there) }}</textarea>
                            @error('get_there') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Where To Stay Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-building text-primary"></i> Where To Stay Section
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="stay_intro">Section Introduction</label>
                            <textarea class="form-control @error('stay_intro') is-invalid @enderror"
                                      id="stay_intro" name="stay_intro" rows="2"
                                      placeholder="Brief introduction to accommodations…">{{ old('stay_intro', $destination->stay_intro) }}</textarea>
                            @error('stay_intro') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Accommodations</label>
                            
                            <div id="accommodations-container">
                                @php
                                $accommodations = old('accommodations', $destination->accommodations ?? []);
                                if (empty($accommodations)) $accommodations = [['icon' => 'fas fa-campground', 'title' => '', 'description' => '', 'type' => '']];
                                @endphp
                                @foreach($accommodations as $index => $acc)
                                <div class="accommodation-item card mb-3" data-index="{{ $index }}">
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <label class="form-label small">Icon</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="accommodations[{{ $index }}][icon]"
                                                       value="{{ $acc['icon'] ?? 'fas fa-campground' }}"
                                                       placeholder="fas fa-campground">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Name</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="accommodations[{{ $index }}][title]"
                                                       value="{{ $acc['title'] ?? '' }}"
                                                       placeholder="e.g. Camping Under the Stars">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Type</label>
                                                <select class="form-select form-select-sm"
                                                        name="accommodations[{{ $index }}][type]">
                                                    <option value="">Select…</option>
                                                    <option value="camping" {{ ($acc['type'] ?? '') == 'camping' ? 'selected' : '' }}>Camping</option>
                                                    <option value="lodge" {{ ($acc['type'] ?? '') == 'lodge' ? 'selected' : '' }}>Lodge</option>
                                                    <option value="hotel" {{ ($acc['type'] ?? '') == 'hotel' ? 'selected' : '' }}>Hotel</option>
                                                    <option value="tented" {{ ($acc['type'] ?? '') == 'tented' ? 'selected' : '' }}>Tented Camp</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small">Description</label>
                                                <textarea class="form-control form-control-sm" rows="2"
                                                          name="accommodations[{{ $index }}][description]"
                                                          placeholder="Describe the accommodation…">{{ $acc['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-accommodation">
                                            <i class="bi bi-trash me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary" id="add-accommodation">
                                <i class="bi bi-plus-lg me-1"></i> Add Accommodation
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="stay">Legacy Content (Fallback)</label>
                            <textarea class="form-control rich-editor @error('stay') is-invalid @enderror"
                                      id="stay" name="stay" rows="3"
                                      placeholder="Used if structured accommodations are empty…">{{ old('stay', $destination->stay) }}</textarea>
                            @error('stay') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Time to Visit Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar-event text-primary"></i> Best Time to Visit Section
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="best_time_intro">Section Introduction</label>
                            <textarea class="form-control @error('best_time_intro') is-invalid @enderror"
                                      id="best_time_intro" name="best_time_intro" rows="2"
                                      placeholder="General advice about when to visit…">{{ old('best_time_intro', $destination->best_time_intro) }}</textarea>
                            @error('best_time_intro') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Seasonal Information</label>
                            
                            <div id="seasonal-container">
                                @php
                                $seasons = old('seasonal_info', $destination->seasonal_info ?? []);
                                if (empty($seasons)) $seasons = [['icon' => 'fas fa-sun', 'season' => '', 'months' => '', 'description' => '']];
                                @endphp
                                @foreach($seasons as $index => $season)
                                <div class="seasonal-item card mb-3" data-index="{{ $index }}">
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <label class="form-label small">Icon</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="seasonal_info[{{ $index }}][icon]"
                                                       value="{{ $season['icon'] ?? 'fas fa-sun' }}"
                                                       placeholder="fas fa-sun">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Season</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="seasonal_info[{{ $index }}][season]"
                                                       value="{{ $season['season'] ?? '' }}"
                                                       placeholder="e.g. Dry Season">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Months</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="seasonal_info[{{ $index }}][months]"
                                                       value="{{ $season['months'] ?? '' }}"
                                                       placeholder="Jun - Oct">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small">Description</label>
                                                <textarea class="form-control form-control-sm" rows="2"
                                                          name="seasonal_info[{{ $index }}][description]"
                                                          placeholder="What to expect during this season…">{{ $season['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-seasonal">
                                            <i class="bi bi-trash me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary" id="add-seasonal">
                                <i class="bi bi-plus-lg me-1"></i> Add Season
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="best_time">Legacy Content (Fallback)</label>
                            <textarea class="form-control rich-editor @error('best_time') is-invalid @enderror"
                                      id="best_time" name="best_time" rows="3"
                                      placeholder="Used if structured seasonal info is empty…">{{ old('best_time', $destination->best_time) }}</textarea>
                            @error('best_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-graph-up-arrow text-primary"></i>
                    SEO Settings
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="meta_title">Meta Title</label>
                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                   id="meta_title" name="meta_title"
                                   value="{{ old('meta_title', $destination->meta_title) }}" maxlength="255"
                                   placeholder="SEO page title…">
                            @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Recommended: 50–60 characters. <span id="metaTitleCount">{{ strlen($destination->meta_title ?? '') }}</span>/60</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="meta_description">Meta Description</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror"
                                      id="meta_description" name="meta_description" rows="3"
                                      maxlength="500" placeholder="SEO description…">{{ old('meta_description', $destination->meta_description) }}</textarea>
                            @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Recommended: 150–160 characters. <span id="metaDescCount">{{ strlen($destination->meta_description ?? '') }}</span>/160</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="meta_keywords">Meta Keywords</label>
                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror"
                                   id="meta_keywords" name="meta_keywords"
                                   value="{{ old('meta_keywords', $destination->meta_keywords) }}"
                                   placeholder="safari, tanzania, wildlife, serengeti">
                            @error('meta_keywords') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="canonical_url">Canonical URL (Optional)</label>
                            <input type="url" class="form-control @error('canonical_url') is-invalid @enderror"
                                   id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $destination->canonical_url) }}"
                                   placeholder="https://example.com/custom-url">
                            @error('canonical_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Open Graph Image (Social Sharing)</label>
                            @if($destination->og_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $destination->og_image) }}" 
                                     alt="OG Image" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                            @endif
                            <input type="file" class="form-control @error('og_image') is-invalid @enderror"
                                   id="og_image" name="og_image" accept="image/*">
                            @error('og_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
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
                        <input class="form-check-input" type="checkbox" id="active" name="active"
                               {{ old('active', $destination->active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-600" for="active">Active / Visible</label>
                    </div>
                    <div class="form-text mb-4">When active, this destination is visible on the website.</div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Update Destination
                        </button>
                        <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">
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
                    <div id="imagePreviewWrap" class="mb-3 {{ $destination->image ? '' : 'd-none' }}">
                        <div class="img-preview-wrap" style="width:100%;">
                            <img id="imagePreview"
                                 src="{{ $destination->image ? asset('storage/' . $destination->image) : '' }}"
                                 alt="Preview"
                                 style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);">
                            <button type="button" class="remove-img" onclick="removeImage()" title="Remove image">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>

                    <div class="upload-area" id="uploadArea"
                         style="{{ $destination->image ? 'display:none;' : '' }}"
                         onclick="document.getElementById('image').click()">
                        <i class="bi bi-cloud-upload" style="font-size:2rem; color:var(--text-muted);"></i>
                        <p class="mb-1 mt-2 fw-600" style="font-size:.875rem;">Click to upload image</p>
                        <p class="mb-0 text-muted" style="font-size:.75rem;">JPG, PNG, WebP · Max 5MB</p>
                    </div>

                    <input type="file" class="d-none @error('image') is-invalid @enderror"
                           id="image" name="image" accept="image/*">
                    @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    <div class="form-text mt-2">Main destination image. Recommended: 1200×800px</div>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-image text-primary"></i>
                    Hero Background Image
                </div>
                <div class="card-body">
                    <div id="heroImagePreviewWrap" class="mb-3 {{ $destination->hero_image ? '' : 'd-none' }}">
                        <div class="img-preview-wrap" style="width:100%;">
                            <img id="heroImagePreview"
                                 src="{{ $destination->hero_image ? asset('storage/' . $destination->hero_image) : '' }}"
                                 alt="Hero Preview"
                                 style="width:100%; max-height:150px; object-fit:cover; border-radius:8px;">
                            <button type="button" class="remove-img" onclick="removeHeroImage()" title="Remove image">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>

                    <div class="upload-area upload-area-sm" id="heroUploadArea"
                         style="{{ $destination->hero_image ? 'display:none;' : '' }}"
                         onclick="document.getElementById('hero_image').click()">
                        <i class="bi bi-image" style="font-size:1.5rem; color:var(--text-muted);"></i>
                        <p class="mb-0 mt-1" style="font-size:.75rem;">Upload Hero Image</p>
                    </div>

                    <input type="file" class="d-none @error('hero_image') is-invalid @enderror"
                           id="hero_image" name="hero_image" accept="image/*">
                    @error('hero_image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    <div class="form-text mt-2">Background for hero section. Recommended: 1920×600px</div>
                </div>
            </div>

            <!-- Gallery -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-images text-primary"></i>
                    Gallery Images
                </div>
                <div class="card-body">
                    @if($destination->gallery && count($destination->gallery) > 0)
                    <div class="mb-3">
                        <p class="small text-muted mb-2">Current gallery:</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($destination->gallery as $img)
                            <img src="{{ asset('storage/' . $img) }}" alt="Gallery" 
                                 class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <input type="file" class="form-control @error('gallery') is-invalid @enderror"
                           id="gallery" name="gallery[]" accept="image/*" multiple>
                    @error('gallery') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    <div class="form-text mt-2">Select multiple images. This will replace existing gallery.</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-lightning-fill text-warning"></i>
                    Quick Actions
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-outline-primary btn-sm" target="_blank">
                            <i class="bi bi-eye me-1"></i> View on Website
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm"
                                onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $destination->id }}'), '{{ addslashes($destination->name) }}');">
                            <i class="bi bi-trash me-1"></i> Delete Destination
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tips -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightbulb-fill text-warning"></i>
                    Content Tips
                </div>
                <div class="card-body p-0">
                    @foreach([
                        'Use descriptive, keyword-rich destination names.',
                        'Keep meta title under 60 characters.',
                        'Meta description should be 150–160 characters.',
                        'High-quality images improve engagement.',
                        'Structure content with clear headings.',
                        'Use Font Awesome icons (fas fa-*).',
                    ] as $tip)
                        <div class="d-flex align-items-start gap-2 px-4 py-3 border-bottom"
                             style="border-color:#f1f5f9 !important; font-size:.8rem; color:var(--text-muted);">
                            <i class="bi bi-check-circle-fill text-success mt-1" style="flex-shrink:0;"></i>
                            {{ $tip }}
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</form>

<!-- Delete form outside the main form -->
<form action="{{ route('admin.destinations.destroy', $destination) }}" method="POST" id="delete-form-{{ $destination->id }}" class="d-none">
    @csrf
    @method('DELETE')
</form>

@endsection

@section('scripts')
<script>
// Image preview handlers
const imageInput = document.getElementById('image');
const imagePreview = document.getElementById('imagePreview');
const previewWrap = document.getElementById('imagePreviewWrap');
const uploadArea = document.getElementById('uploadArea');

if (imageInput) {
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
}

function removeImage() {
    document.getElementById('imagePreview').src = '';
    document.getElementById('imagePreviewWrap').classList.add('d-none');
    document.getElementById('uploadArea').style.display = 'block';
    document.getElementById('image').value = '';
}

// Hero image
const heroInput = document.getElementById('hero_image');
const heroPreview = document.getElementById('heroImagePreview');
const heroWrap = document.getElementById('heroImagePreviewWrap');
const heroUpload = document.getElementById('heroUploadArea');

if (heroInput) {
    heroInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                heroPreview.src = e.target.result;
                heroWrap.classList.remove('d-none');
                heroUpload.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
}

function removeHeroImage() {
    document.getElementById('heroImagePreview').src = '';
    document.getElementById('heroImagePreviewWrap').classList.add('d-none');
    document.getElementById('heroUploadArea').style.display = 'block';
    document.getElementById('hero_image').value = '';
}

// Drag & drop
if (uploadArea) {
    uploadArea.addEventListener('dragover', e => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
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
}

// SEO character counters
const metaTitle = document.getElementById('meta_title');
const metaDesc = document.getElementById('meta_description');
const titleCount = document.getElementById('metaTitleCount');
const descCount = document.getElementById('metaDescCount');

function updateCount(input, counter, max) {
    const len = input.value.length;
    counter.textContent = len;
    counter.style.color = len > max ? '#ef4444' : len > max * .85 ? '#f59e0b' : 'inherit';
}

if (metaTitle) metaTitle.addEventListener('input', () => updateCount(metaTitle, titleCount, 60));
if (metaDesc) metaDesc.addEventListener('input', () => updateCount(metaDesc, descCount, 160));

// Dynamic list management
let activityIndex = document.querySelectorAll('#activities-container .activity-item').length;
let transportIndex = document.querySelectorAll('#transportation-container .transport-item').length;
let accommodationIndex = document.querySelectorAll('#accommodations-container .accommodation-item').length;
let seasonalIndex = document.querySelectorAll('#seasonal-container .seasonal-item').length;

// Add Activity
document.getElementById('add-activity')?.addEventListener('click', function() {
    const container = document.getElementById('activities-container');
    const html = `
        <div class="activity-item card mb-3" data-index="${activityIndex}">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small">Icon Class</label>
                        <input type="text" class="form-control form-control-sm" 
                               name="activities_list[${activityIndex}][icon]"
                               value="fas fa-car" placeholder="fas fa-car">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Activity Title</label>
                        <input type="text" class="form-control form-control-sm"
                               name="activities_list[${activityIndex}][title]"
                               placeholder="e.g. Game Drives">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small">Description</label>
                        <textarea class="form-control form-control-sm" rows="2"
                                  name="activities_list[${activityIndex}][description]"
                                  placeholder="Describe the activity…"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-activity">
                    <i class="bi bi-trash me-1"></i> Remove
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    activityIndex++;
    bindRemoveButtons();
});

// Add Transportation
document.getElementById('add-transport')?.addEventListener('click', function() {
    const container = document.getElementById('transportation-container');
    const html = `
        <div class="transport-item card mb-3" data-index="${transportIndex}">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small">Icon Class</label>
                        <input type="text" class="form-control form-control-sm" 
                               name="transportation_options[${transportIndex}][icon]"
                               value="fas fa-car" placeholder="fas fa-car">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Option Title</label>
                        <input type="text" class="form-control form-control-sm"
                               name="transportation_options[${transportIndex}][title]"
                               placeholder="e.g. Road Transfers">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small">Description</label>
                        <textarea class="form-control form-control-sm" rows="2"
                                  name="transportation_options[${transportIndex}][description]"
                                  placeholder="Describe the transportation option…"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-transport">
                    <i class="bi bi-trash me-1"></i> Remove
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    transportIndex++;
    bindRemoveButtons();
});

// Add Accommodation
document.getElementById('add-accommodation')?.addEventListener('click', function() {
    const container = document.getElementById('accommodations-container');
    const html = `
        <div class="accommodation-item card mb-3" data-index="${accommodationIndex}">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-2">
                        <label class="form-label small">Icon</label>
                        <input type="text" class="form-control form-control-sm" 
                               name="accommodations[${accommodationIndex}][icon]"
                               value="fas fa-hotel" placeholder="fas fa-hotel">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Name</label>
                        <input type="text" class="form-control form-control-sm"
                               name="accommodations[${accommodationIndex}][title]"
                               placeholder="e.g. Luxury Lodge">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Type</label>
                        <select class="form-select form-select-sm"
                                name="accommodations[${accommodationIndex}][type]">
                            <option value="">Select…</option>
                            <option value="camping">Camping</option>
                            <option value="lodge">Lodge</option>
                            <option value="hotel">Hotel</option>
                            <option value="tented">Tented Camp</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small">Description</label>
                        <textarea class="form-control form-control-sm" rows="2"
                                  name="accommodations[${accommodationIndex}][description]"
                                  placeholder="Describe the accommodation…"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-accommodation">
                    <i class="bi bi-trash me-1"></i> Remove
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    accommodationIndex++;
    bindRemoveButtons();
});

// Add Seasonal
document.getElementById('add-seasonal')?.addEventListener('click', function() {
    const container = document.getElementById('seasonal-container');
    const html = `
        <div class="seasonal-item card mb-3" data-index="${seasonalIndex}">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-2">
                        <label class="form-label small">Icon</label>
                        <input type="text" class="form-control form-control-sm" 
                               name="seasonal_info[${seasonalIndex}][icon]"
                               value="fas fa-cloud-sun" placeholder="fas fa-sun">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Season</label>
                        <input type="text" class="form-control form-control-sm"
                               name="seasonal_info[${seasonalIndex}][season]"
                               placeholder="e.g. Wet Season">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Months</label>
                        <input type="text" class="form-control form-control-sm"
                               name="seasonal_info[${seasonalIndex}][months]"
                               placeholder="Nov - May">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small">Description</label>
                        <textarea class="form-control form-control-sm" rows="2"
                                  name="seasonal_info[${seasonalIndex}][description]"
                                  placeholder="What to expect during this season…"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-seasonal">
                    <i class="bi bi-trash me-1"></i> Remove
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    seasonalIndex++;
    bindRemoveButtons();
});

// Add Highlight
document.getElementById('add-highlight')?.addEventListener('click', function() {
    const container = document.getElementById('highlights-container');
    const html = `
        <div class="input-group mb-2 highlight-item">
            <span class="input-group-text"><i class="fas fa-star text-warning"></i></span>
            <input type="text" class="form-control" name="overview_highlights[]"
                   placeholder="e.g. Over 400 bird species">
            <button type="button" class="btn btn-outline-danger remove-highlight">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    bindRemoveButtons();
});

// Bind remove buttons
function bindRemoveButtons() {
    document.querySelectorAll('.remove-activity').forEach(btn => {
        btn.onclick = function() { this.closest('.activity-item').remove(); };
    });
    document.querySelectorAll('.remove-transport').forEach(btn => {
        btn.onclick = function() { this.closest('.transport-item').remove(); };
    });
    document.querySelectorAll('.remove-accommodation').forEach(btn => {
        btn.onclick = function() { this.closest('.accommodation-item').remove(); };
    });
    document.querySelectorAll('.remove-seasonal').forEach(btn => {
        btn.onclick = function() { this.closest('.seasonal-item').remove(); };
    });
    document.querySelectorAll('.remove-highlight').forEach(btn => {
        btn.onclick = function() { this.closest('.highlight-item').remove(); };
    });
}
bindRemoveButtons();
</script>
@endsection
