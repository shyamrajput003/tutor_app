@extends('frontend.layouts.app')
@section('title', $title)

@if(!empty($structuredData))
@push('structured_data')
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endif

@section('content')
<style>
    .ts-hero {
        margin-top: 163px;
        padding: 70px 0;
        background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
        color: #fff;
    }
    .stat-pill {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.12);
        padding: 10px 14px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-right: 10px;
        margin-bottom: 10px;
    }
    .question-card {
        background: #fff;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        position: relative;
    }
    .q-item {
        padding: 14px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .q-item:last-child { border-bottom: none; }
    
    /* BLUR EFFECT */
    .locked-questions-container {
        position: relative;
        margin-top: 20px;
    }
    .blurred-questions {
        filter: blur(5px);
        opacity: 0.5;
        pointer-events: none;
        user-select: none;
    }
    .purchase-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        cursor: pointer;
    }
    .purchase-card {
        text-align: center;
        padding: 30px 25px;
        max-width: 380px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        animation: fadeInUp 0.4s ease;
    }
    .purchase-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 28px;
        color: white;
    }
    .feature-list {
        text-align: left;
        margin: 20px 0;
    }
    .feature-list li {
        margin: 8px 0;
        color: #555;
        font-size: 13px;
    }
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 25px;
        font-weight: 600;
        color: white;
        border-radius: 8px;
        width: 100%;
        transition: transform 0.3s;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }
    .locked-badge {
        background: #ff9800;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
    }
    .preview-badge {
        background: #28a745;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .highlight-pulse {
        animation: pulse 0.5s ease-in-out 2;
    }
    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(102,126,234,0.7); }
        50% { transform: scale(1.02); box-shadow: 0 0 0 15px rgba(102,126,234,0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(102,126,234,0); }
    }
</style>

<div class="ts-hero">
    <div class="container">
        <div class="mb-3">
            <a href="{{ route('test-series.index') }}" class="text-white-50 text-decoration-none">
                <i class="fas fa-arrow-left me-2"></i>Back to Test Series
            </a>
        </div>
        <h1 class="mb-3">{{ $testSeries->title }}</h1>
        <p class="text-white-50 mb-4">{{ \Illuminate\Support\Str::limit(strip_tags($testSeries->description), 200) }}</p>

        <div class="d-flex flex-wrap">
            <div class="stat-pill">
                <i class="fas fa-folder"></i>
                <span>{{ $testSeries->category->name ?? 'Category' }}</span>
            </div>
            <div class="stat-pill">
                <i class="fas fa-question-circle"></i>
                <span>{{ $questions->count() }} Questions</span>
            </div>
            <div class="stat-pill">
                <i class="fas fa-star"></i>
                <span>{{ $testSeries->total_marks }} Marks</span>
            </div>
            <div class="stat-pill">
                <i class="fas fa-check-circle"></i>
                <span>Pass: {{ $testSeries->passing_marks }}</span>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="question-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h3 class="mb-0">
                        Questions (Preview)
                        @if($questions->count() > 1)
                            <span class="locked-badge ms-2">
                                <i class="fas fa-lock me-1"></i> {{ $questions->count() - 1 }} locked
                            </span>
                        @endif
                    </h3>
                    <span class="text-muted small">
                        Showing 1 of {{ $questions->count() }} questions
                    </span>
                </div>

                @if($questions->isEmpty())
                    <div class="text-center py-4 text-muted">
                        No questions available right now.
                    </div>
                @else
                    @php
                        $previewQuestions = $questions->take(1); // Sirf 1 question
                        $lockedQuestions = $questions->slice(1); // Baaki ke saare locked
                    @endphp

                    {{-- SIRF 1 QUESTION DIKHEGA --}}
                    @foreach($previewQuestions as $index => $q)
                        <div class="q-item">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="preview-badge">
                                            <i class="fas fa-eye me-1"></i> Preview
                                        </span>
                                        <div class="text-muted small">
                                            Q{{ $index + 1 }} • {{ strtoupper($q->question_type) }} • {{ $q->marks }} marks
                                        </div>
                                    </div>
                                    <div class="fw-semibold fs-5">
                                        {!! \Illuminate\Support\Str::limit($q->question, 250) !!}
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <button class="btn btn-outline-secondary btn-sm" disabled>
                                        <i class="fas fa-lock"></i> Locked
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- BAAKI KE SAARE QUESTIONS BLUR --}}
                    @if($lockedQuestions->count() > 0)
                        <div class="locked-questions-container">
                            {{-- Blurred Questions --}}
                            <div class="blurred-questions">
                                @foreach($lockedQuestions as $index => $q)
                                    <div class="q-item">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="flex-grow-1">
                                                <div class="text-muted small mb-1">
                                                    Q{{ $index + 2 }} • {{ strtoupper($q->question_type) }} • {{ $q->marks }} marks
                                                </div>
                                                <div class="fw-semibold">
                                                    {!! \Illuminate\Support\Str::limit($q->question, 180) !!}
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button class="btn btn-outline-secondary btn-sm" disabled>
                                                    <i class="fas fa-lock"></i> Locked
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Purchase Overlay --}}
                            <div class="purchase-overlay" onclick="redirectToPackages()">
                                <div class="purchase-card">
                                    <div class="purchase-icon">
                                        <i class="fas fa-unlock-alt"></i>
                                    </div>
                                    <h4 class="mb-2">Unlock All Questions</h4>
                                    <p class="text-muted mb-3 small">
                                        Get complete access to all {{ $questions->count() }} questions with solutions
                                    </p>
                                    
                                    <div class="feature-list">
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check-circle text-success me-2"></i> All {{ $questions->count() }} questions</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i> Detailed solutions</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i> Performance analytics</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i> Lifetime access</li>
                                        </ul>
                                    </div>
                                    
                                    <button class="btn-gradient" onclick="event.stopPropagation(); redirectToPackages()">
                                        <i class="fas fa-shopping-cart me-2"></i> Purchase Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="question-card">
                <h4 class="mb-3">Start practicing</h4>
                <p class="text-muted mb-3">
                    <strong>Preview Mode:</strong> Only 1 question is visible. Purchase to unlock all {{ $questions->count() }} questions.
                </p>
                
                <div class="alert alert-warning mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Preview Mode</strong><br>
                    Showing only 1 of {{ $questions->count() }} questions
                </div>
                
                <button class="btn btn-primary w-100" onclick="redirectToPackages()">
                    <i class="fas fa-shopping-cart me-2"></i> Purchase Full Access
                </button>
                
                <p class="small text-muted text-center mt-3">
                    <i class="fas fa-lock me-1"></i> {{ $questions->count() - 1 }} more questions locked
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function redirectToPackages() {
    // Highlight effect
    const card = document.querySelector('.question-card');
    if(card) card.classList.add('highlight-pulse');
    
    // Redirect to packages page
    setTimeout(function() {
        window.location.href = 'https://tutor.examswale.in/packages';
    }, 300);
}
</script>
@endsection