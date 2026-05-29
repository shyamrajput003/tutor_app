<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Teacher</th>
                <th>Qualification</th>
                <th>Experience</th>
                <th>Test Series</th>
                <th>Status</th>
                <th>Approval</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachers as $teacher)
                @php
                    $isTrashed = !is_null($teacher->deleted_at);
                @endphp
                
                <tr class="{{ $isTrashed ? 'table-danger' : '' }}">
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $teacher->id }}">
                    </td>
                    <td>#{{ $teacher->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2">
                                <img src="{{ $teacher->getAvatarUrl() }}" 
                                     alt="{{ $teacher->name }}" class="rounded-circle" width="40">
                            </div>
                            <div>
                                <strong>{{ $teacher->name }}</strong>
                                @if($isTrashed)
                                    <span class="badge bg-danger ms-1">Trashed</span>
                                @endif
                                <div class="small text-muted">
                                    {{ $teacher->email }}
                                    @if($teacher->phone)
                                        <div><i class="fas fa-phone fa-fw"></i> {{ $teacher->phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div><strong>Qualification:</strong> {{ $teacher->qualification ?? 'N/A' }}</div>
                            <div><strong>Specialization:</strong> {{ $teacher->specialization ?? 'N/A' }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div class="fw-bold">{{ $teacher->experience ?? 0 }} years</div>
                            <div class="text-muted">{{ $teacher->experience_level }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div class="d-flex justify-content-between">
                                <span>Total:</span>
                                <span class="fw-bold">{{ $teacher->total_test_series ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Active:</span>
                                <span class="text-success fw-bold">{{ $teacher->active_test_series ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Pending:</span>
                                <span class="text-warning fw-bold">{{ $teacher->pending_test_series ?? 0 }}</span>
                            </div>
                            @if($teacher->total_questions > 0)
                                <div class="d-flex justify-content-between">
                                    <span>Questions:</span>
                                    <span class="text-muted">{{ $teacher->total_questions }}</span>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $teacher->is_active ? 'bg-success' : 'bg-danger' }} status-badge" 
                              data-id="{{ $teacher->id }}" style="cursor: pointer;">
                            {{ $teacher->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        @if(!$teacher->is_approved && !$isTrashed)
                            <span class="badge bg-warning approval-badge" data-id="{{ $teacher->id }}" style="cursor: pointer;">
                                Pending
                            </span>
                            <button class="btn btn-sm btn-success quick-approve-btn mt-1" 
                                    data-id="{{ $teacher->id }}" 
                                    title="Quick Approve">
                                <i class="fas fa-check"></i>
                            </button>
                        @else
                            <span class="badge {{ $teacher->is_approved ? 'bg-success' : 'bg-warning' }} approval-badge" 
                                  data-id="{{ $teacher->id }}" style="cursor: pointer;">
                                {{ $teacher->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="small">
                            <div>{{ $teacher->created_at->format('d M, Y') }}</div>
                            <div class="text-muted">{{ $teacher->created_at->diffForHumans() }}</div>
                            @if($teacher->approved_at)
                                <div class="text-success">
                                    <small>Approved: {{ $teacher->approved_at->format('d M') }}</small>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td class="action-buttons">
                        @if($isTrashed)
                            <!-- Trashed Actions -->
                            <a href="{{ route('admin.teachers.show', $teacher->id) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-success restore-btn" 
                                    data-id="{{ $teacher->id }}" 
                                    title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" 
                                    data-id="{{ $teacher->id }}" 
                                    data-force="true" 
                                    title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <!-- Active Teacher Actions -->
                            <a href="{{ route('admin.teachers.show', $teacher->id) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button
                                type="button"
                                class="btn btn-sm btn-success instructor-payments-btn"
                                data-id="{{ $teacher->id }}"
                                data-name="{{ $teacher->name }}"
                                title="Instructor Payments">
                                <i class="fas fa-rupee-sign"></i>
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-success teacher-subscriptions-btn"
                                data-id="{{ $teacher->id }}"
                                data-name="{{ $teacher->name }}"
                                title="Purchases">
                                <i class="fas fa-box"></i>
                            </button>
                            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" 
                               class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.teachers.test-series', $teacher->id) }}" 
                               class="btn btn-sm btn-warning" title="Test Series">
                                <i class="fas fa-file-alt"></i>
                            </a>
                            <a href="{{ route('admin.teachers.profile', $teacher->id) }}" 
                               class="btn btn-sm btn-secondary" title="Public Profile" target="_blank">
                                <i class="fas fa-user"></i>
                            </a>
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-sm btn-secondary dropdown-toggle" 
                                        type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="fas fa-cog"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <button class="dropdown-item reset-password-btn" 
                                            data-id="{{ $teacher->id }}">
                                        <i class="fas fa-key me-2"></i>Reset Password
                                    </button>
                                    <button class="dropdown-item send-notification-btn" 
                                            data-id="{{ $teacher->id }}">
                                        <i class="fas fa-bell me-2"></i>Send Notification
                                    </button>
                                    @if(!$teacher->is_approved)
                                        <button class="dropdown-item quick-approve-btn" 
                                                data-id="{{ $teacher->id }}">
                                            <i class="fas fa-check me-2"></i>Quick Approve
                                        </button>
                                    @endif
                                    <div class="dropdown-divider"></div>
                                    <button class="dropdown-item delete-btn" 
                                            data-id="{{ $teacher->id }}">
                                        <i class="fas fa-trash me-2"></i>Move to Trash
                                    </button>
                                </div>
                            </div>
                        @endif
                    </td>
                </tr>
                
                <!-- Recent Test Series Row -->
                @php
                    $recentTestSeries = $teacher->testSeries()
                        ->with(['category', 'subcategory'])
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                
                @if($recentTestSeries->count() > 0 && !$isTrashed)
                <tr>
                    <td colspan="10" class="bg-light">
                        <div class="small">
                            <strong class="text-muted">Recent Test Series:</strong>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach($recentTestSeries as $series)
                                    <a href="{{ route('admin.test-series.show', $series->id) }}" 
                                       class="badge bg-light text-dark border" 
                                       title="View Details">
                                        {{ $series->title }}
                                        @if($series->category)
                                            <span class="text-muted">({{ $series->category->name }})</span>
                                        @endif
                                        @if($series->question_count)
                                            <span class="text-info">({{ $series->question_count }} Qs)</span>
                                        @endif
                                        @if(!$series->is_active)
                                            <span class="text-warning">(Pending)</span>
                                        @endif
                                    </a>
                                @endforeach
                                @if($teacher->total_test_series > 3)
                                    <a href="{{ route('admin.teachers.test-series', $teacher->id) }}" 
                                       class="badge bg-info text-white">
                                        +{{ $teacher->total_test_series - 3 }} more
                                    </a>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endif
            @empty
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-chalkboard-teacher fa-3x mb-3"></i>
                            <h5>No teachers found</h5>
                            <p>Try adjusting your filters</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($teachers->hasPages())
    {{ $teachers->links('vendor.pagination') }}
@endif