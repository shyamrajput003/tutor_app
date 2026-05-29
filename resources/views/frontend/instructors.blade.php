@extends('frontend.layouts.app')
@section('title', $title)
@section('content')
<style>
    /* ---------- Instructors page layout ---------- */
    .team-page .team-one__single {
        overflow: visible;
    }

    .team-page .team-one__img {
        overflow: hidden;
        border-radius: 10px;
    }

    .team-page--instructors {
        padding-top: clamp(48px, 7vw, 84px);
        padding-bottom: clamp(28px, 5vw, 56px);
        scroll-margin-top: 88px;
        margin-top: 124px !important;
    }

    /* ---------- instructor-filter (BEM): search bar ---------- */
    .instructor-filter {
        background: #fff;
        border-radius: 12px;
        padding: clamp(16px, 2.5vw, 22px) clamp(16px, 3vw, 24px);
        margin-bottom: clamp(24px, 4vw, 36px);
        box-shadow: 0 4px 24px rgba(17, 24, 39, 0.07);
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .instructor-filter__grid {
        display: grid;
        gap: 1rem 1rem;
        grid-template-columns: minmax(0, 1fr);
        align-items: end;
    }

    @media (min-width: 576px) {
        .instructor-filter__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .instructor-filter__field--stretch-sm {
            grid-column: 1 / -1;
        }
    }

    @media (min-width: 992px) {
        .instructor-filter__grid {
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1.15fr) minmax(0, 0.95fr) auto;
            gap: 1rem 1.25rem;
        }

        .instructor-filter__field--stretch-sm {
            grid-column: auto;
        }
    }

    .instructor-filter__field {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        min-width: 0;
    }

    .instructor-filter__label {
        font-weight: 600;
        font-size: 13px;
        line-height: 1.25;
        color: #374151;
        margin-bottom: 8px;
    }

    .instructor-filter__label-gap {
        min-height: calc(13px * 1.25 + 0px);
        margin-bottom: 8px;
        visibility: hidden;
        pointer-events: none;
        font-size: 13px;
        line-height: 1.25;
        font-weight: 600;
        user-select: none;
    }

    @media (max-width: 991px) {
        .instructor-filter__label-gap {
            display: none;
        }
    }

    .instructor-filter__control {
        width: 100%;
        height: 48px;
        min-height: 48px;
        max-height: 48px;
        box-sizing: border-box;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background-color: #fff;
        font-size: 14px;
        line-height: 1.25;
        padding: 0 0.9rem;
        color: #111827;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .instructor-filter__field input.instructor-filter__control {
        padding-top: 0;
        padding-bottom: 0;
    }

    .instructor-filter__control:focus {
        border-color: #667eea;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
    }

    .instructor-filter__control--select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
        padding-right: 2.5rem;
        padding-top: 0;
        padding-bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.85rem center;
        background-size: 14px;
    }

    /* Skip global nice-select plugin — keeps height aligned with text inputs */
    .instructor-filter .nice-select {
        display: none !important;
    }

    .instructor-filter select.instructor-filter__control {
        display: block !important;
    }

    .instructor-filter__btn-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    @media (max-width: 575px) {
        .instructor-filter__btn-row {
            width: 100%;
        }

        .instructor-filter__btn-row > * {
            flex: 1 1 calc(50% - 5px);
            min-width: 0;
            justify-content: center;
        }
    }

    .instructor-filter__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 0 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: opacity 0.15s ease, transform 0.15s ease;
    }

    .instructor-filter__btn--primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff !important;
        box-shadow: 0 4px 14px rgba(102, 126, 234, 0.35);
    }

    .instructor-filter__btn--primary:hover {
        opacity: 0.95;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .instructor-filter__btn--ghost {
        background: transparent;
        color: #667eea !important;
        border: 1px solid #667eea;
        box-shadow: none;
    }

    .instructor-filter__btn--ghost:hover {
        background: rgba(102, 126, 234, 0.08);
        color: #5568d3 !important;
    }

    /* ---------- Instructor cards (scoped) ---------- */
    .team-page--instructors .team-one__single {
        margin-bottom: 28px;
        border-radius: 12px;
    }

    .team-page.team-page--instructors .team-one__img {
        aspect-ratio: 4 / 5;
        min-height: 220px;
        background: linear-gradient(145deg, #e8eef8 0%, #f4f6fb 100%);
    }

    .team-page.team-page--instructors .team-one__img img {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 0;
        object-fit: cover;
        object-position: center top;
        border-radius: 10px;
    }

    @media (min-width: 768px) {
        .team-page.team-page--instructors .team-one__img {
            min-height: 280px;
        }
    }

    .team-page--instructors .team-one__content {
        padding-left: 10px;
        padding-right: 10px;
        padding-bottom: 14px;
    }

    .team-page--instructors .team-one__single-bg-shape {
        min-height: 118px;
        height: auto;
        background-position: bottom center;
    }

    .team-page--instructors .team-one__title {
        margin-bottom: 4px;
        line-height: 1.25;
    }

    .team-page--instructors .team-one__title a {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }

    .team-page--instructors .team-one__sub-title {
        margin-bottom: 2px;
        line-height: 1.35;
        font-size: 13px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }

    .team-page--instructors .team-one__experience {
        margin-top: 2px;
        margin-bottom: 0;
        line-height: 1.35;
        font-size: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
        opacity: 0.95;
    }

    .team-page--instructors .team-one__plus-and-social {
        margin-bottom: 4px;
    }

    /* Pagination (match /test-series) */
    .instructors-pagination .pagination-wrapper {
        margin-top: 40px;
        text-align: center;
    }

    .instructors-pagination .pagination {
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .instructors-pagination .page-item {
        margin: 0;
    }

    .instructors-pagination .page-link {
        border: none;
        padding: 12px 18px;
        border-radius: 10px !important;
        color: #667eea;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        min-width: 45px;
        text-align: center;
    }

    .instructors-pagination .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .instructors-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .instructors-pagination .page-item.disabled .page-link {
        background: #f8f9fa;
        color: #dee2e6;
        pointer-events: none;
        box-shadow: none;
    }

    .instructors-pagination .page-item:first-child .page-link,
    .instructors-pagination .page-item:last-child .page-link {
        padding: 12px 16px;
    }

    .instructors-pagination .page-item:first-child .page-link i,
    .instructors-pagination .page-item:last-child .page-link i {
        font-size: 12px;
    }

    .instructors-pagination .pagination-info {
        font-size: 14px;
    }

    .instructors-pagination .pagination-info p {
        background: #f8f9fa;
        padding: 10px 20px;
        border-radius: 30px;
        display: inline-block;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
</style>

<!--Team Page Start-->
<section class="team-page team-page--instructors mt-4 mt-md-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">Meet Our Expert Instructors</h2>
                    <p class="section-title__text">Learn from the best teachers in their respective fields</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <form method="get" action="{{ route('instructors') }}" class="instructor-filter" id="instructors-filter-form" novalidate>
                    <div class="instructor-filter__grid">
                        <div class="instructor-filter__field">
                            <label class="instructor-filter__label" for="filter-name">Name</label>
                            <input type="text" id="filter-name" name="name" class="instructor-filter__control"
                                   value="{{ request('name') }}"
                                   placeholder="Search by instructor name"
                                   autocomplete="off">
                        </div>
                        <div class="instructor-filter__field">
                            <label class="instructor-filter__label" for="filter-address">Address / Location</label>
                            <input type="text" id="filter-address" name="address" class="instructor-filter__control"
                                   value="{{ request('address') }}"
                                   placeholder="City, state, area…"
                                   autocomplete="off">
                        </div>
                        <div class="instructor-filter__field instructor-filter__field--stretch-sm">
                            <label class="instructor-filter__label" for="filter-gender">Gender</label>
                            <select id="filter-gender" name="gender" class="instructor-filter__control instructor-filter__control--select ignore">
                                <option value="">Any</option>
                                <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ request('gender') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="instructor-filter__field instructor-filter__field--stretch-sm instructor-filter__field--actions">
                            <div class="instructor-filter__label-gap" aria-hidden="true">&nbsp;</div>
                            <div class="instructor-filter__btn-row">
                                <button type="submit" class="instructor-filter__btn instructor-filter__btn--primary">Apply filters</button>
                                @if(request()->filled('name') || request()->filled('address') || request()->filled('gender'))
                                    <a href="{{ route('instructors') }}" class="instructor-filter__btn instructor-filter__btn--ghost">Clear</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row g-4 instructor-grid">
            @forelse($teachers as $teacher)
            @php
                $instructorImgFallback = 'https://ui-avatars.com/api/?' . http_build_query([
                    'name' => $teacher->name,
                    'background' => '4ECDC4',
                    'color' => 'fff',
                    'size' => '512',
                ]);
            @endphp
            <!--Team One Single Start-->
                <div class="col-12 col-sm-6 col-xl-3 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="{{ $teacher->profile_image_url }}" alt="{{ $teacher->first_name }}"
                                     loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src={{ \Illuminate\Support\Js::from($instructorImgFallback) }}">
                            </div>
                            <div class="team-one__content">
                                <div class="team-one__single-bg-shape"
                                    style="background-image: url({{ asset('assets/frontend/images/shapes/team-one-single-bg-shape.png') }});">
                                </div>
                                <div class="team-one__content-shape-1">
                                    <img src="{{ asset('assets/frontend/images/shapes/team-one-content-shape-1.png') }}" alt="">
                                </div>
                                <div class="team-one__content-shape-2">
                                    <img src="{{ asset('assets/frontend/images/shapes/team-one-content-shape-2.png') }}" alt="">
                                </div>
                                <div class="team-one__plus-and-social">
                                    <div class="team-one__plus">
                                        <span class="icon-plus"></span>
                                    </div>
                                </div>
                                <h3 class="team-one__title">
                                    <a href="{{ instructor_show_url($teacher) }}" title="{{ $teacher->first_name }}">{{ Str::limit($teacher->first_name, 28) }}</a>
                                </h3>
                                <p class="team-one__sub-title">
                                    @if($teacher->specialization)
                                        {{ $teacher->specialization }}
                                    @else
                                        Expert Teacher
                                    @endif
                                </p>
                                @if(isset($teacher->experience) && $teacher->experience !== '')
                                @php
                                    $expRaw = trim((string) $teacher->experience);
                                    $expNorm = preg_replace('/(\d)(years?)\b/i', '$1 $2', $expRaw);
                                    $expNorm = preg_replace('/\byears?\s+years?\b/i', 'years', $expNorm);
                                    $expNorm = preg_replace('/\byears?\s*years?\b/i', 'years', $expNorm);
                                    if (preg_match('/\bexperience\b/i', $expNorm)) {
                                        $expLine = $expNorm;
                                    } elseif (preg_match('/\byear/i', $expNorm)) {
                                        $expLine = stripos($expNorm, 'experience') !== false
                                            ? $expNorm
                                            : $expNorm . ' experience';
                                    } else {
                                        $expLine = $expNorm . ' years experience';
                                    }
                                @endphp
                                <p class="team-one__experience">{{ $expLine }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            <!--Team One Single End-->
            @empty
            <div class="col-12">
                <div class="text-center">
                    <h3>No instructors found</h3>
                    @if(request()->filled('name') || request()->filled('address') || request()->filled('gender'))
                        <p>Try different filters or <a href="{{ route('instructors') }}">view all instructors</a>.</p>
                    @else
                        <p>Please check back later.</p>
                    @endif
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination (same UX as /test-series) -->
        @if($teachers->hasPages())
        <div class="row instructors-pagination">
            <div class="col-12">
                <div class="pagination-wrapper">
                    <nav aria-label="Instructors pagination">
                        <ul class="pagination">
                            @if($teachers->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $teachers->previousPageUrl() }}" rel="prev">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif

                            @php
                                $start = max(1, $teachers->currentPage() - 2);
                                $end = min($teachers->lastPage(), $teachers->currentPage() + 2);
                                $showDotsStart = $start > 2;
                                $showDotsEnd = $end < $teachers->lastPage() - 1;
                            @endphp

                            @if($start > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $teachers->url(1) }}">1</a>
                                </li>
                                @if($showDotsStart)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                            @endif

                            @for($page = $start; $page <= $end; $page++)
                                @if($page == $teachers->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $teachers->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor

                            @if($end < $teachers->lastPage())
                                @if($showDotsEnd)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link" href="{{ $teachers->url($teachers->lastPage()) }}">{{ $teachers->lastPage() }}</a>
                                </li>
                            @endif

                            @if($teachers->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $teachers->nextPageUrl() }}" rel="next">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    <div class="pagination-info text-center mt-3">
                        <p class="text-muted mb-0">
                            Showing <span class="fw-bold text-primary">{{ $teachers->firstItem() ?? 0 }}</span>
                            to <span class="fw-bold text-primary">{{ $teachers->lastItem() ?? 0 }}</span>
                            of <span class="fw-bold text-primary">{{ $teachers->total() }}</span> instructors
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
<!--Team Page End-->

@endsection