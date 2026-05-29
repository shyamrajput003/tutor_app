@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<style>
.materials-page {
    background: linear-gradient(180deg, #f3f6ff 0%, #f8f9fa 50%);
    min-height: 80vh;
    margin-top: 163px;
    padding: 40px 0 70px;
}

@media (max-width: 991px) {
    .materials-page { margin-top: 120px; padding: 24px 0 50px; }
}

.materials-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 22px;
    color: #fff;
    padding: 50px 45px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(102, 126, 234, 0.25);
}

.materials-hero::before,
.materials-hero::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}

.materials-hero::before {
    width: 320px; height: 320px;
    top: -120px; right: -80px;
}

.materials-hero::after {
    width: 180px; height: 180px;
    bottom: -80px; left: -40px;
}

.materials-hero h1 {
    font-size: 2.4rem;
    font-weight: 700;
    margin-bottom: 10px;
    color: #fff;
}

.materials-hero .hero-sub {
    font-size: 1.05rem;
    color: rgba(255, 255, 255, 0.92);
    margin-bottom: 22px;
}

.materials-hero .access-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.18);
    color: #fff;
    padding: 7px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 16px;
    backdrop-filter: blur(6px);
}

.hero-stats {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    margin-top: 22px;
    position: relative;
    z-index: 2;
}

.hero-stat {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
}

.hero-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.hero-stat .num { font-size: 1.25rem; font-weight: 700; line-height: 1; }
.hero-stat .lbl { font-size: 12px; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.5px; }

.download-all-card {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border: 1px solid #a7f3d0;
    border-radius: 18px;
    padding: 28px 30px;
    margin-top: 28px;
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
}

.download-all-illustration {
    width: 72px;
    height: 72px;
    border-radius: 18px;
    background: #10b981;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    box-shadow: 0 12px 24px rgba(16, 185, 129, 0.3);
    flex-shrink: 0;
}

.download-all-text { flex: 1 1 250px; }
.download-all-text h3 { margin: 0 0 4px; font-size: 1.25rem; font-weight: 700; color: #064e3b; }
.download-all-text p  { margin: 0; color: #047857; font-size: 14px; }

.btn-download-all {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #fff;
    border: 0;
    padding: 12px 26px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 15px;
    box-shadow: 0 8px 18px rgba(16, 185, 129, 0.35);
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-download-all:hover {
    transform: translateY(-2px);
    color: #fff;
    box-shadow: 0 12px 24px rgba(16, 185, 129, 0.45);
}

.materials-section-title {
    margin: 38px 0 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.materials-section-title h4 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
}

.materials-section-title .count-pill {
    background: #eef2ff;
    color: #4338ca;
    font-weight: 600;
    font-size: 12px;
    padding: 4px 12px;
    border-radius: 30px;
}

.material-card {
    background: #fff;
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    border: 1px solid #eef0f5;
    transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
}

.material-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    border-color: #c7d2fe;
}

.material-pdf-icon {
    width: 64px;
    height: 64px;
    min-width: 64px;
    border-radius: 14px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    box-shadow: 0 8px 18px rgba(220, 38, 38, 0.25);
}

.material-card-body { flex: 1 1 240px; min-width: 0; }

.material-card-body h5 {
    margin: 0 0 4px;
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    word-break: break-word;
}

.material-card-body .desc {
    margin: 0 0 10px;
    color: #6b7280;
    font-size: 13.5px;
}

.material-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #f1f5f9;
    color: #475569;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
}

.material-actions {
    display: flex;
    gap: 8px;
    flex-shrink: 0;
}

.btn-material {
    border: 0;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: transform 0.2s, box-shadow 0.2s;
    text-decoration: none;
}

.btn-material:hover { transform: translateY(-2px); }

.btn-material-download {
    background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
    color: #fff;
    box-shadow: 0 6px 14px rgba(79, 70, 229, 0.3);
}
.btn-material-download:hover { color: #fff; box-shadow: 0 10px 20px rgba(79, 70, 229, 0.4); }

.btn-material-preview {
    background: #fff;
    color: #4338ca;
    border: 1.5px solid #c7d2fe !important;
}
.btn-material-preview:hover { background: #eef2ff; color: #4338ca; }

.empty-state {
    background: #fff;
    border-radius: 16px;
    padding: 60px 20px;
    text-align: center;
    border: 1px dashed #d1d5db;
}
.empty-state i { font-size: 3.5rem; color: #9ca3af; margin-bottom: 14px; }
.empty-state h4 { color: #374151; }

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: #4338ca;
    padding: 10px 20px;
    border-radius: 30px;
    font-weight: 500;
    border: 1px solid #e5e7eb;
    text-decoration: none;
    transition: all 0.2s;
}
.back-btn:hover {
    border-color: #c7d2fe;
    color: #4338ca;
    box-shadow: 0 6px 14px rgba(67, 56, 202, 0.12);
}

@media (max-width: 575px) {
    .materials-hero { padding: 32px 22px; border-radius: 18px; }
    .materials-hero h1 { font-size: 1.7rem; }
    .hero-stats { gap: 16px; }
    .material-card { flex-direction: column; align-items: flex-start; padding: 18px; }
    .material-actions { width: 100%; }
    .material-actions .btn-material { flex: 1; justify-content: center; }
    .download-all-card { padding: 22px; }
}
</style>

<div class="materials-page">
    <div class="container">
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-xl-10">
                @php
                    $totalSize = collect($materials)->sum(function ($m) { return $m->file_size ?? 0; });
                    $totalDownloads = collect($materials)->sum('download_count');
                    function fmt_bytes($bytes) {
                        if (!$bytes) return '0 B';
                        $u = ['B','KB','MB','GB','TB'];
                        $i = (int) floor(log($bytes, 1024));
                        return round($bytes / pow(1024, $i), 2) . ' ' . $u[$i];
                    }
                @endphp

                <!-- Hero -->
                <div class="materials-hero">
                    <div style="position: relative; z-index: 2;">
                        <span class="access-pill">
                            <i class="fas fa-check-circle"></i> Full access unlocked
                        </span>
                        <h1>{{ $course->title }}</h1>
                        <p class="hero-sub mb-0">Download or preview your study materials anytime.</p>

                        <div class="hero-stats">
                            <div class="hero-stat">
                                <div class="hero-stat-icon"><i class="fas fa-file-pdf"></i></div>
                                <div>
                                    <div class="num">{{ count($materials) }}</div>
                                    <div class="lbl">Materials</div>
                                </div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-icon"><i class="fas fa-database"></i></div>
                                <div>
                                    <div class="num">{{ fmt_bytes($totalSize) }}</div>
                                    <div class="lbl">Total Size</div>
                                </div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-icon"><i class="fas fa-download"></i></div>
                                <div>
                                    <div class="num">{{ $totalDownloads }}</div>
                                    <div class="lbl">Downloads</div>
                                </div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-icon"><i class="fas fa-infinity"></i></div>
                                <div>
                                    <div class="num">Lifetime</div>
                                    <div class="lbl">Access</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(count($materials) > 0)
                <!-- Download All -->
                <div class="download-all-card">
                    <div class="download-all-illustration">
                        <i class="fas fa-file-archive"></i>
                    </div>
                    <div class="download-all-text">
                        <h3>Download all {{ count($materials) }} {{ \Str::plural('material', count($materials)) }} in one ZIP</h3>
                        <p>Get the complete package — saves time and keeps everything organized.</p>
                    </div>
                    <a href="{{ route('courses.materials.download.all', $course->slug) }}" class="btn btn-download-all">
                        <i class="fas fa-cloud-download-alt me-2"></i> Download All (ZIP)
                    </a>
                </div>

                <!-- Individual Materials -->
                <div class="materials-section-title">
                    <h4>Individual Materials</h4>
                    <span class="count-pill">{{ count($materials) }}</span>
                </div>

                @foreach($materials as $material)
                <div class="material-card">
                    <div class="material-pdf-icon">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div class="material-card-body">
                        <h5>{{ $material->title }}</h5>
                        @if($material->description)
                            <p class="desc">{{ $material->description }}</p>
                        @endif
                        <div class="material-meta">
                            <span class="meta-chip"><i class="fas fa-file-pdf"></i> PDF</span>
                            <span class="meta-chip"><i class="fas fa-database"></i> {{ $material->file_size_formatted ?? fmt_bytes($material->file_size ?? 0) }}</span>
                            <span class="meta-chip"><i class="fas fa-download"></i> {{ $material->download_count ?? 0 }} downloads</span>
                        </div>
                    </div>
                    <div class="material-actions">
                        <a href="{{ route('courses.materials.view', ['slug' => $course->slug, 'material' => $material->id]) }}" class="btn-material btn-material-preview" title="Preview">
                            <i class="fas fa-eye"></i> Preview
                        </a>
                        <a href="{{ route('courses.materials.download', ['slug' => $course->slug, 'material' => $material->id]) }}" class="btn-material btn-material-download">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                </div>
                @endforeach
                @else
                <div class="empty-state mt-4">
                    <i class="fas fa-folder-open"></i>
                    <h4>No materials available yet</h4>
                    <p class="text-muted mb-0">The instructor will add study materials to this course soon.</p>
                </div>
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('courses.show', $course->slug) }}" class="back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Course
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
@if(session('materials_payment_success'))
<div class="modal fade" id="materialsPaymentSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i> Payment successful</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 px-4">
                <p class="mb-0">{{ session('materials_payment_success') }}</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>
@endif
@endpush

@push('scripts')
@if(session('materials_payment_success'))
<script>
$(function () {
    $('#materialsPaymentSuccessModal').modal('show');
});
</script>
@endif
@endpush
