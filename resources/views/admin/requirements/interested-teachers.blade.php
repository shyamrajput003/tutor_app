@extends('admin.layouts.app')

@section('title', 'Interested Teachers for Requirement #' . $requirement->id)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Interested Teachers</h4>
                                <p class="text-muted mb-0">
                                    <a href="{{ route('admin.requirements.show', $requirement->id) }}">
                                        #{{ $requirement->id }} - {{ $requirement->subject ?? 'Requirement' }}
                                    </a>
                                </p>
                            </div>
                            <a href="{{ route('admin.requirements.show', $requirement->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Requirement
                            </a>
                        </div>

                        <!-- Teachers Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Teacher</th>
                                        <th>Contact</th>
                                        <th>Specialization</th>
                                        <th>Experience</th>
                                        <th>Students Got</th>
                                        <th>Earned</th>
                                        <th>Interested Since</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($teachers as $teacher)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-2">
                                                    @if($teacher->avatar)
                                                        <img src="{{ Storage::url($teacher->avatar) }}" class="rounded-circle" width="40">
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
                                        </td>
                                        <td>{{ $teacher->specialization ?? 'N/A' }}</td>
                                        <td>{{ $teacher->experience ?? 0 }} years</td>
                                        <td>
                                            <span class="badge bg-info">{{ $teacher->teacher_payments_count ?? 0 }}</span>
                                        </td>
                                        <td class="fw-bold text-success">
                                            ₹{{ number_format($teacher->total_earned ?? 0, 2) }}
                                        </td>
                                        <td>{{ $teacher->pivot->created_at->format('d M, Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                            <h5>No Interested Teachers</h5>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($teachers->hasPages())
                        <div class="mt-4">
                            {{ $teachers->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection