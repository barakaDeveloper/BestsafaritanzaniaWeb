@extends('admin.layout')

@section('title', 'Edit Hiking Tour')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.hiking.index') }}">Hiking Tours</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')

@php
$dayNum = 1;
if ($hiking->itinerary && is_array($hiking->itinerary)) {
    $dayNum = count($hiking->itinerary) + 1;
}
@endphp

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Hiking Tour</h1>
        <p>Update climbing tour details</p>
    </div>
    <a href="{{ route('admin.hiking.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

    <form action="{{ route('admin.hiking.update', $hiking) }}" method="POST" class="admin-form" enctype="multipart/form-data">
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
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mountain <span class="text-danger">*</span></label>
                                <select name="mountain" class="form-select" required>
                                    <option value="kilimanjaro" {{ $hiking->mountain == 'kilimanjaro' ? 'selected' : '' }}>Mount Kilimanjaro</option>
                                    <option value="meru" {{ $hiking->mountain == 'meru' ? 'selected' : '' }}>Mount Meru</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ $hiking->title }}" required>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" value="{{ $hiking->subtitle }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duration (Days) <span class="text-danger">*</span></label>
                                <input type="number" name="duration_days" class="form-control" value="{{ $hiking->duration_days }}" required min="1">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tour Type <span class="text-danger">*</span></label>
                                <select name="tour_type" class="form-select" required>
                                    <option value="group" {{ $hiking->tour_type == 'group' ? 'selected' : '' }}>Group Tour</option>
                                    <option value="private" {{ $hiking->tour_type == 'private' ? 'selected' : '' }}>Private Tour</option>
                                    <option value="both" {{ $hiking->tour_type == 'both' ? 'selected' : '' }}>Both Available</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Difficulty</label>
                                <input type="text" name="difficulty" class="form-control" value="{{ $hiking->difficulty }}">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Group Size</label>
                                <input type="text" name="group_size" class="form-control" value="{{ $hiking->group_size }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Display Order</label>
                                <input type="number" name="order" class="form-control" value="{{ $hiking->order }}" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-file-text text-primary"></i>
                        Content
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ $hiking->description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Overview</label>
                            <textarea name="overview" class="form-control" rows="6">{{ $hiking->overview }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Highlights -->
                <div class="card mb-4">
                    <div class="card-header bg-warning bg-opacity-10">
                        <i class="bi bi-star text-warning"></i>
                        <strong>Highlights</strong>
                    </div>
                    <div class="card-body">
                        <div class="form-text mb-3">Highlight the key experiences of this climbing tour. Add or remove items as needed.</div>
                        
                        <div id="highlights-container">
                            @php
                            $editHighlights = $hiking->highlights ?? ['Summit Uhuru Peak, the roof of Africa', 'Pass through all 5 climate zones'];
                            @endphp
                            @foreach($editHighlights as $index => $highlight)
                            <div class="highlight-item d-flex align-items-center gap-2 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-star-fill text-warning"></i></span>
                                    <input type="text" name="highlights[]" class="form-control" value="{{ $highlight }}">
                                    @if($index > 0)
                                    <button type="button" class="btn btn-outline-danger" onclick="removeHighlight(this)">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <button type="button" class="btn btn-outline-warning btn-sm mt-2" onclick="addHighlight()">
                            <i class="bi bi-plus me-1"></i> Add Highlight
                        </button>
                    </div>
                </div>

                <!-- Itinerary -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-calendar3 text-primary"></i> Itinerary</span>
                        <button type="button" class="btn btn-sm btn-success" onclick="addItineraryDay()">
                            <i class="bi bi-plus-lg me-1"></i> Add Day
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="itinerary-container">
                            @php $dayNum = 1; @endphp
                            @if($hiking->itinerary && is_array($hiking->itinerary))
                                @foreach($hiking->itinerary as $day => $details)
                                <div class="itinerary-day-item mb-3 p-3 border rounded" data-day="{{ $dayNum }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge bg-success">Day {{ $dayNum }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDay(this, {{ $dayNum }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="itinerary[{{ $dayNum }}][title]" class="form-control" value="{{ $details['title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Altitude</label>
                                            <input type="text" name="itinerary[{{ $dayNum }}][altitude]" class="form-control" value="{{ $details['altitude'] ?? '' }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Day Image</label>
                                            @if(isset($details['image']) && $details['image'])
                                            <div id="itineraryImage{{ $dayNum }}PreviewWrap" class="mb-2">
                                                <div class="position-relative">
                                                    <img id="itineraryImage{{ $dayNum }}Preview" src="{{ asset($details['image']) }}" alt="Preview" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">
                                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="removeItineraryImage({{ $dayNum }})">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="itinerary[{{ $dayNum }}][image]" value="{{ $details['image'] }}">
                                            </div>
                                            <div class="upload-area-sm mb-2" id="itineraryUploadArea{{ $dayNum }}" onclick="document.getElementById('itinerary_image_{{ $dayNum }}').click()" style="display:none;">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Change image</span>
                                            </div>
                                            @else
                                            <div id="itineraryImage{{ $dayNum }}PreviewWrap" class="mb-2 d-none">
                                                <div class="position-relative">
                                                    <img id="itineraryImage{{ $dayNum }}Preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">
                                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="removeItineraryImage({{ $dayNum }})">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="upload-area-sm mb-2" id="itineraryUploadArea{{ $dayNum }}" onclick="document.getElementById('itinerary_image_{{ $dayNum }}').click()">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Click to upload</span>
                                            </div>
                                            @endif
                                            <input type="file" class="d-none" id="itinerary_image_{{ $dayNum }}" name="itinerary_images[{{ $dayNum }}]" accept="image/*" onchange="previewItineraryImage(this, {{ $dayNum }})">
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="itinerary[{{ $dayNum }}][show_image]" id="edit_show_image_{{ $dayNum }}" value="1" {{ ($details['show_image'] ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_show_image_{{ $dayNum }}">Show image on website</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="itinerary[{{ $dayNum }}][description]" class="form-control" rows="3">{{ $details['description'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Meals</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="itinerary[{{ $dayNum }}][meals][]" value="breakfast" id="edit_meal{{ $dayNum }}_1" {{ isset($details['meals']) && in_array('breakfast', $details['meals']) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_meal{{ $dayNum }}_1">Breakfast</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="itinerary[{{ $dayNum }}][meals][]" value="lunch" id="edit_meal{{ $dayNum }}_2" {{ isset($details['meals']) && in_array('lunch', $details['meals']) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_meal{{ $dayNum }}_2">Lunch</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="itinerary[{{ $dayNum }}][meals][]" value="dinner" id="edit_meal{{ $dayNum }}_3" {{ isset($details['meals']) && in_array('dinner', $details['meals']) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_meal{{ $dayNum }}_3">Dinner</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $dayNum++; @endphp
                                @endforeach
                            @else
                            <div class="itinerary-day-item mb-3 p-3 border rounded" data-day="1">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-success">Day 1</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDay(this, 1)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="itinerary[1][title]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Altitude</label>
                                            <input type="text" name="itinerary[1][altitude]" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Day Image</label>
                                            <div id="itineraryImage1PreviewWrap" class="mb-2 d-none">
                                                <div class="position-relative">
                                                    <img id="itineraryImage1Preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">
                                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="removeItineraryImage(1)">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="upload-area-sm mb-2" id="itineraryUploadArea1" onclick="document.getElementById('itinerary_image_1').click()">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Click to upload</span>
                                            </div>
                                            <input type="file" class="d-none" id="itinerary_image_1" name="itinerary_images[1]" accept="image/*" onchange="previewItineraryImage(this, 1)">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="itinerary[1][description]" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Meals</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="itinerary[1][meals][]" value="breakfast" id="meal1_1">
                                                <label class="form-check-label" for="meal1_1">Breakfast</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="itinerary[1][meals][]" value="lunch" id="meal1_2">
                                                <label class="form-check-label" for="meal1_2">Lunch</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="itinerary[1][meals][]" value="dinner" id="meal1_3">
                                                <label class="form-check-label" for="meal1_3">Dinner</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-currency-dollar text-primary"></i>
                        Pricing
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Group Price ($)</label>
                                <input type="number" name="pricing[group]" class="form-control" value="{{ $hiking->pricing['group'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Group Min Persons</label>
                                <input type="number" name="pricing[group_min]" class="form-control" value="{{ $hiking->pricing['group_min'] ?? 2 }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Private Price ($)</label>
                                <input type="number" name="pricing[private]" class="form-control" value="{{ $hiking->pricing['private'] ?? '' }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Private Min</label>
                                <input type="number" name="pricing[private_min]" class="form-control" value="{{ $hiking->pricing['private_min'] ?? 1 }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Private Max</label>
                                <input type="number" name="pricing[private_max]" class="form-control" value="{{ $hiking->pricing['private_max'] ?? 2 }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Group Departure Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-calendar-check text-primary"></i>
                        Group Departure Info
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="show_group_departure" value="1" id="edit_show_group_departure" {{ $hiking->show_group_departure ? 'checked' : '' }}>
                            <label class="form-check-label" for="edit_show_group_departure">Show Group Departure Info on Website</label>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Next Departure Date</label>
                                <input type="date" name="group_next_date" class="form-control" value="{{ $hiking->group_next_date ?? '' }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Min Persons</label>
                                <input type="number" name="group_min_persons" class="form-control" value="{{ $hiking->group_min_persons ?? 2 }}" min="1">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Max Persons</label>
                                <input type="number" name="group_max_persons" class="form-control" value="{{ $hiking->group_max_persons ?? 12 }}" min="1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Currently Booked</label>
                                <input type="number" name="group_booked_count" class="form-control" value="{{ $hiking->group_booked_count ?? 0 }}" min="0">
                            </div>
                        </div>
                        <div class="form-text">This section will only show on the frontend if Tour Type is "Group Tour" or "Both Available"</div>
                    </div>
                </div>

                <!-- Includes -->
                <div class="card mb-4">
                    <div class="card-header bg-success bg-opacity-10">
                        <i class="bi bi-check-circle text-success"></i>
                        <strong>What's Included</strong>
                    </div>
                    <div class="card-body">
                        <div class="form-text mb-3">List what's included in the tour price. Add or remove items as needed.</div>
                        
                        <div id="includes-container">
                            @php
                            $editIncludes = $hiking->includes ?? ['Professional mountain guide', 'Porters and cook', 'All meals on the mountain'];
                            @endphp
                            @foreach($editIncludes as $index => $item)
                            <div class="include-item d-flex align-items-center gap-2 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-check-circle text-success"></i></span>
                                    <input type="text" name="includes[]" class="form-control" value="{{ $item }}">
                                    @if($index > 0)
                                    <button type="button" class="btn btn-outline-danger" onclick="removeInclude(this)">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="addInclude()">
                            <i class="bi bi-plus me-1"></i> Add Included Item
                        </button>
                    </div>
                </div>

                <!-- Excludes -->
                <div class="card mb-4">
                    <div class="card-header bg-danger bg-opacity-10">
                        <i class="bi bi-x-circle text-danger"></i>
                        <strong>What's Not Included</strong>
                    </div>
                    <div class="card-body">
                        <div class="form-text mb-3">List what's not included in the tour price. Add or remove items as needed.</div>
                        
                        <div id="excludes-container">
                            @php
                            $editExcludes = $hiking->excludes ?? ['International flights', 'Travel insurance', 'Visa fees'];
                            @endphp
                            @foreach($editExcludes as $index => $item)
                            <div class="exclude-item d-flex align-items-center gap-2 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-x-circle text-danger"></i></span>
                                    <input type="text" name="excludes[]" class="form-control" value="{{ $item }}">
                                    @if($index > 0)
                                    <button type="button" class="btn btn-outline-danger" onclick="removeExclude(this)">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="addExclude()">
                            <i class="bi bi-plus me-1"></i> Add Excluded Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Best Time -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-calendar-check text-primary"></i>
                        Best Time to Climb
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="best_time[]" value="{{ $month }}" id="edit_month_{{ $loop->index }}" {{ $hiking->best_time && in_array($month, $hiking->best_time) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_month_{{ $loop->index }}">{{ $month }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Tour Image -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-image text-primary"></i>
                        Tour Image
                    </div>
                    <div class="card-body">
                        @php $hasMainImage = !empty($hiking->image); @endphp
                        @if($hasMainImage)
                        <div id="imagePreviewWrap" class="mb-3">
                            <div class="img-preview-wrap" style="width:100%;">
                                <img id="imagePreview" src="{{ asset($hiking->image) }}" alt="Preview"
                                     style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);">
                                <button type="button" class="remove-img" onclick="removeImage()" title="Remove image">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">{{ $hiking->image }}</small>
                            </div>
                        </div>
                        @else
                        <div id="imagePreviewWrap" class="mb-3 d-none">
                            <div class="img-preview-wrap" style="width:100%;">
                                <img id="imagePreview" src="" alt="Preview"
                                     style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);">
                                <button type="button" class="remove-img" onclick="removeImage()" title="Remove image">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endif

                        <div class="upload-area" id="uploadArea" onclick="document.getElementById('image').click()" @if($hasMainImage) style="display:none;" @endif>
                            <i class="bi bi-cloud-upload" style="font-size:2rem; color:var(--text-muted);"></i>
                            <p class="mb-1 mt-2 fw-600" style="font-size:.875rem;">Click to upload image</p>
                            <p class="mb-0 text-muted" style="font-size:.75rem;">JPG, PNG, WebP - Max 5MB</p>
                        </div>

                        <input type="file" class="d-none" id="image" name="image" accept="image/*">
                        <div class="form-text mt-2">Main tour image. Recommended: 1200x800px</div>
                    </div>
                </div>

                <!-- Overview Image -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-image text-primary"></i>
                        Overview Image
                    </div>
                    <div class="card-body">
                        @php $hasOverviewImage = !empty($hiking->overview_image); @endphp
                        @if($hasOverviewImage)
                        <div id="overviewImagePreviewWrap" class="mb-3">
                            <div class="img-preview-wrap" style="width:100%;">
                                <img id="overviewImagePreview" src="{{ asset($hiking->overview_image) }}" alt="{{ $hiking->overview_image_alt ?? 'Overview Image' }}"
                                     style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);">
                                <button type="button" class="remove-img" onclick="removeOverviewImage()" title="Remove image">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">{{ $hiking->overview_image }}</small>
                            </div>
                        </div>
                        @else
                        <div id="overviewImagePreviewWrap" class="mb-3 d-none">
                            <div class="img-preview-wrap" style="width:100%;">
                                <img id="overviewImagePreview" src="" alt="Preview"
                                     style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:2px solid var(--border);">
                                <button type="button" class="remove-img" onclick="removeOverviewImage()" title="Remove image">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endif
                        <div class="upload-area" id="overviewUploadArea" onclick="document.getElementById('overview_image').click()" @if($hasOverviewImage) style="display:none;" @endif>
                            <i class="bi bi-cloud-upload" style="font-size:2rem; color:var(--text-muted);"></i>
                            <p class="mb-1 mt-2 fw-600" style="font-size:.875rem;">Click to upload image</p>
                            <p class="mb-0 text-muted" style="font-size:.75rem;">JPG, PNG, WebP - Max 5MB</p>
                        </div>
                        <input type="file" class="d-none" id="overview_image" name="overview_image" accept="image/*">
                        <div class="form-text mt-2">Image for overview section. Recommended: 600x400px</div>
                        <div class="mt-3">
                            <label class="form-label">Alt Text (SEO)</label>
                            <input type="text" name="overview_image_alt" class="form-control" value="{{ $hiking->overview_image_alt ?? '' }}" placeholder="e.g., Climbers on Kilimanjaro">
                        </div>
                    </div>
                </div>

                <!-- Gallery Images -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-images text-primary"></i>
                        Gallery Images
                    </div>
                    <div class="card-body">
                        @if($hiking->gallery && is_array($hiking->gallery) && count($hiking->gallery) > 0)
                        <div class="mb-3">
                            <label class="form-label">Current Gallery ({{ count($hiking->gallery) }} images)</label>
                            <div class="row g-2">
                                @foreach($hiking->gallery as $galleryImage)
                                <div class="col-3">
                                    <img src="{{ asset($galleryImage) }}" alt="Gallery" class="img-fluid rounded" style="height: 80px; width: 100%; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                            <div class="form-text mt-1">Current images. Upload new ones to add more.</div>
                        </div>
                        @endif
                        <div>
                            <label class="form-label">Upload New Images</label>
                            <input type="file" class="form-control" id="gallery" name="gallery[]" accept="image/*" multiple>
                            <div class="form-text mt-2">Select multiple images. Leave empty to keep existing.</div>
                        </div>
                    </div>
                </div>

                <!-- SEO -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-search text-primary"></i>
                        SEO Settings
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">SEO Title</label>
                            <input type="text" name="seo_title" class="form-control" value="{{ $hiking->seo_title }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SEO Description</label>
                            <textarea name="seo_description" class="form-control" rows="3">{{ $hiking->seo_description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SEO Keywords</label>
                            <input type="text" name="seo_keywords" class="form-control" value="{{ $hiking->seo_keywords }}">
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-toggle-on text-primary"></i>
                        Status
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active" {{ $hiking->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="edit_is_active">Active</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="edit_is_featured" {{ $hiking->is_featured ? 'checked' : '' }}>
                            <label class="form-check-label" for="edit_is_featured">Featured</label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check2-circle me-2"></i> Update Tour
                    </button>
                    <a href="{{ route('admin.hiking.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

<script>
let dayCount = {{ isset($dayNum) ? $dayNum : 1 }};
let maxDayCount = {{ isset($dayNum) ? $dayNum : 1 }};
let deletedDays = [];

function getNextDayNumber() {
    if (deletedDays.length > 0) {
        return deletedDays.shift();
    }
    maxDayCount++;
    return maxDayCount;
}

function addItineraryDay() {
    const dayNum = getNextDayNumber();
    const container = document.getElementById('itinerary-container');
    const dayHtml = `
        <div class="itinerary-day-item mb-3 p-3 border rounded" data-day="${dayNum}">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-success">Day ${dayNum}</span>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDay(this, ${dayNum})">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="itinerary[${dayNum}][title]" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Altitude</label>
                    <input type="text" name="itinerary[${dayNum}][altitude]" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Day Image</label>
                    <div id="itineraryImage${dayNum}PreviewWrap" class="mb-2 d-none">
                        <div class="position-relative">
                            <img id="itineraryImage${dayNum}Preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="removeItineraryImage(${dayNum})">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                    <div class="upload-area-sm mb-2" id="itineraryUploadArea${dayNum}" onclick="document.getElementById('itinerary_image_${dayNum}').click()">
                        <i class="bi bi-cloud-upload"></i>
                        <span>Click to upload</span>
                    </div>
                    <input type="file" class="d-none" id="itinerary_image_${dayNum}" name="itinerary_images[${dayNum}]" accept="image/*" onchange="previewItineraryImage(this, ${dayNum})">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="itinerary[${dayNum}][description]" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Meals</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="itinerary[${dayNum}][meals][]" value="breakfast" id="meal${dayNum}_1">
                        <label class="form-check-label" for="meal${dayNum}_1">Breakfast</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="itinerary[${dayNum}][meals][]" value="lunch" id="meal${dayNum}_2">
                        <label class="form-check-label" for="meal${dayNum}_2">Lunch</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="itinerary[${dayNum}][meals][]" value="dinner" id="meal${dayNum}_3">
                        <label class="form-check-label" for="meal${dayNum}_3">Dinner</label>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', dayHtml);
}

function removeDay(btn, dayNum) {
    if(document.querySelectorAll('.itinerary-day-item').length > 1) {
        const dayItem = btn.closest('.itinerary-day-item');
        const currentDayNum = parseInt(dayItem.dataset.day);
        deletedDays.push(currentDayNum);
        deletedDays.sort((a, b) => a - b);
        dayItem.remove();
    } else {
        alert('You must have at least one day in the itinerary');
    }
}

// Highlights Functions
function addHighlight() {
    const container = document.getElementById('highlights-container');
    const html = `
        <div class="highlight-item d-flex align-items-center gap-2 mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-star-fill text-warning"></i></span>
                <input type="text" name="highlights[]" class="form-control" placeholder="Enter highlight">
                <button type="button" class="btn btn-outline-danger" onclick="removeHighlight(this)">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}

function removeHighlight(btn) {
    btn.closest('.highlight-item').remove();
}

// Includes Functions
function addInclude() {
    const container = document.getElementById('includes-container');
    const html = `
        <div class="include-item d-flex align-items-center gap-2 mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-check-circle text-success"></i></span>
                <input type="text" name="includes[]" class="form-control" placeholder="Enter included item">
                <button type="button" class="btn btn-outline-danger" onclick="removeInclude(this)">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}

function removeInclude(btn) {
    btn.closest('.include-item').remove();
}

// Excludes Functions
function addExclude() {
    const container = document.getElementById('excludes-container');
    const html = `
        <div class="exclude-item d-flex align-items-center gap-2 mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-x-circle text-danger"></i></span>
                <input type="text" name="excludes[]" class="form-control" placeholder="Enter excluded item">
                <button type="button" class="btn btn-outline-danger" onclick="removeExclude(this)">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}

function removeExclude(btn) {
    btn.closest('.exclude-item').remove();
}

// Image preview handlers
const imageInput = document.getElementById('image');
const imagePreview = document.getElementById('imagePreview');
const imagePreviewWrap = document.getElementById('imagePreviewWrap');
const uploadArea = document.getElementById('uploadArea');

if (imageInput) {
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                imagePreview.src = e.target.result;
                imagePreviewWrap.classList.remove('d-none');
                uploadArea.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
}

function removeImage() {
    imagePreview.src = '';
    imagePreviewWrap.classList.add('d-none');
    uploadArea.style.display = 'block';
    imageInput.value = '';
}

// Drag & drop for main image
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
        if (file && file.type.startsWith('image/')) {
            const dt = new DataTransfer();
            dt.items.add(file);
            imageInput.files = dt.files;
            imageInput.dispatchEvent(new Event('change'));
        }
    });
}

// Overview Image preview handlers
const overviewImageInput = document.getElementById('overview_image');
const overviewImagePreview = document.getElementById('overviewImagePreview');
const overviewImagePreviewWrap = document.getElementById('overviewImagePreviewWrap');
const overviewUploadArea = document.getElementById('overviewUploadArea');

if (overviewImageInput) {
    overviewImageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                overviewImagePreview.src = e.target.result;
                overviewImagePreviewWrap.classList.remove('d-none');
                overviewUploadArea.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
}

function removeOverviewImage() {
    overviewImagePreview.src = '';
    overviewImagePreviewWrap.classList.add('d-none');
    overviewUploadArea.style.display = 'block';
    overviewImageInput.value = '';
}

// Drag & drop for overview image
if (overviewUploadArea) {
    overviewUploadArea.addEventListener('dragover', e => {
        e.preventDefault();
        overviewUploadArea.classList.add('dragover');
    });
    overviewUploadArea.addEventListener('dragleave', () => overviewUploadArea.classList.remove('dragover'));
    overviewUploadArea.addEventListener('drop', e => {
        e.preventDefault();
        overviewUploadArea.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const dt = new DataTransfer();
            dt.items.add(file);
            overviewImageInput.files = dt.files;
            overviewImageInput.dispatchEvent(new Event('change'));
        }
    });
}

// Itinerary Day Images
function previewItineraryImage(input, dayNum) {
    const file = input.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
            const previewWrap = document.getElementById('itineraryImage' + dayNum + 'PreviewWrap');
            const previewImg = document.getElementById('itineraryImage' + dayNum + 'Preview');
            const uploadArea = document.getElementById('itineraryUploadArea' + dayNum);
            if (previewImg && previewWrap && uploadArea) {
                previewImg.src = e.target.result;
                previewWrap.classList.remove('d-none');
                uploadArea.style.display = 'none';
            }
        };
        reader.readAsDataURL(file);
    }
}

function removeItineraryImage(dayNum) {
    const previewWrap = document.getElementById('itineraryImage' + dayNum + 'PreviewWrap');
    const previewImg = document.getElementById('itineraryImage' + dayNum + 'Preview');
    const uploadArea = document.getElementById('itineraryUploadArea' + dayNum);
    const hiddenInput = document.querySelector('input[name="itinerary[' + dayNum + '][image]"]');
    if (previewImg && previewWrap && uploadArea) {
        previewImg.src = '';
        previewWrap.classList.add('d-none');
        uploadArea.style.display = 'block';
        if (hiddenInput) hiddenInput.remove();
    }
}

// Setup drag & drop for itinerary images
function setupItineraryImageUpload(dayNum) {
    const uploadArea = document.getElementById('itineraryUploadArea' + dayNum);
    const input = document.getElementById('itinerary_image_' + dayNum);
    if (uploadArea && input) {
        uploadArea.addEventListener('dragover', e => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
        uploadArea.addEventListener('drop', e => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                input.dispatchEvent(new Event('change'));
            }
        });
    }
}

// Initialize uploads - setup for day 1 at minimum
document.addEventListener('DOMContentLoaded', function() {
    setupItineraryImageUpload(1);
});
</script>

<style>
.card {
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.card-header {
    background: #f8fafc;
    border-bottom: 1px solid var(--border);
    font-weight: 600;
}
.card-header i {
    margin-right: 8px;
}
.form-label {
    font-weight: 500;
    color: #374151;
}
.badge.bg-success {
    font-size: 0.85rem;
    padding: 0.4em 0.8em;
}
.itinerary-day-item {
    background: #fafbfc;
    transition: all 0.2s;
}
.itinerary-day-item:hover {
    background: #f0f4f8;
}
.upload-area {
    border: 2px dashed #ccc !important;
    transition: all 0.3s ease;
    cursor: pointer;
}
.upload-area:hover, .upload-area.dragover {
    border-color: #63ab45 !important;
    background: #f0f9f0 !important;
}
.upload-area.dragover {
    border-style: solid;
}
.upload-area-sm {
    border: 2px dashed #ced4da !important;
    border-radius: 6px;
    padding: 16px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #6c757d;
    font-size: 0.875rem;
}
.upload-area-sm:hover, .upload-area-sm.dragover {
    border-color: #63ab45 !important;
    background: #f0f9f0 !important;
    color: #63ab45;
}
.upload-area-sm i {
    font-size: 1.25rem;
}
.img-preview-wrap {
    position: relative;
}
.img-preview-wrap img {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid var(--border);
}
.remove-img {
    position: absolute;
    top: 8px;
    right: 8px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1.2rem;
    line-height: 1;
}
.remove-img:hover {
    background: #bb2d3b;
}
@media (max-width: 768px) {
    .admin-form .row {
        flex-direction: column;
    }
    .admin-form .col-lg-8,
    .admin-form .col-lg-4 {
        width: 100%;
    }
}
</style>

@endsection
