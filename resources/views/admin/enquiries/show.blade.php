@extends('admin.layout')

@section('title', 'Enquiry Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.enquiries.index') }}">Enquiries</a></li>
    <li class="breadcrumb-item active">View</li>
@endsection

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Enquiry Details</h1>
        <p>View and manage client booking information</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Enquiries
        </a>
    </div>
</div>

<div class="enquiry-detail-grid">
    <div class="enquiry-detail-main">
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="enquiry-type-badge enquiry-type-badge--{{ $enquiry->inquiry_type ?? 'general' }}">
                    @if(($enquiry->inquiry_type ?? 'general') === 'safari_booking')
                        <i class="bi bi-truck"></i> Safari Booking
                    @elseif(($enquiry->inquiry_type ?? 'general') === 'hiking_booking')
                        <i class="bi bi-mountains"></i> Hiking Booking
                    @elseif(($enquiry->inquiry_type ?? 'general') === 'quote')
                        <i class="bi bi-file-earmark-text"></i> Quote Request
                    @else
                        <i class="bi bi-chat-dots"></i> General Inquiry
                    @endif
                </div>
                <span class="detail-date">Created {{ $enquiry->created_at->format('M d, Y \a\t g:i A') }}</span>
            </div>
            
            <div class="detail-card-body">
                <div class="info-section">
                    <h3 class="section-title">
                        <i class="bi bi-person-fill"></i> Client Information
                    </h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value">{{ $enquiry->name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email Address</span>
                            <span class="info-value">
                                <a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone / WhatsApp</span>
                            <span class="info-value">
                                <a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a>
                            </span>
                        </div>
                        @if($enquiry->country)
                        <div class="info-item">
                            <span class="info-label">Country</span>
                            <span class="info-value">{{ $enquiry->country }}</span>
                        </div>
                        @endif
                        @if($enquiry->preferred_contact_method)
                        <div class="info-item">
                            <span class="info-label">Preferred Contact</span>
                            <span class="info-value">{{ ucfirst($enquiry->preferred_contact_method) }}</span>
                        </div>
                        @endif
                        @if($enquiry->referral_source)
                        <div class="info-item">
                            <span class="info-label">How did they find us</span>
                            <span class="info-value">{{ ucfirst(str_replace('_', ' ', $enquiry->referral_source)) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                
                @if($enquiry->package || $enquiry->package_id || $enquiry->hiking_tour_id)
                <div class="info-section">
                    <h3 class="section-title">
                        <i class="bi bi-map-fill"></i> Package Information
                    </h3>
                    @if($enquiry->package_id)
                    <div class="selected-package">
                        <div class="package-image">
                            @php $pkg = $enquiry->package @endphp
                            @if($pkg && is_object($pkg) && isset($pkg->image))
                                <img src="{{ asset('storage/' . $pkg->image) }}" alt="{{ $pkg->title ?? $enquiry->package }}">
                            @else
                                <div class="placeholder-img">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>
                        <div class="package-info">
                            <h4>{{ $enquiry->package }}</h4>
                            @if($pkg && is_object($pkg) && isset($pkg->duration_days))
                                <span class="package-meta"><i class="bi bi-clock"></i> {{ $pkg->duration_days }} Days</span>
                            @endif
                            @if($pkg && is_object($pkg) && isset($pkg->price))
                                <span class="package-meta"><i class="bi bi-currency-dollar"></i> From ${{ number_format($pkg->price, 0) }}</span>
                            @endif
                            @if($pkg && is_object($pkg) && isset($pkg->slug))
                            <a href="{{ route('packages.show', $pkg->slug) }}" target="_blank" class="package-link">
                                View Package <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    @elseif($enquiry->hikingTour)
                    <div class="selected-package">
                        <div class="package-image">
                            @php $tour = $enquiry->hikingTour @endphp
                            @if($tour && is_object($tour) && isset($tour->image))
                                <img src="{{ asset('storage/' . $enquiry->hikingTour->featured_image) }}" alt="{{ $enquiry->hikingTour->title }}">
                            @else
                                <div class="placeholder-img">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>
                        <div class="package-info">
                            <h4>{{ $enquiry->hikingTour->title }}</h4>
                            <span class="package-meta"><i class="bi bi-mountains"></i> {{ ucfirst($enquiry->hikingTour->mountain) }}</span>
                            @if($enquiry->hikingTour->duration_days)
                                <span class="package-meta"><i class="bi bi-clock"></i> {{ $enquiry->hikingTour->duration_days }} Days</span>
                            @endif
                            <a href="{{ route('hiking.show', [$enquiry->hikingTour->mountain, $enquiry->hikingTour->slug]) }}" target="_blank" class="package-link">
                                View Tour <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                    @else
                    <div class="info-grid">
                        <div class="info-item full-width">
                            <span class="info-label">Package</span>
                            <span class="info-value">{{ $enquiry->package ?? 'Not specified' }}</span>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
                
                <div class="info-section">
                    <h3 class="section-title">
                        <i class="bi bi-airplane"></i> Travel Details
                    </h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Adults</span>
                            <span class="info-value">{{ $enquiry->adults_count ?? $enquiry->travelers ?? '-' }}</span>
                        </div>
                        @if($enquiry->children_count !== null)
                        <div class="info-item">
                            <span class="info-label">Children</span>
                            <span class="info-value">{{ $enquiry->children_count }}</span>
                        </div>
                        @endif
                        @if($enquiry->arrival_date)
                        <div class="info-item">
                            <span class="info-label">Preferred Arrival</span>
                            <span class="info-value">{{ $enquiry->arrival_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($enquiry->duration)
                        <div class="info-item">
                            <span class="info-label">Trip Duration</span>
                            <span class="info-value">{{ $enquiry->duration }} Days</span>
                        </div>
                        @endif
                        @if($enquiry->travel_style)
                        <div class="info-item">
                            <span class="info-label">Travel Style</span>
                            <span class="info-value">{{ ucfirst($enquiry->travel_style) }}</span>
                        </div>
                        @endif
                        @if($enquiry->budget_min || $enquiry->budget_max)
                        <div class="info-item">
                            <span class="info-label">Budget Range</span>
                            <span class="info-value">
                                @if($enquiry->budget_min && $enquiry->budget_max)
                                    ${{ number_format($enquiry->budget_min) }} - ${{ number_format($enquiry->budget_max) }}
                                @elseif($enquiry->budget_min)
                                    From ${{ number_format($enquiry->budget_min) }}
                                @else
                                    Up to ${{ number_format($enquiry->budget_max) }}
                                @endif
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
                
                @if($enquiry->selected_activities || $enquiry->accommodation_preferences || $enquiry->is_visa_required !== null || $enquiry->has_airline_tickets !== null)
                <div class="info-section">
                    <h3 class="section-title">
                        <i class="bi bi-list-check"></i> Additional Preferences
                    </h3>
                    <div class="info-grid">
                        @if($enquiry->selected_activities)
                        <div class="info-item full-width">
                            <span class="info-label">Interested Activities</span>
                            <div class="activity-tags">
                                @foreach($enquiry->selected_activities as $activity)
                                    <span class="activity-tag">{{ ucfirst(str_replace('_', ' ', $activity)) }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        @if($enquiry->accommodation_preferences)
                        <div class="info-item full-width">
                            <span class="info-label">Accommodation Preferences</span>
                            <div class="activity-tags">
                                @foreach($enquiry->accommodation_preferences as $pref)
                                    <span class="activity-tag">{{ ucfirst($pref) }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        @if($enquiry->is_visa_required !== null)
                        <div class="info-item">
                            <span class="info-label">Visa Assistance</span>
                            <span class="info-value">
                                @if($enquiry->is_visa_required)
                                    <span class="badge-yes">Yes, needed</span>
                                @else
                                    <span class="badge-no">No</span>
                                @endif
                            </span>
                        </div>
                        @endif
                        @if($enquiry->has_airline_tickets !== null)
                        <div class="info-item">
                            <span class="info-label">Flights</span>
                            <span class="info-value">
                                @if($enquiry->has_airline_tickets)
                                    <span class="badge-yes">Booked</span>
                                @else
                                    <span class="badge-no">Not yet</span>
                                @endif
                            </span>
                        </div>
                        @endif
                        @if($enquiry->airline_arrival_flight)
                        <div class="info-item">
                            <span class="info-label">Arrival Flight</span>
                            <span class="info-value">{{ $enquiry->airline_arrival_flight }}</span>
                        </div>
                        @endif
                        @if($enquiry->airline_departure_flight)
                        <div class="info-item">
                            <span class="info-label">Departure Flight</span>
                            <span class="info-value">{{ $enquiry->airline_departure_flight }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
                
                @if($enquiry->special_requirements || $enquiry->message)
                <div class="info-section">
                    <h3 class="section-title">
                        <i class="bi bi-chat-left-text-fill"></i> Client Message
                    </h3>
                    @if($enquiry->special_requirements)
                    <div class="message-box">
                        <span class="message-label">Special Requirements / Dietary Restrictions</span>
                        <p class="message-text">{{ $enquiry->special_requirements }}</p>
                    </div>
                    @endif
                    @if($enquiry->message)
                    <div class="message-box">
                        <span class="message-label">Additional Message</span>
                        <p class="message-text">{{ $enquiry->message }}</p>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="enquiry-detail-sidebar">
        <div class="sidebar-card">
            <h3 class="sidebar-title">Status & Actions</h3>
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="status-form">
                @csrf
                @method('PUT')
                
                <div class="current-status status-badge status-badge--{{ $enquiry->status }}">
                    <i class="bi bi-circle-fill"></i>
                    {{ ucfirst($enquiry->status) }}
                </div>
                
                <div class="form-group">
                    <label>Change Status</label>
                    <select name="status" class="form-select">
                        <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="contacted" {{ $enquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="quoted" {{ $enquiry->status == 'quoted' ? 'selected' : '' }}>Quoted</option>
                        <option value="booked" {{ $enquiry->status == 'booked' ? 'selected' : '' }}>Booked</option>
                        <option value="lost" {{ $enquiry->status == 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Internal Notes</label>
                    <textarea name="notes" class="form-control" rows="4" placeholder="Add notes about this enquiry...">{{ $enquiry->notes ?? '' }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check2"></i> Update Status
                </button>
            </form>
            
            <div class="quick-actions">
                <a href="mailto:{{ $enquiry->email }}?subject=Re: Your Inquiry - BEST Safari Tanzania" class="quick-action-btn">
                    <i class="bi bi-envelope"></i> Send Email
                </a>
                <a href="tel:{{ $enquiry->phone }}" class="quick-action-btn">
                    <i class="bi bi-telephone"></i> Call Client
                </a>
            </div>
        </div>
        
        <div class="sidebar-card">
            <h3 class="sidebar-title">Timeline</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-date">{{ $enquiry->created_at->format('M d, Y g:i A') }}</span>
                        <span class="timeline-label">Enquiry Received</span>
                    </div>
                </div>
                @if($enquiry->first_contact_at)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-date">{{ $enquiry->first_contact_at->format('M d, Y g:i A') }}</span>
                        <span class="timeline-label">First Contact Made</span>
                    </div>
                </div>
                @endif
                @if($enquiry->status === 'quoted' || $enquiry->status === 'booked')
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-date">{{ $enquiry->updated_at->format('M d, Y g:i A') }}</span>
                        <span class="timeline-label">Status: {{ ucfirst($enquiry->status) }}</span>
                    </div>
                </div>
                @endif
                @if($enquiry->converted_at)
                <div class="timeline-item">
                    <div class="timeline-dot timeline-dot--success"></div>
                    <div class="timeline-content">
                        <span class="timeline-date">{{ $enquiry->converted_at->format('M d, Y g:i A') }}</span>
                        <span class="timeline-label">Converted to Booking</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <div class="sidebar-card sidebar-card--danger">
            <h3 class="sidebar-title">Danger Zone</h3>
            <p class="danger-text">Once you delete this enquiry, there is no going back.</p>
            <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Are you sure you want to delete this enquiry? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger w-100">
                    <i class="bi bi-trash me-1"></i> Delete Enquiry
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

<style>
.enquiry-detail-grid {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 24px;
    align-items: start;
}

.detail-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    overflow: hidden;
}

.detail-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    background: #f8f9fa;
    border-bottom: 1px solid #eee;
}

.enquiry-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 600;
}

.enquiry-type-badge--safari_booking { background: #e7f1ff; color: #0d6efd; }
.enquiry-type-badge--hiking_booking { background: #d1e7dd; color: #198754; }
.enquiry-type-badge--quote { background: #fff3cd; color: #ffc107; }
.enquiry-type-badge--general { background: #e2e3e5; color: #6c757d; }

.detail-date {
    font-size: 13px;
    color: #999;
}

.detail-card-body {
    padding: 24px;
}

.info-section {
    margin-bottom: 28px;
}

.info-section:last-child {
    margin-bottom: 0;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f0f0f0;
}

.section-title i {
    color: var(--brand-green);
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.info-item.full-width {
    grid-column: span 2;
}

.info-label {
    font-size: 12px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 14px;
    color: #1a1a1a;
    font-weight: 500;
}

.info-value a {
    color: var(--brand-green);
    text-decoration: none;
}

.info-value a:hover {
    text-decoration: underline;
}

.selected-package {
    display: flex;
    gap: 16px;
    padding: 16px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #eee;
}

.package-image {
    width: 120px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.package-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder-img {
    width: 100%;
    height: 100%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
}

.package-info {
    flex: 1;
}

.package-info h4 {
    font-size: 15px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.package-meta {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    color: #666;
    margin-right: 12px;
}

.package-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    color: var(--brand-green);
    text-decoration: none;
    margin-top: 8px;
}

.package-link:hover {
    text-decoration: underline;
}

.activity-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
}

.activity-tag {
    padding: 4px 12px;
    background: #e7f1ff;
    color: #0d6efd;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
}

.badge-yes {
    color: #198754;
    font-weight: 600;
}

.badge-no {
    color: #6c757d;
}

.message-box {
    padding: 16px;
    background: #f8f9fa;
    border-radius: 10px;
    border-left: 3px solid var(--brand-green);
    margin-bottom: 12px;
}

.message-box:last-child {
    margin-bottom: 0;
}

.message-label {
    display: block;
    font-size: 12px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.message-text {
    font-size: 14px;
    color: #1a1a1a;
    line-height: 1.6;
    margin: 0;
    white-space: pre-wrap;
}

.enquiry-detail-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: sticky;
    top: 24px;
}

.sidebar-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}

.sidebar-title {
    font-size: 15px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #eee;
}

.status-form .form-group {
    margin-bottom: 14px;
}

.status-form label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: #666;
    margin-bottom: 6px;
}

.status-form .form-select,
.status-form .form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid #e5e5e5;
    border-radius: 8px;
    font-size: 14px;
}

.current-status {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 16px;
}

.status-badge--pending { background: #fff3cd; color: #856404; }
.status-badge--contacted { background: #cff4fc; color: #055160; }
.status-badge--quoted { background: #e2e3e5; color: #383d41; }
.status-badge--booked { background: #d1e7dd; color: #0f5132; }
.status-badge--lost { background: #f8d7da; color: #842029; }

.quick-actions {
    display: flex;
    gap: 8px;
    margin-top: 16px;
}

.quick-action-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px;
    background: #f8f9fa;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    font-size: 13px;
    color: #666;
    text-decoration: none;
    transition: all 0.2s;
}

.quick-action-btn:hover {
    background: var(--brand-green);
    border-color: var(--brand-green);
    color: white;
}

.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 5px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e5e5e5;
}

.timeline-item {
    position: relative;
    padding-bottom: 16px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-dot {
    position: absolute;
    left: -18px;
    top: 4px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--brand-green);
    border: 2px solid white;
    box-shadow: 0 0 0 2px #e5e5e5;
}

.timeline-dot--success {
    background: #198754;
    box-shadow: 0 0 0 2px #a3cfbb;
}

.timeline-content {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.timeline-date {
    font-size: 12px;
    color: #999;
}

.timeline-label {
    font-size: 13px;
    color: #1a1a1a;
}

.sidebar-card--danger {
    border: 1px solid #f8d7da;
}

.danger-text {
    font-size: 13px;
    color: #666;
    margin-bottom: 12px;
}

@media (max-width: 1199px) {
    .enquiry-detail-grid {
        grid-template-columns: 1fr;
    }
    
    .enquiry-detail-sidebar {
        position: static;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .info-item.full-width {
        grid-column: span 1;
    }
    
    .selected-package {
        flex-direction: column;
    }
    
    .package-image {
        width: 100%;
        height: 160px;
    }
}
</style>