@extends('frontend.layouts.app')

@section('content')
<div class="container py-5 mt-5" style="margin-top: 116px !important;">
    <div class="row">
        <div class="col-12">
            <div class="page-header mb-4">
                <h2>Teachers for Your Requirement</h2>
                <p class="text-muted">{{ $requirement->subject ?? 'General' }} - {{ $requirement->class_grade_course ?? 'All Classes' }}</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        @forelse($teachers as $teacher)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm teacher-card">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="teacher-avatar mb-3">
                            @if($teacher->avatar)
                                <img src="{{ Storage::url($teacher->avatar) }}" class="rounded-circle" width="100" height="100">
                            @else
                                <div class="avatar-placeholder rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 100px; height: 100px; font-size: 40px;">
                                    {{ substr($teacher->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <h5 class="mb-1">{{ $teacher->name }}</h5>
                        <p class="text-muted small">{{ $teacher->qualification ?? 'Qualified Teacher' }}</p>
                    </div>
                    
                    <div class="teacher-info mb-3">
                        @if($teacher->city)
                        <p class="mb-2">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            {{ $teacher->city }}
                        </p>
                        @endif
                        
                        @if($teacher->experience)
                        <p class="mb-2">
                            <i class="fas fa-briefcase text-primary me-2"></i>
                            {{ $teacher->experience }} years experience
                        </p>
                        @endif
                        
                        @if($teacher->subjects)
                        <p class="mb-2">
                            <i class="fas fa-book text-primary me-2"></i>
                            {{ $teacher->subjects }}
                        </p>
                        @endif
                    </div>
                    
                    @auth
                        @if($teacher->has_paid)
                            <button type="button" class="btn btn-success w-100"
                                    onclick="showRequirementTeacherContact({{ $teacher->id }})">
                                <i class="fas fa-eye me-2"></i>View contact (phone &amp; email)
                            </button>
                        @else
                            <button type="button" onclick="unlockRequirementTeacher({{ $teacher->id }})"
                                    class="btn btn-primary w-100">
                                <i class="fas fa-lock me-2"></i>
                                Unlock for ₹{{ number_format((float)($teacher->unlock_amount ?? 99), 2) }}
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}?redirect={{ url()->current() }}" 
                           class="btn btn-outline-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Unlock
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-chalkboard-teacher fa-4x text-muted mb-3"></i>
                <h4>No Teachers Found</h4>
                <p class="text-muted">We couldn't find teachers matching your requirement right now.</p>
                <a href="{{ route('requirements.create') }}" class="btn btn-primary mt-3">
                    Post New Requirement
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>

@auth
    @include('requirements.partials.payu-teacher-unlock', ['requirement' => $requirement, 'payuSource' => 'public'])
@endauth

<style>
.teacher-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.teacher-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

.avatar-placeholder {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>
@endsection