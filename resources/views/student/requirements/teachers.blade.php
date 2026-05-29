@extends('student.layouts.app')
@section('title', 'Teachers | Requirement')

@section('content')
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Teachers for your requirement</h3>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}"><i class="fa fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.requirements.index') }}">My requirements</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.requirements.show', $requirement->id) }}">Details</a></li>
                        <li class="breadcrumb-item active">Teachers</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <p class="text-muted mb-4">{{ $requirement->subject ?? 'Requirement' }} — {{ $requirement->class_grade_course ?? '' }}</p>

        <div class="row">
            @forelse($teachers as $teacher)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                     style="width:56px;height:56px;font-size:1.25rem;">
                                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $teacher->name }}</h6>
                                    <small class="text-muted">{{ $teacher->qualification ?? 'Teacher' }}</small>
                                </div>
                            </div>
                            @if($teacher->city)
                                <p class="small mb-2"><i class="fa fa-map-marker-alt me-1"></i> {{ $teacher->city }}</p>
                            @endif

                            @if($teacher->has_paid)
                                <button type="button" class="btn btn-success w-100 btn-sm"
                                        onclick="showTeacherContact({{ $teacher->id }})">
                                    <i class="fa fa-eye me-1"></i> View contact (phone &amp; email)
                                </button>
                            @else
                                <button type="button" class="btn btn-primary w-100 btn-sm"
                                        onclick="unlockTeacher({{ $teacher->id }})">
                                    <i class="fa fa-lock me-1"></i> Unlock ₹{{ number_format((float)($teacher->unlock_amount ?? 99), 2) }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No teachers matched this requirement yet.</p>
                    <a href="{{ route('student.requirements.show', $requirement->id) }}" class="btn btn-outline-primary">Back to requirement</a>
                </div>
            @endforelse
        </div>

        @if($teachers->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>
</div>

@include('requirements.partials.payu-teacher-unlock', ['requirement' => $requirement, 'payuSource' => 'student'])
@endsection
