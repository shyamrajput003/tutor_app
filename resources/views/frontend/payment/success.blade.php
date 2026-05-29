@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <div class="success-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white mb-3" 
                             style="width: 80px; height: 80px; font-size: 2.5rem;">
                            <i class="fas fa-check"></i>
                        </div>
                        <h1 class="text-success mb-3">Payment Successful!</h1>
                        <p class="lead mb-4">Thank you for your payment. You can now access the course.</p>
                    </div>
                    
                    <div class="payment-details mb-4">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="p-4 bg-light rounded">
                                    <h5 class="mb-3">Payment Details</h5>
                                    <div class="row">
                                        <div class="col-6 text-start">
                                            <p class="text-muted mb-2">Course:</p>
                                            <p class="text-muted mb-2">Amount:</p>
                                            <p class="text-muted mb-2">Payment ID:</p>
                                            <p class="text-muted mb-0">Date:</p>
                                        </div>
                                        <div class="col-6 text-end">
                                            <p class="fw-bold mb-2">{{ $course->title }}</p>
                                            <p class="fw-bold mb-2">₹{{ number_format($enrollment->amount_paid, 2) }}</p>
                                            <p class="fw-bold mb-2">{{ $enrollment->transaction_id }}</p>
                                            <p class="fw-bold mb-0">{{ $enrollment->created_at->format('d M, Y h:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="action-buttons mt-5">
                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-play-circle me-2"></i> Start Learning
                        </a>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i> Go to Dashboard
                        </a>
                    </div>
                    
                    @if($course->has_course_pdf)
                    <div class="mt-5 pt-4 border-top">
                        <div class="alert alert-success">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-pdf fa-2x me-3"></i>
                                <div>
                                    <h5 class="mb-1">Download Course Material</h5>
                                    <p class="mb-0">Your course PDF is now available for download.</p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ $course->course_pdf_url }}" class="btn btn-danger" download>
                            <i class="fas fa-download me-2"></i> Download PDF
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Auto-download PDF if available -->
@if($course->has_course_pdf && $course->course_pdf)
<script>
window.onload = function() {
    // Trigger PDF download after 2 seconds
    setTimeout(function() {
        const link = document.createElement('a');
        link.href = '{{ $course->course_pdf_url }}';
        link.download = '{{ $course->course_pdf_name ?? "course-material.pdf" }}';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }, 2000);
};
</script>
@endif
@endsection