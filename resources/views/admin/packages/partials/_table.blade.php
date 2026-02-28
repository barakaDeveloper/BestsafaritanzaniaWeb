@if($packages->count())
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="packagesTable">
            <thead>
                <tr>
                    <th style="width:64px;">Image</th>
                    <th>Package Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th style="width:150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($packages as $package)
                    <tr>
                        <td>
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
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <a href="{{ route('admin.packages.edit', $package) }}"
                                   class="fw-600 text-dark text-decoration-none" style="font-size:.875rem;">
                                    {{ $package->name }}
                                </a>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;">
                                    {{ Str::limit($package->description, 55) }}
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($package->category)
                                <span class="badge bg-info">{{ $package->category->name }}</span>
                            @else
                                <span class="text-muted" style="font-size:.8rem;">Uncategorized</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-700" style="font-size:.9rem; color:var(--primary);">
                                ${{ number_format($package->price, 2) }}
                            </span>
                        </td>
                        <td>
                            <span class="d-flex align-items-center gap-1" style="font-size:.82rem;">
                                <i class="bi bi-clock text-muted"></i>
                                {{ $package->duration_days ?? 'N/A' }} days
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $package->active ? 'success' : 'secondary' }}">
                                <i class="bi bi-circle-fill me-1" style="font-size:.35rem;vertical-align:middle;"></i>
                                {{ $package->active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.packages.edit', $package) }}"
                                   class="btn btn-sm btn-warning btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="d-inline"
                                      id="delete-form-{{ $package->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete"
                                            onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $package->id }}'), '{{ addslashes($package->name) }}');">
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
            <i class="bi bi-suitcase"></i>
        </div>
        <h5>No packages found</h5>
        <p>
            @if(request('search') || request('category'))
                Try adjusting your search or filter.
            @else
                Start by adding your first safari package.
            @endif
        </p>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Package
        </a>
    </div>
@endif
