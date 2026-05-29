<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Requirement</th>
                <th>Contact</th>
                <th>Details</th>
                <th>Mode/Location</th>
                <th>Fee</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requirements as $requirement)
                @php
                    $isTrashed = !is_null($requirement->deleted_at);
                @endphp
                
                <tr class="{{ $isTrashed ? 'table-danger' : '' }}">
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $requirement->id }}">
                    </td>
                    <td>#{{ $requirement->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2 bg-light rounded-circle p-2">
                                <i class="fas fa-user-graduate text-primary"></i>
                            </div>
                            <div>
                                <strong>{{ $requirement->name }}</strong>
                                @if($isTrashed)
                                    <span class="badge bg-danger ms-1">Trashed</span>
                                @endif
                                <div class="small text-muted">
                                    <i class="fas fa-clock"></i> {{ $requirement->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div><i class="fas fa-phone fa-fw"></i> {{ $requirement->mobile_no }}</div>
                            @if($requirement->email)
                                <div><i class="fas fa-envelope fa-fw"></i> {{ $requirement->email }}</div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            @if($requirement->class_grade_course)
                                <div><strong>Class:</strong> {{ $requirement->class_grade_course }}</div>
                            @endif
                            @if($requirement->subject)
                                <div><strong>Subject:</strong> {{ Str::limit($requirement->subject, 20) }}</div>
                            @endif
                            @if($requirement->timings_slot)
                                <div><i class="far fa-clock"></i> {{ $requirement->timings_slot }}</div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div>
                                @if($requirement->mode == 'online')
                                    <span class="badge bg-info"><i class="fas fa-video"></i> Online</span>
                                @else
                                    <span class="badge bg-primary"><i class="fas fa-map-marker-alt"></i> Offline</span>
                                    <div class="mt-1 text-muted">
                                        {{ $requirement->location }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="fw-bold text-success">{{ $requirement->formatted_fee_range }}</span>
                    </td>
                    <td>
                        @if($requirement->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($requirement->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                        
                        @if($requirement->reviewed_by)
                            <div class="small text-muted mt-1">
                                by {{ $requirement->reviewer->name ?? 'Admin' }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($requirement->is_featured)
                            <span class="badge bg-warning featured-toggle" 
                                  data-id="{{ $requirement->id }}" 
                                  style="cursor: pointer;">
                                <i class="fas fa-star"></i> Featured
                            </span>
                        @else
                            <span class="badge bg-secondary featured-toggle" 
                                  data-id="{{ $requirement->id }}" 
                                  style="cursor: pointer;">
                                <i class="far fa-star"></i> Not Featured
                            </span>
                        @endif
                    </td>
                    <td class="action-buttons">
                        @if($isTrashed)
                            <!-- Trashed Actions -->
                            <a href="{{ route('admin.requirements.show', $requirement->id) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-success restore-btn" 
                                    data-id="{{ $requirement->id }}" 
                                    title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" 
                                    data-id="{{ $requirement->id }}" 
                                    data-force="true" 
                                    title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <!-- Active Actions -->
                            <a href="{{ route('admin.requirements.show', $requirement->id) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button"
                                    class="btn btn-sm btn-success requirement-payments-btn"
                                    data-id="{{ $requirement->id }}"
                                    data-title="{{ $requirement->name }}"
                                    title="Payments">
                                <i class="fas fa-rupee-sign"></i>
                            </button>
                            <a href="{{ route('admin.requirements.edit', $requirement->id) }}" 
                               class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            @if($requirement->status == 'pending')
                                <button class="btn btn-sm btn-success approve-btn" 
                                        data-id="{{ $requirement->id }}" 
                                        title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-sm btn-danger reject-btn" 
                                        data-id="{{ $requirement->id }}" 
                                        title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                            
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-sm btn-secondary dropdown-toggle" 
                                        type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="fas fa-cog"></i>
                                </button>
                                <div class="dropdown-menu">
                                    @if($requirement->status != 'approved')
                                        <button class="dropdown-item approve-btn" data-id="{{ $requirement->id }}">
                                            <i class="fas fa-check-circle me-2 text-success"></i>Approve
                                        </button>
                                    @endif
                                    @if($requirement->status != 'rejected')
                                        <button class="dropdown-item reject-btn" data-id="{{ $requirement->id }}">
                                            <i class="fas fa-times-circle me-2 text-danger"></i>Reject
                                        </button>
                                    @endif
                                    <div class="dropdown-divider"></div>
                                    <button class="dropdown-item delete-btn" data-id="{{ $requirement->id }}">
                                        <i class="fas fa-trash me-2"></i>Move to Trash
                                    </button>
                                </div>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                            <h5>No requirements found</h5>
                            <p>Try adjusting your filters</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($requirements->hasPages())
    <div class="mt-3">
        {{ $requirements->appends(request()->query())->links() }}
    </div>
@endif