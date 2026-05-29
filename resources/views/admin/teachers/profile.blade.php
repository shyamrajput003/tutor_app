@extends('admin.layouts.app')

@section('title', $teacher->name . ' - Teacher Profile')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <div class="page-header">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.teachers.index') }}">Teachers</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.teachers.show', $teacher->id) }}">{{ $teacher->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Public Profile</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Public Profile
                                <small class="text-muted">{{ $teacher->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Admin View
                                </a>
                                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit me-1"></i> Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Public Profile -->
                <div class="row">
                    <!-- Left Column: Profile Information -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body text-center">
                                <!-- Profile Image -->
                                <div class="avatar-upload mb-3">
                                    <div class="avatar-preview">
                                        <div id="imagePreview" style="background-image: url('{{ $teacher->getAvatarUrl() }}');"></div>
                                    </div>
                                </div>
                                
                                <!-- Name & Title -->
                                <h2 class="mb-1">{{ $teacher->name }}</h2>
                                <p class="text-muted mb-3">{{ $teacher->qualification }}</p>
                                
                                <!-- Specialization -->
                                <div class="mb-4">
                                    <span class="badge bg-primary fs-6">{{ $teacher->specialization }}</span>
                                </div>
                                
                                <!-- Stats -->
                                <div class="row mb-4">
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-primary">{{ $teacher->total_test_series ?? 0 }}</h5>
                                            <small class="text-muted">Courses</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-success">{{ $teacher->experience ?? 0 }}</h5>
                                            <small class="text-muted">Years Exp</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-info">{{ $teacher->total_questions ?? 0 }}</h5>
                                            <small class="text-muted">Questions</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Contact Info -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Contact Information</h6>
                                    <div class="text-start">
                                        @if($teacher->email)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-envelope me-2 text-muted"></i>
                                            <span>{{ $teacher->email }}</span>
                                        </div>
                                        @endif
                                        @if($teacher->phone)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-phone me-2 text-muted"></i>
                                            <span>{{ $teacher->phone }}</span>
                                        </div>
                                        @endif
                                        @if($teacher->city)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                            <span>{{ $teacher->city }}, {{ $teacher->country }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Social Links -->
                                @if(count($teacher->social_links) > 0)
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Connect with Me</h6>
                                    <div class="d-flex justify-content-center gap-2">
                                        @if($teacher->website)
                                            <a href="{{ $teacher->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-globe"></i>
                                            </a>
                                        @endif
                                        @if($teacher->linkedin)
                                            <a href="{{ $teacher->linkedin }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fab fa-linkedin"></i>
                                            </a>
                                        @endif
                                        @if($teacher->twitter)
                                            <a href="{{ $teacher->twitter }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        @endif
                                        @if($teacher->facebook)
                                            <a href="{{ $teacher->facebook }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fab fa-facebook"></i>
                                            </a>
                                        @endif
                                        @if($teacher->youtube)
                                            <a href="{{ $teacher->youtube }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                <i class="fab fa-youtube"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Availability -->
                                @if($teacher->availability)
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Availability</h6>
                                    <p class="mb-0">{{ $teacher->availability }}</p>
                                </div>
                                @endif
                                
                                <!-- Hourly Rate -->
                                @if($teacher->hourly_rate)
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Hourly Rate</h6>
                                    <h4 class="text-primary mb-0">{{ $teacher->formatted_hourly_rate }}</h4>
                                    <small class="text-muted">per hour</small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Detailed Information -->
                    <div class="col-xl-8 col-lg-7">
                        <!-- About Section -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">About Me</h5>
                            </div>
                            <div class="card-body">
                                @if($teacher->bio)
                                    <p>{{ $teacher->bio }}</p>
                                @else
                                    <p class="text-muted">No bio provided.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Expertise Section -->
                        @if(count($teacher->expertise_array) > 0)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Areas of Expertise</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($teacher->expertise_array as $expertise)
                                        <span class="badge bg-primary p-2 fs-6">{{ $expertise }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Languages Section -->
                        @if(count($teacher->languages_array) > 0)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Languages</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($teacher->languages_array as $language)
                                        <span class="badge bg-light text-dark p-2 fs-6">{{ $language }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Experience Section -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Professional Experience</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Qualification</h6>
                                                <p class="mb-0">{{ $teacher->qualification }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-briefcase fa-2x text-success"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Experience</h6>
                                                <p class="mb-0">{{ $teacher->experience }} years</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-star fa-2x text-warning"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Specialization</h6>
                                                <p class="mb-0">{{ $teacher->specialization }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-clock fa-2x text-info"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Teaching Since</h6>
                                                <p class="mb-0">{{ $teacher->created_at->format('Y') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Series Section -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Available Test Series</h5>
                                <a href="{{ route('admin.teachers.test-series', $teacher->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    View All <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                @if($teacher->testSeries->count() > 0)
                                    <div class="row">
                                        @foreach($teacher->testSeries->take(6) as $series)
                                        <div class="col-md-6 mb-3">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $series->title }}</h6>
                                                    <p class="card-text small text-muted mb-2">{{ Str::limit($series->description, 80) }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="small">
                                                            <span class="text-muted">Questions:</span>
                                                            <span class="fw-bold">{{ $series->question_count ?? 0 }}</span>
                                                        </div>
                                                    </div>
                                                    @if($series->category)
                                                    <div class="mt-2">
                                                        <span class="badge bg-light text-dark">{{ $series->category->name }}</span>
                                                        @if($series->subcategory)
                                                            <span class="badge bg-light text-dark ms-1">{{ $series->subcategory->name }}</span>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="card-footer bg-transparent border-top-0">
                                                    <a href="{{ route('admin.test-series.show', $series->id) }}" 
                                                       class="btn btn-sm btn-primary w-100">
                                                        View Details
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    
                                    @if($teacher->testSeries->count() > 6)
                                        <div class="text-center mt-3">
                                            <a href="{{ route('admin.teachers.test-series', $teacher->id) }}" 
                                               class="btn btn-outline-primary">
                                                View All {{ $teacher->testSeries->count() }} Test Series
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                        <h5>No Test Series Available</h5>
                                        <p class="text-muted">This teacher hasn't created any test series yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<style>
.avatar-upload {
    position: relative;
    max-width: 200px;
    margin: 0 auto;
}
.avatar-preview {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    border: 6px solid #f8f9fa;
    box-shadow: 0 0 30px rgba(0,0,0,0.1);
    overflow: hidden;
}
.avatar-preview #imagePreview {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}
.card.border {
    transition: transform 0.2s;
}
.card.border:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
</style>
@endsection