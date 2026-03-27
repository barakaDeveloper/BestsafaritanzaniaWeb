<div class="hiking-card">
    <div class="card-image">
        <img src="{{ $tour->image ? asset($tour->image) : asset('images/Packages-images/mount-kilimanjaro-Hiking.jpeg') }}" alt="{{ $tour->title }}">
        <div class="card-badges">
            @if($tour->tour_type === 'group')
            <span class="badge group"><i class="fas fa-users"></i> Group</span>
            @elseif($tour->tour_type === 'private')
            <span class="badge private"><i class="fas fa-user"></i> Private</span>
            @endif
            @if($tour->is_featured)
            <span class="badge featured"><i class="fas fa-star"></i> Popular</span>
            @endif
        </div>
    </div>
    <div class="card-content">
        <div class="card-meta">
            <span class="duration"><i class="fas fa-clock"></i> {{ $tour->duration_days }} Days</span>
            <span class="difficulty"><i class="fas fa-mountain"></i> {{ $tour->difficulty ?? 'Moderate' }}</span>
        </div>
        <h3 class="card-title">{{ $tour->title }}</h3>
        <p class="card-subtitle">{{ $tour->subtitle }}</p>
        <div class="card-highlights">
            @if($tour->highlights && count($tour->highlights) > 0)
                @foreach(array_slice($tour->highlights, 0, 3) as $highlight)
                <span class="highlight-tag">{{ $highlight }}</span>
                @endforeach
            @endif
        </div>
        <div class="card-pricing">
            @if($tour->pricing && isset($tour->pricing['group']))
            <div class="price-item">
                <span class="price-label">Group:</span>
                <span class="price-value">${{ number_format($tour->pricing['group']) }}</span>
            </div>
            @endif
            @if($tour->pricing && isset($tour->pricing['private']))
            <div class="price-item">
                <span class="price-label">Private:</span>
                <span class="price-value">${{ number_format($tour->pricing['private']) }}</span>
            </div>
            @endif
        </div>
        <a href="{{ route('hiking.show', ['mountain' => $tour->mountain, 'slug' => $tour->slug]) }}" class="btn btn-default-outline btn-block">View Details</a>
    </div>
</div>