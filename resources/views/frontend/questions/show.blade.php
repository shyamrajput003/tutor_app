@extends('frontend.layouts.app')
@section('title', $title)

@if(!empty($structuredData))
@push('structured_data')
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endif

@section('content')
<style>
    .q-hero {
        margin-top: 163px;
        padding: 50px 0;
        background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
        color: #fff;
    }
    .q-card {
        background: #fff;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    }
    .opt {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 10px;
        background: #fafafa;
    }
</style>

<div class="q-hero">
    <div class="container">
        <div class="mb-3">
            <a href="{{ route('test-series.show', $question->testSeries->slug) }}" class="text-white-50 text-decoration-none">
                <i class="fas fa-arrow-left me-2"></i>Back to Test Series
            </a>
        </div>
        <div class="text-white-50 small mb-2">
            {{ $question->testSeries->title }}
        </div>
        <h1 class="mb-0">{{ \Illuminate\Support\Str::limit(strip_tags($question->question), 120) }}</h1>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="q-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted small">
                        Type: {{ strtoupper($question->question_type) }} • Marks: {{ $question->marks }}
                    </div>
                </div>

                <div class="mb-4" style="font-size: 18px; line-height: 1.7;">
                    {!! $question->question !!}
                </div>

                @if($question->question_type === 'mcq' && $question->options && $question->options->count() > 0)
                    <h5 class="mb-3">Options</h5>
                    @foreach($question->options as $i => $opt)
                        <div class="opt">
                            <strong>{{ chr(65 + $i) }}.</strong> {!! $opt->option_text !!}
                        </div>
                    @endforeach
                    <div class="alert alert-info mt-3 mb-0">
                        Correct answer is available inside the full test series attempt.
                    </div>
                @endif

                @if($question->question_type === 'descriptive')
                    <div class="alert alert-info mb-0">
                        This is a descriptive question. To submit your answer, enroll and attempt the test series.
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="q-card">
                <h4 class="mb-3">Practice more</h4>
                <p class="text-muted mb-3">
                    This page is indexed for search so students can find questions directly from Google.
                </p>
                <a href="{{ route('test-series.show', $question->testSeries->slug) }}" class="btn btn-success w-100 mb-2">
                    View full Test Series
                </a>
                <a href="{{ route('test-series.index') }}" class="btn btn-outline-secondary w-100">
                    Browse Test Series
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

