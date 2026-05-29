@extends('teacher.layouts.app')

@section('title', 'Course Details')

@section('content')
<style>
    .detail-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }

    .detail-card h5 {
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #666;
    }

    .detail-value {
        color: #333;
    }

    .thumbnail-container {
        margin-bottom: 20px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .thumbnail-container img {
        max-width: 100%;
        height: auto;
    }

    .badge-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    .badge-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .info-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        border-left: 4px solid #667eea;
    }

    .info-box-label {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .info-box-value {
        font-size: 24px;
        font-weight: 700;
        color: #333;
    }

    .description-content {
        line-height: 1.8;
        color: #555;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">{{ $course->title }}</h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-folder me-2"></i> {{ $course->category->name ?? 'Uncategorized' }}
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('teacher.courses.edit', $course->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> Edit
                        </a>
                        <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back
                        </a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Thumbnail -->
                        <div class="card" style="margin-bottom: 25px;">
                            <div class="card-body">
                                @if($course->thumbnail)
                                    <div class="thumbnail-container">
                                        <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->title }}">
                                    </div>
                                @else
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-image me-2"></i> No thumbnail available
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Course Overview -->
                        <div class="detail-card">
                            <h5><i class="fas fa-info-circle me-2"></i> Course Overview</h5>
                            <div class="info-grid">
                                <div class="info-box">
                                    <div class="info-box-label">Level</div>
                                    <div class="info-box-value">{{ ucfirst($course->level) }}</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-box-label">Duration</div>
                                    <div class="info-box-value">{{ $course->duration }}</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-box-label">Lessons</div>
                                    <div class="info-box-value">{{ $course->total_lessons }}</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-box-label">Quizzes</div>
                                    <div class="info-box-value">{{ $course->total_quizzes }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="detail-card">
                            <h5><i class="fas fa-align-left me-2"></i> Description</h5>
                            <div class="description-content">
                                {!! nl2br(e($course->description)) !!}
                            </div>
                        </div>

                        <!-- Short Description -->
                        <div class="detail-card">
                            <h5><i class="fas fa-align-left me-2"></i> Short Description</h5>
                            <p class="description-content">{{ $course->short_description }}</p>
                        </div>

                        @if($course->requirements)
                        <!-- Requirements -->
                        <div class="detail-card">
                            <h5><i class="fas fa-list me-2"></i> Requirements</h5>
                            <div class="description-content">
                                {!! nl2br(e($course->requirements)) !!}
                            </div>
                        </div>
                        @endif

                        @if($course->learning_outcomes)
                        <!-- Learning Outcomes -->
                        <div class="detail-card">
                            <h5><i class="fas fa-graduation-cap me-2"></i> Learning Outcomes</h5>
                            <div class="description-content">
                                {!! nl2br(e($course->learning_outcomes)) !!}
                            </div>
                        </div>
                        @endif

                        <!-- Social Links -->
                        @if($course->whatsapp_group_link || $course->telegram_group_link)
                        <div class="detail-card">
                            <h5><i class="fas fa-share-alt me-2"></i> Community Links</h5>
                            @if($course->whatsapp_group_link)
                            <div class="detail-row">
                                <span class="detail-label">WhatsApp Group</span>
                                <a href="{{ $course->whatsapp_group_link }}" target="_blank" class="detail-value">
                                    <i class="fab fa-whatsapp me-1"></i> Join Group
                                </a>
                            </div>
                            @endif
                            @if($course->telegram_group_link)
                            <div class="detail-row">
                                <span class="detail-label">Telegram Group</span>
                                <a href="{{ $course->telegram_group_link }}" target="_blank" class="detail-value">
                                    <i class="fab fa-telegram me-1"></i> Join Group
                                </a>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <!-- Status & Pricing -->
                        <div class="detail-card">
                            <h5><i class="fas fa-cog me-2"></i> Status & Pricing</h5>

                            <div class="detail-row">
                                <span class="detail-label">Status</span>
                                <span class="badge-status {{ $course->status ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $course->status ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            @if($course->is_featured)
                            <div class="detail-row">
                                <span class="detail-label">Featured</span>
                                <span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i> Yes</span>
                            </div>
                            @endif

                            @if($course->is_popular)
                            <div class="detail-row">
                                <span class="detail-label">Popular</span>
                                <span class="badge bg-danger"><i class="fas fa-fire me-1"></i> Yes</span>
                            </div>
                            @endif

                            <div class="detail-row">
                                <span class="detail-label">Price</span>
                                <span class="detail-value">
                                    @if($course->is_free)
                                        <span class="badge bg-success">Free</span>
                                    @else
                                        <strong>₹{{ number_format($course->price, 2) }}</strong>
                                        @if($course->discount_price)
                                            <br><small class="text-muted" style="text-decoration: line-through;">
                                                ₹{{ number_format($course->discount_price, 2) }}
                                            </small>
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="detail-card">
                            <h5><i class="fas fa-star me-2"></i> Features</h5>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" disabled 
                                       {{ $course->certificate_available ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    <i class="fas fa-certificate me-1"></i> Certificate Available
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" disabled 
                                       {{ $course->lifetime_access ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    <i class="fas fa-infinity me-1"></i> Lifetime Access
                                </label>
                            </div>

                            @if($course->access_duration_days)
                            <div class="detail-row">
                                <span class="detail-label">Access Duration</span>
                                <span class="detail-value">{{ $course->access_duration_days }} days</span>
                            </div>
                            @endif
                        </div>

                        <!-- Course Media -->
                        @if($course->has_course_pdf)
                        <div class="detail-card">
                            <h5><i class="fas fa-file-pdf me-2"></i> Course PDF</h5>
                            <div class="detail-row">
                                <span class="detail-label">File</span>
                                <span class="detail-value">{{ $course->course_pdf_name }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Size</span>
                                <span class="detail-value">{{ \App\Helpers\CommonHelper::formatBytes($course->course_pdf_size ?? 0) }}</span>
                            </div>
                            @if($course->pdf_description)
                            <div class="detail-row">
                                <span class="detail-label">Access</span>
                                <span class="detail-value">{{ ucfirst($course->course_pdf_access) }}</span>
                            </div>
                            @endif
                        </div>
                        @endif

                        <!-- Meta Information -->
                        <div class="detail-card">
                            <h5><i class="fas fa-info-circle me-2"></i> Meta Information</h5>

                            <div class="detail-row">
                                <span class="detail-label">Category</span>
                                <span class="detail-value">
                                    {{ $course->category->name ?? 'N/A' }}
                                    @if($course->subcategory)
                                        <br><small class="text-muted">{{ $course->subcategory->name }}</small>
                                    @endif
                                </span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Students</span>
                                <span class="detail-value">{{ $course->total_students ?? 0 }}</span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Rating</span>
                                <span class="detail-value">
                                    @if($course->rating > 0)
                                        <i class="fas fa-star text-warning"></i> {{ $course->rating }}/5
                                    @else
                                        <span class="text-muted">No ratings yet</span>
                                    @endif
                                </span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Created</span>
                                <span class="detail-value small">{{ $course->created_at->format('M d, Y') }}</span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Updated</span>
                                <span class="detail-value small">{{ $course->updated_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
