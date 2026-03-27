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

<form method="POST" action="{{ isset($package) ? route('admin.packages.update', $package) : route('admin.packages.store') }}" enctype="multipart/form-data" class="admin-form">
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

                    <!-- Day by Day Itinerary Builder -->
                    <div class="mt-4">
                        <label class="form-label fw-bold">Day-by-Day Itinerary Builder</label>
                        <div class="form-text mb-3">Add each day of the safari with title, location, description, and accommodation.</div>
                        
                        <div id="day-by-day-container">
                            @php
                            $dayByDay = old('day_by_day', $package->day_by_day_itinerary ?? []);
                            @endphp
                            @if(is_array($dayByDay) && count($dayByDay) > 0)
                                @foreach($dayByDay as $index => $day)
                                <div class="day-item card mb-3" data-day="{{ $index + 1 }}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Day {{ $index + 1 }}</h6>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDay(this)">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[{{ $index }}][title]" class="form-control" 
                                                       placeholder="Day title e.g., Arrival in Arusha" 
                                                       value="{{ $day['title'] ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[{{ $index }}][location]" class="form-control" 
                                                       placeholder="Location e.g., Arusha" 
                                                       value="{{ $day['location'] ?? '' }}">
                                            </div>
                                            <div class="col-12">
                                                <textarea name="day_by_day[{{ $index }}][description]" class="form-control" rows="3"
                                                          placeholder="Describe activities and experiences...">{{ $day['description'] ?? '' }}</textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[{{ $index }}][accommodation]" class="form-control" 
                                                       placeholder="Accommodation e.g., Arusha Planet Lodge" 
                                                       value="{{ $day['accommodation'] ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[{{ $index }}][meal]" class="form-control" 
                                                       placeholder="Meals included e.g., Dinner, Breakfast" 
                                                       value="{{ $day['meal'] ?? '' }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-muted">Day Image</label>
                                                @if(isset($day['image']) && $day['image'])
                                                <div class="mb-2">
                                                    <img src="{{ asset($day['image']) }}" alt="Day {{ $index + 1 }}" class="img-fluid rounded" style="max-height: 100px;">
                                                    <input type="hidden" name="day_by_day[{{ $index }}][image]" value="{{ $day['image'] }}">
                                                </div>
                                                @endif
                                                <input type="file" name="day_by_day_images[{{ $index }}]" class="form-control" accept="image/*">
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="day_by_day[{{ $index }}][show_image]" id="show_image_{{ $index }}" value="1" {{ ($day['show_image'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="show_image_{{ $index }}">Show image on frontend</label>
                                                </div>
                                            </div>
                                            <div class="col-12 mt-2">
                                                <label class="form-label small text-muted">Wildlife Highlights for this Day</label>
                                                <div class="day-wildlife-container">
                                                    @php
                                                        $dayHighlights = $day['wildlife_highlights'] ?? [];
                                                    @endphp
                                                    @if(is_array($dayHighlights) && count($dayHighlights) > 0)
                                                        @foreach($dayHighlights as $hIndex => $highlight)
                                                        <div class="input-group mb-2">
                                                            <input type="text" name="day_by_day[{{ $index }}][wildlife_highlights][]" class="form-control" 
                                                                   placeholder="e.g., Elephant herds (up to 300!)"
                                                                   value="{{ $highlight }}">
                                                            <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">
                                                                <i class="bi bi-x"></i>
                                                            </button>
                                                        </div>
                                                        @endforeach
                                                    @endif
                                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="addWildlifeToDay(this, {{ $index }})">
                                                        <i class="bi bi-plus me-1"></i> Add Wildlife Highlight
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="day-item card mb-3" data-day="1">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Day 1</h6>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDay(this)">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[0][title]" class="form-control" 
                                                       placeholder="Day title e.g., Arrival in Arusha">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[0][location]" class="form-control" 
                                                       placeholder="Location e.g., Arusha">
                                            </div>
                                            <div class="col-12">
                                                <textarea name="day_by_day[0][description]" class="form-control" rows="3"
                                                          placeholder="Describe activities and experiences..."></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[0][accommodation]" class="form-control" 
                                                       placeholder="Accommodation e.g., Arusha Planet Lodge">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="day_by_day[0][meal]" class="form-control" 
                                                       placeholder="Meals included e.g., Dinner, Breakfast">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-muted">Day Image</label>
                                                <input type="file" name="day_by_day_images[0]" class="form-control" accept="image/*">
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="day_by_day[0][show_image]" id="show_image_0" value="1" checked>
                                                    <label class="form-check-label" for="show_image_0">Show image on frontend</label>
                                                </div>
                                            </div>
                                            <div class="col-12 mt-2">
                                                <label class="form-label small text-muted">Wildlife Highlights for this Day</label>
                                                <div class="day-wildlife-container">
                                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="addWildlifeToDay(this, 0)">
                                                        <i class="bi bi-plus me-1"></i> Add Wildlife Highlight
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <button type="button" class="btn btn-success" onclick="addDay()">
                            <i class="bi bi-plus-circle me-1"></i> Add Another Day
                        </button>
                    </div>
                </div>
            </div>
            
        <!-- Tour Extensions Section -->
        <div class="card mb-4">
            <div class="card-header bg-success bg-opacity-10">
                <i class="bi bi-stars text-success"></i>
                <strong>Tour Extensions (Highly Recommended)</strong>
            </div>
            <div class="card-body">
                <div class="form-text mb-3">Add optional extensions to enhance the safari experience.</div>
                
                <div id="tour-extensions-container">
                    @php
                    $tourExtensions = old('tour_extensions', $package->tour_extensions ?? []);
                    @endphp
                    @if(is_array($tourExtensions) && count($tourExtensions) > 0)
                        @foreach($tourExtensions as $index => $extension)
                        <div class="extension-item card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">Extension {{ $index + 1 }}</h6>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeExtension(this)">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <input type="text" name="tour_extensions[{{ $index }}][title]" class="form-control" 
                                               placeholder="Extension title e.g., Zanzibar Beach Extension"
                                               value="{{ $extension['title'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="tour_extensions[{{ $index }}][duration]" class="form-control" 
                                               placeholder="Duration e.g., 3 Days"
                                               value="{{ $extension['duration'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="tour_extensions[{{ $index }}][price]" class="form-control" 
                                               placeholder="Price e.g., $500"
                                               value="{{ $extension['price'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="tour_extensions[{{ $index }}][description]" class="form-control" rows="2"
                                                  placeholder="Brief description...">{{ $extension['description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="extension-item card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">Extension 1</h6>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeExtension(this)">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <input type="text" name="tour_extensions[0][title]" class="form-control" 
                                               placeholder="Extension title e.g., Zanzibar Beach Extension">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="tour_extensions[0][duration]" class="form-control" 
                                               placeholder="Duration e.g., 3 Days">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="tour_extensions[0][price]" class="form-control" 
                                               placeholder="Price e.g., $500">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="tour_extensions[0][description]" class="form-control" rows="2"
                                                  placeholder="Brief description..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                
                <button type="button" class="btn btn-success" onclick="addExtension()">
                    <i class="bi bi-plus-circle me-1"></i> Add Extension
                </button>
            </div>
        </div>

        <!-- Accommodation Options Section -->
        <div class="card mb-4">
            <div class="card-header bg-primary bg-opacity-10">
                <i class="bi bi-building text-primary"></i>
                <strong>Accommodation Options</strong>
            </div>
            <div class="card-body">
                <div class="form-text mb-3">Define budget and upgrade accommodation options.</div>
                
                @php
                $accommodationOptions = old('accommodation_options', $package->accommodation_options ?? ['budget' => '', 'upgrade' => '']);
                @endphp
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Budget Option</label>
                        <input type="text" name="accommodation_options[budget]" class="form-control" 
                               placeholder="e.g., Ngorongoro Kuhama Camp – Comfortable tents..."
                               value="{{ $accommodationOptions['budget'] ?? '' }}">
                        <div class="form-text">Standard accommodation included in price</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Upgrade Option</label>
                        <input type="text" name="accommodation_options[upgrade]" class="form-control" 
                               placeholder="e.g., Ngorongoro Lion's Paw - Panoramic views..."
                               value="{{ $accommodationOptions['upgrade'] ?? '' }}">
                        <div class="form-text">Premium upgrade available</div>
                    </div>
                </div>
                
                <div class="mt-3">
                    <label class="form-label fw-bold">Accommodation Note</label>
                    <input type="text" name="accommodation_note" class="form-control" 
                           placeholder="NOTE: Accommodation can change based on availability."
                           value="{{ old('accommodation_note', $package->accommodation_note ?? 'NOTE: Accommodation can change based on the availability.') }}">
                </div>
            </div>
        </div>

        <!-- What to Expect on the Safari Section -->
        <div class="card mb-4">
            <div class="card-header bg-primary bg-opacity-10">
                <i class="bi bi-binoculars text-primary"></i>
                <strong>What to Expect on the Safari</strong>
            </div>
            <div class="card-body">
                <div class="form-text mb-3">Highlight what guests will experience on this safari. Add or remove items as needed.</div>
                
                <div id="what-to-expect-container">
                    @php
                    $whatToExpect = old('what_to_expect', $package->what_to_expect ?? []);
                    @endphp
                    @if(is_array($whatToExpect) && count($whatToExpect) > 0)
                        @foreach($whatToExpect as $index => $item)
                        <div class="expect-item d-flex align-items-center gap-2 mb-2">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-check2-circle text-success"></i>
                                </span>
                                <input type="text" name="what_to_expect[]" class="form-control" 
                                       placeholder="e.g., Witness the Great Migration"
                                       value="{{ $item }}">
                                <button type="button" class="btn btn-outline-danger" onclick="removeExpectItem(this)">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addExpectItem()">
                    <i class="bi bi-plus me-1"></i> Add What to Expect
                </button>
            </div>
        </div>

        <!-- Why Choose This Safari Section -->
        <div class="card mb-4">
            <div class="card-header bg-success bg-opacity-10">
                <i class="bi bi-star text-success"></i>
                <strong>Why Choose This Safari?</strong>
            </div>
            <div class="card-body">
                <div class="form-text mb-3">Highlight the unique benefits of this safari. Add or remove items as needed.</div>
                
                <div id="why-choose-container">
                    @php
                    $whyChoose = old('why_choose_this_safari', $package->why_choose_this_safari ?? []);
                    @endphp
                    @if(is_array($whyChoose) && count($whyChoose) > 0)
                        @foreach($whyChoose as $index => $item)
                        <div class="choose-item d-flex align-items-center gap-2 mb-2">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-star-fill text-warning"></i>
                                </span>
                                <input type="text" name="why_choose_this_safari[]" class="form-control" 
                                       placeholder="e.g., Small group sizes for an intimate experience"
                                       value="{{ $item }}">
                                <button type="button" class="btn btn-outline-danger" onclick="removeChooseItem(this)">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="addChooseItem()">
                    <i class="bi bi-plus me-1"></i> Add Why Choose This Safari
                </button>
            </div>
        </div>

        <!-- Trip Inclusions Section -->
        <div class="card mb-4">
            <div class="card-header bg-info bg-opacity-10">
                <i class="bi bi-check2-circle text-info"></i>
                <strong>Trip Inclusions</strong>
            </div>
            <div class="card-body">
                <div class="form-text mb-3">Define what's included in this package. Add or remove items as needed.</div>
                
                <div id="trip-inclusions-container">
                    @php
                    $tripInclusions = old('trip_inclusions', $package->trip_inclusions ?? [
                        'Transportation (4x4 Safari Vehicle)',
                        'Accommodation (Lodges & Tents)',
                        'All park entrance fees',
                        'Meals & Drinks (As per itinerary)',
                        'All activities (unless labeled as optional)',
                        'Professional Safari Guide',
                        'Safari chef for camping tours',
                        'Bottled water during safari'
                    ]);
                    @endphp
                    @if(is_array($tripInclusions) && count($tripInclusions) > 0)
                        @foreach($tripInclusions as $index => $inclusion)
                        <div class="inclusion-item d-flex align-items-center gap-2 mb-2">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-check-lg text-success"></i>
                                </span>
                                <input type="text" name="trip_inclusions[]" class="form-control" 
                                       placeholder="e.g., All park entrance fees"
                                       value="{{ $inclusion }}">
                                <button type="button" class="btn btn-outline-danger" onclick="removeInclusion(this)">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="addTripInclusion()">
                    <i class="bi bi-plus me-1"></i> Add Inclusion
                </button>
            </div>
        </div>

        <!-- Trip Exclusions Section -->
        <div class="card mb-4">
            <div class="card-header bg-danger bg-opacity-10">
                <i class="bi bi-x-circle text-danger"></i>
                <strong>Trip Exclusions</strong>
            </div>
            <div class="card-body">
                <div class="form-text mb-3">Define what's NOT included in this package. Add or remove items as needed.</div>
                
                <div id="trip-exclusions-container">
                    @php
                    $tripExclusions = old('trip_exclusions', $package->trip_exclusions ?? ['International flights', 'Personal expenses', 'Travel insurance', 'Tips for guides & drivers', 'Visa fees']);
                    @endphp
                    @if(is_array($tripExclusions) && count($tripExclusions) > 0)
                        @foreach($tripExclusions as $index => $exclusion)
                        <div class="exclusion-item d-flex align-items-center gap-2 mb-2">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-x-lg text-danger"></i>
                                </span>
                                <input type="text" name="trip_exclusions[]" class="form-control" 
                                       placeholder="e.g., International flights"
                                       value="{{ $exclusion }}">
                                <button type="button" class="btn btn-outline-danger" onclick="removeExclusion(this)">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="addTripExclusion()">
                    <i class="bi bi-plus me-1"></i> Add Exclusion
                </button>
            </div>
        </div>
    </div>

        <div class="col-md-4">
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
                                <label class="form-check-label fw-600 ms-2 mt-1" for="active">Active / Visible</label>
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
    // Day-by-Day Itinerary Functions
    let dayCounter = {{ is_array($dayByDay ?? null) ? count($dayByDay ?? []) : 1 }};
    
    function addDay() {
        const container = document.getElementById('day-by-day-container');
        const dayHtml = `
            <div class="day-item card mb-3" data-day="${dayCounter + 1}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Day ${dayCounter + 1}</h6>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDay(this)">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="day_by_day[${dayCounter}][title]" class="form-control" 
                                   placeholder="Day title e.g., Arrival in Arusha">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="day_by_day[${dayCounter}][location]" class="form-control" 
                                   placeholder="Location e.g., Arusha">
                        </div>
                        <div class="col-12">
                            <textarea name="day_by_day[${dayCounter}][description]" class="form-control" rows="3"
                                      placeholder="Describe activities and experiences..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="day_by_day[${dayCounter}][accommodation]" class="form-control" 
                                   placeholder="Accommodation e.g., Arusha Planet Lodge">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="day_by_day[${dayCounter}][meal]" class="form-control" 
                                   placeholder="Meals included e.g., Dinner, Breakfast">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted">Day Image</label>
                            <input type="file" name="day_by_day_images[${dayCounter}]" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="day_by_day[${dayCounter}][show_image]" id="show_image_${dayCounter}" value="1" checked>
                                <label class="form-check-label" for="show_image_${dayCounter}">Show image on frontend</label>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label small text-muted">Wildlife Highlights for this Day</label>
                            <div class="day-wildlife-container">
                                <button type="button" class="btn btn-outline-warning btn-sm" onclick="addWildlifeToDay(this, ${dayCounter})">
                                    <i class="bi bi-plus me-1"></i> Add Wildlife Highlight
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', dayHtml);
        dayCounter++;
        renumberDays();
    }
    
    function removeDay(button) {
        const dayItem = button.closest('.day-item');
        const container = document.getElementById('day-by-day-container');
        
        if (container.querySelectorAll('.day-item').length > 1) {
            dayItem.remove();
            renumberDays();
        } else {
            alert('At least one day is required');
        }
    }
    
    function renumberDays() {
        const days = document.querySelectorAll('.day-item');
        dayCounter = 0;
        days.forEach((day, index) => {
            day.querySelector('h6').textContent = `Day ${index + 1}`;
            day.setAttribute('data-day', index + 1);
            
            // Update input names
            const inputs = day.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    input.setAttribute('name', newName);
                }
            });
            
            dayCounter = index + 1;
        });
    }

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

    // Tour Extensions Functions
    let extensionCounter = {{ is_array($tourExtensions ?? null) ? count($tourExtensions ?? []) : 1 }};
    
    function addExtension() {
        const container = document.getElementById('tour-extensions-container');
        const extHtml = `
            <div class="extension-item card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Extension ${extensionCounter + 1}</h6>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeExtension(this)">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-12">
                            <input type="text" name="tour_extensions[${extensionCounter}][title]" class="form-control" 
                                   placeholder="Extension title e.g., Zanzibar Beach Extension">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="tour_extensions[${extensionCounter}][duration]" class="form-control" 
                                   placeholder="Duration e.g., 3 Days">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="tour_extensions[${extensionCounter}][price]" class="form-control" 
                                   placeholder="Price e.g., $500">
                        </div>
                        <div class="col-12">
                            <textarea name="tour_extensions[${extensionCounter}][description]" class="form-control" rows="2"
                                      placeholder="Brief description..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', extHtml);
        extensionCounter++;
    }
    
    function removeExtension(button) {
        const container = document.getElementById('tour-extensions-container');
        if (container.querySelectorAll('.extension-item').length > 1) {
            button.closest('.extension-item').remove();
        } else {
            alert('At least one extension is required');
        }
    }

    // What to Expect Functions
    function addExpectItem() {
        const container = document.getElementById('what-to-expect-container');
        const expectHtml = `
            <div class="expect-item d-flex align-items-center gap-2 mb-2">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-check2-circle text-success"></i>
                    </span>
                    <input type="text" name="what_to_expect[]" class="form-control" 
                           placeholder="e.g., Witness the Great Migration">
                    <button type="button" class="btn btn-outline-danger" onclick="removeExpectItem(this)">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', expectHtml);
    }
    
    function removeExpectItem(button) {
        button.closest('.expect-item').remove();
    }

    // Why Choose This Safari Functions
    function addChooseItem() {
        const container = document.getElementById('why-choose-container');
        const chooseHtml = `
            <div class="choose-item d-flex align-items-center gap-2 mb-2">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    <input type="text" name="why_choose_this_safari[]" class="form-control" 
                           placeholder="e.g., Small group sizes for an intimate experience">
                    <button type="button" class="btn btn-outline-danger" onclick="removeChooseItem(this)">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', chooseHtml);
    }
    
    function removeChooseItem(button) {
        button.closest('.choose-item').remove();
    }

    // Trip Inclusions Functions
    function addTripInclusion() {
        const container = document.getElementById('trip-inclusions-container');
        const inclusionHtml = `
            <div class="inclusion-item d-flex align-items-center gap-2 mb-2">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-check-lg text-success"></i>
                    </span>
                    <input type="text" name="trip_inclusions[]" class="form-control" 
                           placeholder="e.g., All park entrance fees">
                    <button type="button" class="btn btn-outline-danger" onclick="removeInclusion(this)">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', inclusionHtml);
    }
    
    function removeInclusion(button) {
        button.closest('.inclusion-item').remove();
    }

    // Trip Exclusions Functions
    function addTripExclusion() {
        const container = document.getElementById('trip-exclusions-container');
        const exclusionHtml = `
            <div class="exclusion-item d-flex align-items-center gap-2 mb-2">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-x-lg text-danger"></i>
                    </span>
                    <input type="text" name="trip_exclusions[]" class="form-control" 
                           placeholder="e.g., International flights">
                    <button type="button" class="btn btn-outline-danger" onclick="removeExclusion(this)">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', exclusionHtml);
    }
    
    function removeExclusion(button) {
        button.closest('.exclusion-item').remove();
    }
    
    // Wildlife Highlights per Day Functions
    function addWildlifeToDay(button, dayIndex) {
        const container = button.parentElement;
        const newInput = document.createElement('div');
        newInput.className = 'input-group mb-2';
        newInput.innerHTML = `
            <input type="text" name="day_by_day[${dayIndex}][wildlife_highlights][]" class="form-control" 
                   placeholder="e.g., Elephant herds (up to 300!)">
            <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        `;
        container.insertBefore(newInput, button);
    }
</script>
@endsection
