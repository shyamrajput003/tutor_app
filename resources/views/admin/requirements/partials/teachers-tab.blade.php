<div class="row">
    <div class="col-12">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6 class="mb-1">Total Interested</h6>
                        <h3>{{ $requirement->interestedTeachers->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6 class="mb-1">Teachers with Payments</h6>
                        <h3>{{ $requirement->payments->where('status', 'completed')->groupBy('teacher_id')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6 class="mb-1">Total Earned by Teachers</h6>
                        <h3>₹{{ number_format($requirement->payments->where('status', 'completed')->sum('teacher_amount'), 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teachers Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Interested Teachers</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Contact</th>
                                <th>Specialization</th>
                                <th>Experience</th>
                                <th>Interested Since</th>
                                <th>Students Got</th>
                                <th>Earned</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requirement->interestedTeachers as $teacher)
                            @php
                                $teacherPayments = $requirement->payments
                                    ->where('teacher_id', $teacher->id)
                                    ->where('status', 'completed');
                                $studentCount = $teacherPayments->count();
                                $teacherEarned = $teacherPayments->sum('teacher_amount');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-2">
                                            @if($teacher->avatar)
                                                <img src="{{ Storage::url($teacher->avatar) }}" class="rounded-circle" width="40" height="40">
                                            @else
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    {{ substr($teacher->name, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $teacher->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $teacher->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <i class="fas fa-phone me-1"></i> {{ $teacher->phone ?? 'N/A' }}
                                    </div>
                                    @if($teacher->teacherHiddenDetails)
                                        <small class="text-muted">
                                            <i class="fab fa-whatsapp me-1"></i> {{ $teacher->teacherHiddenDetails->whatsapp_number ?? 'N/A' }}
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $teacher->specialization ?? 'N/A' }}</td>
                                <td>{{ $teacher->experience ?? 0 }} years</td>
                                <td>{{ $teacher->pivot->created_at->format('d M, Y') }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $studentCount }}</span>
                                </td>
                                <td class="fw-bold text-success">
                                    ₹{{ number_format($teacherEarned, 2) }}
                                </td>
                                <td>
                                    @if($teacher->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.teachers.show', $teacher->id) }}" 
                                       class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                    <h5>No Interested Teachers</h5>
                                    <p class="text-muted">No teachers have shown interest in this requirement yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($requirement->interestedTeachers->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Teacher Interest Summary</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <canvas id="teacherChart" height="100"></canvas>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>{{ $requirement->interestedTeachers->count() }}</strong> teachers interested
                            <br>
                            <strong>{{ $requirement->payments->where('status', 'completed')->groupBy('teacher_id')->count() }}</strong> teachers got students
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('teacherChart').getContext('2d');
    
    // Prepare data for chart
    const labels = {!! json_encode($requirement->interestedTeachers->take(10)->map(function($teacher) {
        return substr($teacher->name, 0, 15) . (strlen($teacher->name) > 15 ? '...' : '');
    })) !!};
    
    const earnings = {!! json_encode($requirement->interestedTeachers->take(10)->map(function($teacher) use ($requirement) {
        return $requirement->payments
            ->where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->sum('teacher_amount');
    })) !!};
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Earnings (₹)',
                data: earnings,
                backgroundColor: 'rgba(16, 185, 129, 0.5)',
                borderColor: '#10b981',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endif