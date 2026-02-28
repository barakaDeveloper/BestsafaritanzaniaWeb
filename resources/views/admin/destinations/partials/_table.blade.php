@if($destinations->count())
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:64px;">Image</th>
                    <th>Destination</th>
                    <th>Category</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th style="width:150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($destinations as $destination)
                    <tr>
                        <td>
                            @if($destination->image)
                                <img src="{{ asset('storage/' . $destination->image) }}"
                                     alt="{{ $destination->name }}"
                                     class="table-img"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="table-img-placeholder" style="display:none;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @else
                                <div class="table-img-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <a href="{{ route('admin.destinations.edit', $destination) }}"
                                   class="fw-600 text-dark text-decoration-none" style="font-size:.875rem;">
                                    {{ $destination->name }}
                                </a>
                                @if($destination->excerpt)
                                    <div class="text-muted" style="font-size:.75rem; margin-top:2px;">
                                        {{ Str::limit($destination->excerpt, 60) }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($destination->category)
                                <span class="badge bg-info">{{ $destination->category->name }}</span>
                            @else
                                <span class="text-muted" style="font-size:.8rem;">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-600" style="font-size:.875rem;">
                                <i class="bi bi-eye text-muted me-1" style="font-size:.75rem;"></i>{{ number_format($destination->views ?? 0) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $destination->active ? 'success' : 'danger' }}">
                                <i class="bi bi-circle-fill me-1" style="font-size:.35rem;vertical-align:middle;"></i>
                                {{ $destination->active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted" style="font-size:.8rem;">
                                <i class="bi bi-clock me-1"></i>{{ $destination->updated_at->format('M d, Y') }}
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.destinations.edit', $destination) }}"
                                   class="btn btn-sm btn-warning btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('destinations.show', $destination->slug) }}"
                                   class="btn btn-sm btn-outline-secondary btn-icon" target="_blank" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('admin.destinations.destroy', $destination) }}"
                                      method="POST" class="d-inline"
                                      id="delete-form-{{ $destination->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete"
                                            onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $destination->id }}'), '{{ addslashes($destination->name) }}');">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-geo-alt"></i>
        </div>
        <h5>No destinations found</h5>
        <p>
            @if(request('search') || request('category'))
                Try adjusting your search or filter.
            @else
                Start by adding your first destination.
            @endif
        </p>
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Destination
        </a>
    </div>
@endif
