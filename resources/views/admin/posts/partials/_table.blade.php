@if($posts->count())
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="postsTable">
            <thead>
                <tr>
                    <th style="width:64px;">Image</th>
                    <th>Post Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Published Date</th>
                    <th style="width:150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}"
                                     alt="{{ $post->title }}"
                                     class="table-img"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="table-img-placeholder" style="display:none;">
                                    <i class="bi bi-file-text"></i>
                                </div>
                            @elseif($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}"
                                     alt="{{ $post->title }}"
                                     class="table-img"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="table-img-placeholder" style="display:none;">
                                    <i class="bi bi-file-text"></i>
                                </div>
                            @else
                                <div class="table-img-placeholder">
                                    <i class="bi bi-file-text"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="fw-600 text-dark text-decoration-none" style="font-size:.875rem;">
                                    {{ $post->title }}
                                </a>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;">
                                    {{ Str::limit(strip_tags($post->content), 55) }}
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($post->category)
                                <span class="badge bg-info">{{ $post->category->name }}</span>
                            @else
                                <span class="text-muted" style="font-size:.8rem;">Uncategorized</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:26px;height:26px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.6rem;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($post->author->name ?? 'U', 0, 1)) }}
                                </div>
                                <span style="font-size:.82rem;">{{ $post->author->name ?? 'Unknown' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $post->published ? 'success' : 'warning' }}">
                                <i class="bi bi-circle-fill me-1" style="font-size:.35rem;vertical-align:middle;"></i>
                                {{ $post->published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td>
                            @if($post->published_at)
                                <span class="text-muted" style="font-size:.8rem;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $post->published_at->format('M d, Y') }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size:.8rem;">
                                    <i class="bi bi-pencil me-1"></i>Not published
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="btn btn-sm btn-warning btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="d-inline"
                                      id="delete-form-{{ $post->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Delete"
                                            onclick="event.preventDefault(); confirmDelete(document.getElementById('delete-form-{{ $post->id }}'), '{{ addslashes($post->title) }}');">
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
            <i class="bi bi-file-richtext"></i>
        </div>
        <h5>No posts found</h5>
        <p>
            @if(request('search') || request('category') || request('status'))
                Try adjusting your search or filter.
            @else
                Start writing your first blog post.
            @endif
        </p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Write Post
        </a>
    </div>
@endif
