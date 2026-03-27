@extends('admin.layout')

@section('title', 'Client Enquiries')

@push('scripts')
<script>
function toggleDropdown(btn) {
    const menu = btn.nextElementSibling;
    menu.classList.toggle('show');
}

document.addEventListener('click', function(e) {
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(menu => {
        if (!menu.contains(e.target) && !menu.previousElementSibling.contains(e.target)) {
            menu.classList.remove('show');
        }
    });
});
</script>
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Client Enquiries</h1>
        <p>Manage all booking requests, quotes, and inquiries from clients</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('admin.enquiries.export') }}" class="btn btn-outline-secondary">
            <i class="bi bi-download me-1"></i> Export
        </a>
    </div>
</div>

<div class="enquiry-stats-grid">
    <a href="{{ route('admin.enquiries.index') }}" class="enquiry-stat-card enquiry-stat-card--total {{ !$request->status && !$request->inquiry_type ? 'active' : '' }}">
        <div class="stat-card-main">
            <div class="stat-icon stat-icon--total">
                <i class="bi bi-inbox-fill"></i>
            </div>
            <div class="stat-content">
                <span class="stat-number">{{ $statusCounts['total'] }}</span>
                <span class="stat-label">Total Enquiries</span>
            </div>
        </div>
        <div class="stat-card-accent">
            <span>View All</span>
            <i class="bi bi-arrow-right"></i>
        </div>
    </a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'pending']) }}" class="enquiry-stat-card {{ $request->status == 'pending' ? 'active' : '' }}">
        <div class="stat-icon stat-icon--pending">
            <i class="bi bi-clock"></i>
        </div>
        <div class="stat-content">
            <span class="stat-number">{{ $statusCounts['pending'] }}</span>
            <span class="stat-label">Pending</span>
        </div>
    </a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'contacted']) }}" class="enquiry-stat-card {{ $request->status == 'contacted' ? 'active' : '' }}">
        <div class="stat-icon stat-icon--contacted">
            <i class="bi bi-person-check"></i>
        </div>
        <div class="stat-content">
            <span class="stat-number">{{ $statusCounts['contacted'] }}</span>
            <span class="stat-label">Contacted</span>
        </div>
    </a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'quoted']) }}" class="enquiry-stat-card {{ $request->status == 'quoted' ? 'active' : '' }}">
        <div class="stat-icon stat-icon--quoted">
            <i class="bi bi-file-earmark-text"></i>
        </div>
        <div class="stat-content">
            <span class="stat-number">{{ $statusCounts['quoted'] }}</span>
            <span class="stat-label">Quoted</span>
        </div>
    </a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'booked']) }}" class="enquiry-stat-card {{ $request->status == 'booked' ? 'active' : '' }}">
        <div class="stat-icon stat-icon--booked">
            <i class="bi bi-check-circle"></i>
        </div>
        <div class="stat-content">
            <span class="stat-number">{{ $statusCounts['booked'] }}</span>
            <span class="stat-label">Booked</span>
        </div>
    </a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'lost']) }}" class="enquiry-stat-card {{ $request->status == 'lost' ? 'active' : '' }}">
        <div class="stat-icon stat-icon--lost">
            <i class="bi bi-x-circle"></i>
        </div>
        <div class="stat-content">
            <span class="stat-number">{{ $statusCounts['lost'] }}</span>
            <span class="stat-label">Lost</span>
        </div>
    </a>
</div>

<div class="enquiry-filters">
    <form method="GET" action="{{ route('admin.enquiries.index') }}" class="filter-form">
        <div class="filter-row">
            <div class="filter-group filter-group--search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" placeholder="Search by name, email, phone..." value="{{ $request->search ?? '' }}">
            </div>
            <div class="filter-group">
                <select name="inquiry_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="safari_booking" {{ $request->inquiry_type == 'safari_booking' ? 'selected' : '' }}>Safari Booking</option>
                    <option value="hiking_booking" {{ $request->inquiry_type == 'hiking_booking' ? 'selected' : '' }}>Hiking Booking</option>
                    <option value="quote" {{ $request->inquiry_type == 'quote' ? 'selected' : '' }}>Quote Request</option>
                    <option value="general" {{ $request->inquiry_type == 'general' ? 'selected' : '' }}>General</option>
                </select>
            </div>
            <div class="filter-group">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="contacted" {{ $request->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="quoted" {{ $request->status == 'quoted' ? 'selected' : '' }}>Quoted</option>
                    <option value="booked" {{ $request->status == 'booked' ? 'selected' : '' }}>Booked</option>
                    <option value="lost" {{ $request->status == 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter"></i> Filter
                </button>
                @if($request->anyFilled(['search', 'status', 'inquiry_type']))
                    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<div class="enquiries-list">
    @forelse($enquiries as $enquiry)
    <div class="enquiry-card">
        <div class="enquiry-card-header">
            <div class="enquiry-type-badge enquiry-type-badge--{{ $enquiry->inquiry_type ?? 'general' }}">
                @if(($enquiry->inquiry_type ?? 'general') === 'safari_booking')
                    <i class="bi bi-truck"></i> Safari
                @elseif(($enquiry->inquiry_type ?? 'general') === 'hiking_booking')
                    <i class="bi bimountain"></i> Hiking
                @elseif(($enquiry->inquiry_type ?? 'general') === 'quote')
                    <i class="bi bi-file-earmark-text"></i> Quote
                @else
                    <i class="bi bi-chat-dots"></i> General
                @endif
            </div>
            <span class="enquiry-date">{{ $enquiry->created_at->format('M d, Y \a\t g:i A') }}</span>
        </div>
        
        <div class="enquiry-card-body">
            <div class="enquiry-client">
                <div class="client-avatar">
                    {{ strtoupper(substr($enquiry->name, 0, 2)) }}
                </div>
                <div class="client-info">
                    <h4 class="client-name">{{ $enquiry->name }}</h4>
                    <div class="client-contact">
                        <span><i class="bi bi-envelope"></i> {{ $enquiry->email }}</span>
                        <span><i class="bi bi-telephone"></i> {{ $enquiry->phone }}</span>
                        @if($enquiry->country)
                            <span><i class="bi bi-globe"></i> {{ $enquiry->country }}</span>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="enquiry-details">
                @if($enquiry->package || $enquiry->package_id)
                <div class="detail-item">
                    <span class="detail-label">Package</span>
                    <span class="detail-value">{{ $enquiry->package }}</span>
                </div>
                @endif
                <div class="detail-item">
                    <span class="detail-label">Travelers</span>
                    <span class="detail-value">{{ $enquiry->adults_count ?? $enquiry->travelers ?? 0 }} Adults{{ $enquiry->children_count ? ', ' . $enquiry->children_count . ' Children' : '' }}</span>
                </div>
                @if($enquiry->arrival_date)
                <div class="detail-item">
                    <span class="detail-label">Arrival</span>
                    <span class="detail-value">{{ $enquiry->arrival_date->format('M d, Y') }}</span>
                </div>
                @endif
                @if($enquiry->duration)
                <div class="detail-item">
                    <span class="detail-label">Duration</span>
                    <span class="detail-value">{{ $enquiry->duration }} days</span>
                </div>
                @endif
                @if($enquiry->travel_style)
                <div class="detail-item">
                    <span class="detail-label">Style</span>
                    <span class="detail-value">{{ ucfirst($enquiry->travel_style) }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <div class="enquiry-card-footer">
            <div class="enquiry-status enquiry-status--{{ $enquiry->status }}">
                {{ ucfirst($enquiry->status) }}
            </div>
            <div class="enquiry-actions">
                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i> View Details
                </a>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" onclick="toggleDropdown(this)">
                        <i class="bi bi-gear"></i> Settings
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST" class="dropdown-item-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="contacted">
                                <button type="submit" class="dropdown-item"><i class="bi bi-person-check me-2"></i>Mark Contacted</button>
                            </form>
                        </li>
                        <li>
                            <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST" class="dropdown-item-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="quoted">
                                <button type="submit" class="dropdown-item"><i class="bi bi-file-earmark-text me-2"></i>Mark Quoted</button>
                            </form>
                        </li>
                        <li>
                            <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST" class="dropdown-item-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="booked">
                                <button type="submit" class="dropdown-item"><i class="bi bi-check-circle me-2"></i>Mark Booked</button>
                            </form>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h3>No Enquiries Found</h3>
        <p>There are no enquiries matching your filters.</p>
        @if($request->anyFilled(['search', 'status', 'inquiry_type']))
            <a href="{{ route('admin.enquiries.index') }}" class="btn btn-primary">Clear Filters</a>
        @endif
    </div>
    @endforelse
</div>

@if($enquiries->hasPages())
<div class="pagination-wrapper">
    {{ $enquiries->links() }}
</div>
@endif

@endsection

<style>
.enquiry-stats-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}

.enquiry-stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: white;
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: all 0.2s;
    text-decoration: none;
    color: inherit;
}

.enquiry-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.enquiry-stat-card.active {
    background: var(--brand-green);
    color: white;
}

.stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.stat-icon--total { background: #e7f1ff; color: #0d6efd; }
.stat-icon--pending { background: #fff3cd; color: #ffc107; }
.stat-icon--contacted { background: #cff4fc; color: #0dcaf0; }
.stat-icon--quoted { background: #e2e3e5; color: #6c757d; }
.stat-icon--booked { background: #d1e7dd; color: #198754; }
.stat-icon--lost { background: #f8d7da; color: #dc3545; }

.enquiry-stat-card.active .stat-icon {
    background: rgba(255,255,255,0.2);
    color: white;
}

.stat-content {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 22px;
    font-weight: 700;
    line-height: 1;
}

.stat-label {
    font-size: 12px;
    color: #666;
    margin-top: 2px;
}

.enquiry-stat-card.active .stat-label {
    color: rgba(255,255,255,0.8);
}

.enquiry-filters {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.filter-form {
    width: 100%;
}

.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
}

.filter-group {
    position: relative;
}

.filter-group--search {
    flex: 1;
    min-width: 200px;
}

.filter-group--search i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

.filter-group--search input {
    width: 100%;
    padding: 10px 14px 10px 40px;
    border: 1.5px solid #e5e5e5;
    border-radius: 8px;
    font-size: 14px;
}

.filter-group--search input:focus {
    border-color: var(--brand-green);
    outline: none;
}

.filter-group .form-select {
    padding: 10px 36px 10px 14px;
    border: 1.5px solid #e5e5e5;
    border-radius: 8px;
    font-size: 14px;
    min-width: 160px;
}

.filter-actions {
    display: flex;
    gap: 8px;
    margin-left: auto;
}

.enquiries-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.enquiry-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    overflow: hidden;
    transition: all 0.2s;
}

.enquiry-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.enquiry-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #eee;
}

.enquiry-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.enquiry-type-badge--safari_booking { background: #e7f1ff; color: #0d6efd; }
.enquiry-type-badge--hiking_booking { background: #d1e7dd; color: #198754; }
.enquiry-type-badge--quote { background: #fff3cd; color: #ffc107; }
.enquiry-type-badge--general { background: #e2e3e5; color: #6c757d; }

.enquiry-date {
    font-size: 13px;
    color: #999;
}

.enquiry-card-body {
    padding: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
}

.enquiry-client {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 280px;
}

.client-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--brand-green) 0%, #4a9343 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 600;
    flex-shrink: 0;
}

.client-info {
    flex: 1;
}

.client-name {
    font-size: 16px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 4px;
}

.client-contact {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 13px;
    color: #666;
}

.client-contact span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.client-contact i {
    color: #999;
}

.enquiry-details {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: center;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.detail-label {
    font-size: 11px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    font-size: 14px;
    font-weight: 500;
    color: #1a1a1a;
}

.enquiry-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    background: #f8f9fa;
    border-top: 1px solid #eee;
}

.enquiry-status {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.enquiry-status--pending { background: #fff3cd; color: #856404; }
.enquiry-status--contacted { background: #cff4fc; color: #055160; }
.enquiry-status--quoted { background: #e2e3e5; color: #383d41; }
.enquiry-status--booked { background: #d1e7dd; color: #0f5132; }
.enquiry-status--lost { background: #f8d7da; color: #842029; }

.enquiry-actions {
    display: flex;
    gap: 8px;
}

.dropdown-item-update {
    padding: 0;
}

.dropdown-item-update button {
    background: none;
    border: none;
    padding: 8px 16px;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.dropdown-item-update button:hover {
    background: #f8f9fa;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.empty-state i {
    font-size: 48px;
    color: #ccc;
    margin-bottom: 16px;
}

.empty-state h3 {
    font-size: 18px;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.empty-state p {
    color: #666;
    margin-bottom: 20px;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}

@media (max-width: 1199px) {
    .enquiry-stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 767px) {
    .enquiry-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group--search {
        width: 100%;
    }
    
    .filter-actions {
        width: 100%;
        margin-left: 0;
    }
    
    .filter-actions .btn {
        flex: 1;
    }
    
    .enquiry-card-body {
        flex-direction: column;
    }
    
    .enquiry-client {
        min-width: 100%;
    }
    
    .enquiry-card-footer {
        flex-direction: column;
        gap: 12px;
    }
}

/* Featured Total Card */
.enquiry-stat-card--featured {
    background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);
    color: white;
    position: relative;
    overflow: hidden;
}

.enquiry-stat-card--featured::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.5;
}

.enquiry-stat-card--featured:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.enquiry-stat-card--featured .stat-icon {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.2);
}

.enquiry-stat-card--featured .stat-number {
    font-size: 32px;
    color: white;
}

.enquiry-stat-card--featured .stat-label {
    color: rgba(255,255,255,0.8);
}

.enquiry-stat-card--featured.active {
    background: linear-gradient(135deg, var(--brand-green) 0%, #2d7a3b 100%);
}

.stat-badge {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.5;
    font-size: 14px;
}

.enquiry-stat-card--featured:hover .stat-badge {
    opacity: 1;
    animation: bounce-right 0.5s ease;
}

@keyframes bounce-right {
    0% { transform: translateY(-50%) translateX(0); }
    50% { transform: translateY(-50%) translateX(5px); }
    100% { transform: translateY(-50%) translateX(0); }
}

/* Dropdown Fix */
.enquiry-actions .dropdown {
    position: relative;
}

.enquiry-actions .dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    z-index: 1000;
    min-width: 180px;
    padding: 8px 0;
    margin: 4px 0 0;
    background: white;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    border: 1px solid #eee;
    animation: dropdown-appear 0.2s ease;
}

@keyframes dropdown-appear {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.enquiry-actions .dropdown-menu.show {
    display: block;
}

.enquiry-actions .dropdown-item {
    display: block;
    width: 100%;
    padding: 10px 16px;
    clear: both;
    font-weight: 400;
    color: #333;
    text-align: left;
    background: none;
    border: none;
    cursor: pointer;
    text-decoration: none;
}

.enquiry-actions .dropdown-item:hover {
    background: #f8f9fa;
    color: var(--brand-green);
}

.enquiry-actions .dropdown-item.text-danger {
    color: #dc3545;
}

.enquiry-actions .dropdown-item.text-danger:hover {
    background: #fff5f5;
    color: #dc3545;
}

.enquiry-actions .dropdown-divider {
    height: 1px;
    margin: 8px 0;
    overflow: hidden;
    background: #eee;
}

/* Fix button z-index */
.enquiry-actions .btn-outline-secondary {
    position: relative;
    z-index: 1;
}

/* Featured Total Card - More Prominent */
.enquiry-stat-card--total {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    border: 2px solid #e94560;
    position: relative;
    overflow: hidden;
    min-width: 200px;
}

.enquiry-stat-card--total::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 120px;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(233, 69, 96, 0.15));
    pointer-events: none;
}

.enquiry-stat-card--total:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(233, 69, 96, 0.3);
    border-color: #e94560;
}

.enquiry-stat-card--total .stat-icon {
    background: rgba(233, 69, 96, 0.2);
    border: 1px solid rgba(233, 69, 96, 0.4);
    color: #e94560;
    width: 52px;
    height: 52px;
    font-size: 24px;
}

.enquiry-stat-card--total .stat-content {
    display: flex;
    flex-direction: column;
}

.enquiry-stat-card--total .stat-number {
    font-size: 36px;
    font-weight: 800;
    color: #fff;
    line-height: 1;
    text-shadow: 0 2px 10px rgba(233, 69, 96, 0.3);
}

.enquiry-stat-card--total .stat-label {
    font-size: 14px;
    font-weight: 600;
    color: rgba(255,255,255,0.85);
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.enquiry-stat-card--total .stat-card-main {
    display: flex;
    align-items: center;
    gap: 14px;
}

.enquiry-stat-card--total .stat-card-accent {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: rgba(255,255,255,0.7);
    margin-top: 8px;
    transition: all 0.2s ease;
}

.enquiry-stat-card--total:hover .stat-card-accent {
    color: #e94560;
    gap: 10px;
}

.enquiry-stat-card--total.active {
    background: linear-gradient(135deg, #e94560 0%, #c73e54 100%);
    border-color: #e94560;
}

.enquiry-stat-card--total.active .stat-card-accent {
    display: none;
}
</style>
