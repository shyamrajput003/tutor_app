<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Course</th>
                <th>Category</th>
                <th>Instructor</th>
                <th>Price</th>
                <th>Students</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                @php
                    $isTrashed = !is_null($course->deleted_at);
                @endphp
                
                <tr class="{{ $isTrashed ? 'table-danger' : '' }}">
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $course->id }}">
                    </td>
                    <td>#{{ $course->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2">
                                <img src="{{ $course->thumbnail_url }}" 
                                     alt="{{ $course->title }}" class="rounded" width="50" height="40" style="object-fit: cover;">
                            </div>
                            <div>
                                <strong>{{ Str::limit($course->title, 40) }}</strong>
                                @if($isTrashed)
                                    <span class="badge bg-danger ms-1">Trashed</span>
                                @endif
                                <div class="small text-muted">
                                    {{ Str::limit($course->short_description ?? $course->description, 50) }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $course->category->name ?? 'N/A' }}</td>
                    <td>{{ $course->teacher->name ?? 'N/A' }}</td>
                    <td>
                        @if($course->is_free)
                            <span class="badge bg-success">FREE</span>
                        @else
                            <strong>₹{{ number_format($course->price, 2) }}</strong>
                            @if($course->discount_price)
                                <div class="small">
                                    <del>₹{{ number_format($course->price, 2) }}</del>
                                    <span class="text-danger">({{ $course->discount_percentage }}% OFF)</span>
                                </div>
                            @endif
                        @endif
                    </td>
                    <td>
                        <div class="small text-center">
                            <div class="fw-bold">{{ number_format($course->total_students ?? 0) }}</div>
                            <div class="text-muted">students</div>
                        </div>
                    </td>
                    <td>
                        @if(!$isTrashed)
                            <span class="badge {{ $course->status ? 'bg-success' : 'bg-danger' }} status-badge" 
                                  data-id="{{ $course->id }}" style="cursor: pointer;">
                                {{ $course->status ? 'Active' : 'Inactive' }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Deleted</span>
                        @endif
                    </td>
                    <td>
                        @if(!$isTrashed)
                            <span class="badge {{ $course->is_featured ? 'bg-warning' : 'bg-secondary' }} toggle-featured" 
                                  data-id="{{ $course->id }}" style="cursor: pointer;">
                                <i class="fas {{ $course->is_featured ? 'fa-star' : 'fa-star-o' }}"></i>
                                {{ $course->is_featured ? 'Featured' : 'Not Featured' }}
                            </span>
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </td>
                    <td class="action-buttons">
                        @if($isTrashed)
                            <button class="btn btn-sm btn-success restore-btn" data-id="{{ $course->id }}" title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $course->id }}" data-force="true" title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <a href="{{ route('admin.courses.show', $course->id) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button"
                                    class="btn btn-sm btn-success course-payments-btn"
                                    data-id="{{ $course->id }}"
                                    data-title="{{ $course->title }}"
                                    title="Payments">
                                <i class="fas fa-rupee-sign"></i>
                            </button>
                            <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $course->id }}" title="Move to Trash">
                                <i class="fas fa-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-book fa-3x mb-3"></i>
                            <h5>No courses found</h5>
                            <p>Try adjusting your filters</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($courses->hasPages())
    <div class="mt-3">
        {{ $courses->links('vendor.pagination') }}
    </div>
@endif