<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Student</th>
                <th>Contact</th>
                <th>Academic</th>
                <th>Test Stats</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                @php
                    // Check if student is trashed
                    $isTrashed = !is_null($student->deleted_at);
                @endphp
                
                <tr class="{{ $isTrashed ? 'table-danger' : '' }}">
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $student->id }}">
                    </td>
                    <td>#{{ $student->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2">
                                <img src="{{ $student->getAvatarUrl() }}" 
                                     alt="{{ $student->name }}" class="rounded-circle" width="40">
                            </div>
                            <div>
                                <strong>{{ $student->name }}</strong>
                                @if($isTrashed)
                                    <span class="badge bg-danger ms-1">Trashed</span>
                                @endif
                                <div class="small text-muted">{{ $student->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div><i class="fas fa-phone fa-fw"></i> {{ $student->phone ?? 'N/A' }}</div>
                            <div><i class="fas fa-map-marker-alt fa-fw"></i> {{ $student->city ?? 'N/A' }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div><strong>Grade:</strong> {{ $student->grade ?? 'N/A' }}</div>
                            <div><strong>School:</strong> {{ $student->school ?? 'N/A' }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <div class="d-flex justify-content-between">
                                <span>Tests:</span>
                                <span class="fw-bold">{{ $student->total_tests_attempted ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Passed:</span>
                                <span class="text-success fw-bold">{{ $student->passed_tests ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Avg Score:</span>
                                <span class="fw-bold">
                                    @php
                                        // Calculate average score
                                        $avgScore = $student->testAttempts()
                                            ->where('is_completed', true)
                                            ->avg('percentage') ?? 0;
                                    @endphp
                                    {{ number_format($avgScore, 1) }}%
                                </span>
                            </div>
                            @php
                                // Calculate total time spent
                                $totalTimeSpent = $student->testAttempts()
                                    ->where('is_completed', true)
                                    ->sum('time_spent') ?? 0;
                            @endphp
                            @if($totalTimeSpent > 0)
                                <div class="d-flex justify-content-between">
                                    <span>Time:</span>
                                    <span class="text-muted">
                                        @php
                                            $hours = floor($totalTimeSpent / 3600);
                                            $minutes = floor(($totalTimeSpent % 3600) / 60);
                                        @endphp
                                        @if($hours > 0)
                                            {{ $hours }}h {{ $minutes }}m
                                        @else
                                            {{ $minutes }}m
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }} status-badge" 
                              data-id="{{ $student->id }}" style="cursor: pointer;">
                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="small">
                            <div>{{ $student->created_at->format('d M, Y') }}</div>
                            <div class="text-muted">{{ $student->created_at->diffForHumans() }}</div>
                        </div>
                    </td>
                    <td class="action-buttons">
                        @if($isTrashed)
                            <!-- Trashed Actions -->
                            <a href="{{ route('admin.students.show', $student->id) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-success restore-btn" 
                                    data-id="{{ $student->id }}" 
                                    title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" 
                                    data-id="{{ $student->id }}" 
                                    data-force="true" 
                                    title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <!-- Active Student Actions -->
                            <a href="{{ route('admin.students.show', $student->id) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button
                                type="button"
                                class="btn btn-sm btn-success student-subscriptions-btn"
                                data-id="{{ $student->id }}"
                                data-name="{{ $student->name }}"
                                title="Purchases">
                                <i class="fas fa-box"></i>
                            </button>
                            <a href="{{ route('admin.students.edit', $student->id) }}" 
                               class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.students.test-history', $student->id) }}" 
                               class="btn btn-sm btn-warning" title="Test History">
                                <i class="fas fa-history"></i>
                            </a>
                            <a href="{{ route('admin.students.performance-report', $student->id) }}" 
                               class="btn btn-sm btn-info" title="Performance Report">
                                <i class="fas fa-chart-line"></i>
                            </a>
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-sm btn-secondary dropdown-toggle" 
                                        type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="fas fa-cog"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <button class="dropdown-item reset-password-btn" 
                                            data-id="{{ $student->id }}">
                                        <i class="fas fa-key me-2"></i>Reset Password
                                    </button>
                                    <button class="dropdown-item send-notification-btn" 
                                            data-id="{{ $student->id }}">
                                        <i class="fas fa-bell me-2"></i>Send Notification
                                    </button>
                                    <div class="dropdown-divider"></div>
                                    <button class="dropdown-item delete-btn" 
                                            data-id="{{ $student->id }}">
                                        <i class="fas fa-trash me-2"></i>Move to Trash
                                    </button>
                                </div>
                            </div>
                        @endif
                    </td>
                </tr>
                
                <!-- Recent Tests Row -->
                @php
                    // Get recent test attempts
                    $recentAttempts = $student->testAttempts()
                        ->where('is_completed', true)
                        ->with('testSeries')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                
                @if($recentAttempts->count() > 0 && !$isTrashed)
                <tr>
                    <td colspan="9" class="bg-light">
                        <div class="small">
                            <strong class="text-muted">Recent Tests:</strong>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach($recentAttempts as $attempt)
                                    <a href="{{ route('admin.students.test-attempt.show', [$student->id, $attempt->id]) }}" 
                                       class="badge bg-light text-dark border" 
                                       title="View Details">
                                        {{ $attempt->testSeries->title ?? 'Test' }}: 
                                        <span class="{{ $attempt->is_passed ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($attempt->percentage, 1) }}%
                                        </span>
                                        <small class="text-muted">({{ $attempt->created_at->format('d M') }})</small>
                                    </a>
                                @endforeach
                                @if($student->total_tests_attempted > 3)
                                    <a href="{{ route('admin.students.test-history', $student->id) }}" 
                                       class="badge bg-info text-white">
                                        +{{ $student->total_tests_attempted - 3 }} more
                                    </a>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endif
            @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h5>No students found</h5>
                            <p>Try adjusting your filters</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($students->hasPages())
    {{ $students->links('vendor.pagination') }}
@endif