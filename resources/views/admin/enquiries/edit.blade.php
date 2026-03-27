@extends('admin.layout')

@section('title', 'Edit Enquiry')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.enquiries.index') }}">Enquiries</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->name }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Enquiry</h1>
        <p>Update enquiry details and information</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Details
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-fill me-2"></i>Client Information
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ $enquiry->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ $enquiry->email }}" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Phone / WhatsApp *</label>
                            <input type="tel" name="phone" class="form-control" value="{{ $enquiry->phone }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" class="form-control" value="{{ $enquiry->country ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Preferred Contact Method</label>
                            <select name="preferred_contact_method" class="form-select">
                                <option value="">Select</option>
                                <option value="email" {{ $enquiry->preferred_contact_method == 'email' ? 'selected' : '' }}>Email</option>
                                <option value="whatsapp" {{ $enquiry->preferred_contact_method == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                <option value="phone" {{ $enquiry->preferred_contact_method == 'phone' ? 'selected' : '' }}>Phone Call</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">How did they find us?</label>
                            <select name="referral_source" class="form-select">
                                <option value="">Select</option>
                                <option value="google" {{ $enquiry->referral_source == 'google' ? 'selected' : '' }}>Google Search</option>
                                <option value="social_media" {{ $enquiry->referral_source == 'social_media' ? 'selected' : '' }}>Social Media</option>
                                <option value="friend" {{ $enquiry->referral_source == 'friend' ? 'selected' : '' }}>Friend/Recommendation</option>
                                <option value="travel_blog" {{ $enquiry->referral_source == 'travel_blog' ? 'selected' : '' }}>Travel Blog</option>
                                <option value="other" {{ $enquiry->referral_source == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Travel Details</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label">Package / Tour</label>
                            <input type="text" name="package" class="form-control" value="{{ $enquiry->package ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label">Adults</label>
                            <input type="number" name="adults_count" class="form-control" value="{{ $enquiry->adults_count ?? $enquiry->travelers ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Children</label>
                            <input type="number" name="children_count" class="form-control" value="{{ $enquiry->children_count ?? 0 }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label">Arrival Date</label>
                            <input type="date" name="arrival_date" class="form-control" value="{{ $enquiry->arrival_date ? $enquiry->arrival_date->format('Y-m-d') : '' }}">
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label">Duration (Days)</label>
                            <input type="number" name="duration" class="form-control" value="{{ $enquiry->duration ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Travel Style</label>
                            <select name="travel_style" class="form-select">
                                <option value="">Select</option>
                                <option value="luxury" {{ $enquiry->travel_style == 'luxury' ? 'selected' : '' }}>Luxury</option>
                                <option value="mid-range" {{ $enquiry->travel_style == 'mid-range' ? 'selected' : '' }}>Mid-Range</option>
                                <option value="budget" {{ $enquiry->travel_style == 'budget' ? 'selected' : '' }}>Budget</option>
                                <option value="backpacker" {{ $enquiry->travel_style == 'backpacker' ? 'selected' : '' }}>Backpacker</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Status & Notes</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="contacted" {{ $enquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                <option value="quoted" {{ $enquiry->status == 'quoted' ? 'selected' : '' }}>Quoted</option>
                                <option value="booked" {{ $enquiry->status == 'booked' ? 'selected' : '' }}>Booked</option>
                                <option value="lost" {{ $enquiry->status == 'lost' ? 'selected' : '' }}>Lost</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Internal Notes</label>
                        <textarea name="notes" class="form-control" rows="4">{{ $enquiry->notes ?? '' }}</textarea>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Additional Information</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Special Requirements</label>
                            <textarea name="special_requirements" class="form-control" rows="2">{{ $enquiry->special_requirements ?? '' }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="2">{{ $enquiry->message ?? '' }}</textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2 me-1"></i> Update Enquiry
                        </button>
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-fill me-2"></i>Timeline
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Created</span>
                    <span>{{ $enquiry->created_at->format('M d, Y H:i') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Last Updated</span>
                    <span>{{ $enquiry->updated_at->format('M d, Y H:i') }}</span>
                </div>
                @if($enquiry->first_contact_at)
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">First Contact</span>
                    <span>{{ $enquiry->first_contact_at->format('M d, Y H:i') }}</span>
                </div>
                @endif
                @if($enquiry->converted_at)
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Converted</span>
                    <span>{{ $enquiry->converted_at->format('M d, Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <i class="bi bi-envelope-fill me-2"></i>Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="mailto:{{ $enquiry->email }}?subject=Re: Your Inquiry - BEST Safari Tanzania" class="btn btn-outline-primary">
                        <i class="bi bi-envelope me-1"></i> Send Email
                    </a>
                    <a href="tel:{{ $enquiry->phone }}" class="btn btn-outline-primary">
                        <i class="bi bi-telephone me-1"></i> Call Client
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-trash-fill me-2"></i>Danger Zone
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">Once you delete this enquiry, there is no going back.</p>
                <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i> Delete Enquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection