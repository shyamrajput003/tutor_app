@extends('student.layouts.app')

@section('title', 'Test Series')
@section('content')
<style>
:root {
    --primary: #4361ee;
    --primary-light: #4895ef;
    --primary-dark: #3f37c9;
    --secondary: #7209b7;
    --success: #4cc9f0;
    --warning: #f72585;
    --info: #4895ef;
    --dark: #1e1e2f;
    --gray: #64748b;
    --light: #f8fafc;
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #f1f5f9;
    font-family: 'Inter', sans-serif;
}

/* Safety: if template loader overlay gets stuck, it blocks inputs */
.loader-wrapper {
    display: none !important;
    pointer-events: none !important;
}

/* Modern Header */
.modern-header {
    background: linear-gradient(135deg, #4361ee 0%, #7209b7 50%, #3f37c9 100%);
    padding: 40px 0;
    margin-bottom: 30px;
    border-radius: 0 0 40px 40px;
    position: relative;
    overflow: hidden;
}

.modern-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 30s linear infinite;
    pointer-events: none;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.header-content {
    position: relative;
    z-index: 2;
}

.header-title {
    font-size: 2.8rem;
    font-weight: 800;
    color: white;
    margin-bottom: 10px;
    text-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.header-subtitle {
    color: rgba(255,255,255,0.9);
    font-size: 1.1rem;
    margin-bottom: 0;
}

/* Language & Action Buttons */
.lang-selector {
    background: rgba(255,255,255,0.15);
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50px;
    padding: 10px 25px;
    color: white;
    font-weight: 600;
    backdrop-filter: blur(10px);
    cursor: pointer;
    transition: all 0.3s;
}

.lang-selector:hover {
    background: rgba(255,255,255,0.25);
    border-color: white;
}

.history-btn {
    background: white;
    border: none;
    border-radius: 50px;
    padding: 10px 30px;
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

.history-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    color: var(--primary-dark);
}

/* Ongoing Tests Section */
.ongoing-wrapper {
    background: white;
    border-radius: 25px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.05);
}

.ongoing-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
}

.ongoing-title {
    display: flex;
    align-items: center;
    gap: 15px;
}

.ongoing-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #4361ee, #7209b7);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.ongoing-text h3 {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 5px;
}

.ongoing-text p {
    color: var(--gray);
    margin: 0;
    font-size: 0.9rem;
}

.ongoing-badge {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    color: white;
    padding: 8px 20px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 0.9rem;
}

.ongoing-card {
    background: #f8fafc;
    border-radius: 20px;
    padding: 20px;
    transition: all 0.3s;
    border: 1px solid #e2e8f0;
    position: relative;
}

.ongoing-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(67, 97, 238, 0.1);
    border-color: var(--primary);
}

.ongoing-time {
    position: absolute;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #4361ee, #7209b7);
    color: white;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 600;
}

.ongoing-card-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 15px;
    padding-right: 80px;
}

.ongoing-progress {
    margin: 20px 0;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 0.85rem;
    color: var(--gray);
    margin-bottom: 8px;
}

.progress-track {
    height: 8px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #4361ee, #7209b7);
    border-radius: 10px;
    transition: width 0.5s ease;
}

.resume-link {
    display: block;
    text-align: center;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px;
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}

.resume-link:hover {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    border-color: transparent;
    color: white;
}

/* Sidebar Categories */
.categories-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
    position: sticky;
    top: 20px;
}

.categories-header {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    color: white;
    padding: 20px;
    cursor: pointer;
    transition: all 0.3s;
}

.categories-header h5 {
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.categories-header i {
    transition: transform 0.3s;
}

.categories-header[aria-expanded="true"] i {
    transform: rotate(180deg);
}

.categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.category-item {
    border-bottom: 1px solid #e2e8f0;
}

.category-link {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: var(--dark);
    text-decoration: none;
    transition: all 0.3s;
    gap: 12px;
}

.category-link:hover {
    background: #f8fafc;
    padding-left: 25px;
}

.category-link.active {
    background: linear-gradient(135deg, #4361ee10, #7209b710);
    color: var(--primary);
    font-weight: 600;
    border-left: 4px solid var(--primary);
}

.category-icon {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.category-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.category-icon i {
    font-size: 1.2rem;
    color: white;
}

/* Filter Section */
.filter-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
    position: relative;
    z-index: 5;
}

/* Force filter controls clickable even if any overlay exists */
.filter-card,
.filter-card * {
    pointer-events: auto !important;
}

.search-box,
.filter-select,
.filter-btn,
.clear-btn {
    position: relative;
    z-index: 10000;
}

/* Search input (simple + reliable) */
.input-group-text {
    border: 2px solid #e2e8f0;
    border-right: 0;
    border-radius: 15px 0 0 15px;
}
#searchInput {
    border: 2px solid #e2e8f0;
    border-left: 0;
    border-radius: 0 15px 15px 0;
    padding: 12px 16px;
    font-size: 0.95rem;
}
.input-group:focus-within #searchInput,
.input-group:focus-within .input-group-text {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
}

.filter-select {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    padding: 12px 20px;
    width: 100%;
    font-size: 0.95rem;
    color: var(--dark);
    cursor: pointer;
    transition: all 0.3s;
}

.filter-select:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
}

.filter-btn {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    border: none;
    border-radius: 15px;
    padding: 12px 25px;
    color: white;
    font-weight: 600;
    width: 100%;
    transition: all 0.3s;
}

.filter-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
}

.clear-btn {
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    padding: 12px 25px;
    color: var(--gray);
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    width: 100%;
    transition: all 0.3s;
}

.clear-btn:hover {
    background: #fee2e2;
    border-color: #ef4444;
    color: #ef4444;
}

/* Subcategory Chips */
.subcategory-section {
    margin-bottom: 25px;
}

.subcategory-title {
    font-size: 0.9rem;
    color: var(--gray);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.chip-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.chip {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 30px;
    padding: 8px 18px;
    color: var(--dark);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.chip:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
}

.chip.active {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    border-color: transparent;
    color: white;
}

.chip img {
    width: 18px;
    height: 18px;
    border-radius: 5px;
    object-fit: cover;
}

/* Test Cards */
.test-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
    height: 100%;
    position: relative;
}

.test-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(67, 97, 238, 0.1);
    border-color: var(--primary);
}

.featured-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #f72585, #b5179e);
    color: white;
    padding: 6px 15px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 2;
    box-shadow: 0 5px 15px rgba(247, 37, 133, 0.3);
}

.category-image-wrapper {
    height: 160px;
    position: relative;
    overflow: hidden;
}

.category-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.test-card:hover .category-image {
    transform: scale(1.1);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    pointer-events: none;
}

.category-chip {
    position: absolute;
    bottom: 15px;
    left: 15px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    padding: 6px 15px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 2;
}

.status-indicator {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 2;
}

.status-active {
    background: #4cc9f0;
    color: white;
}

.status-inactive {
    background: #f72585;
    color: white;
}

.test-content {
    padding: 20px;
}

.test-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 10px;
    line-height: 1.4;
}

.test-description {
    color: var(--gray);
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 15px;
    min-height: 60px;
}

.price-tag {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 15px;
}

.price-free {
    background: #d1fae5;
    color: #059669;
}

.price-paid {
    background: #fee2e2;
    color: #dc2626;
}

.price-paid i {
    margin-right: 5px;
}

.test-actions {
    display: flex;
    gap: 10px;
}

.start-btn {
    flex: 1;
    background: linear-gradient(135deg, #4361ee, #7209b7);
    border: none;
    border-radius: 15px;
    padding: 12px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.start-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
    color: white;
}

.preview-btn {
    width: 45px;
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    color: var(--gray);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    font-size: 1.1rem;
    text-decoration: none;
}

.preview-btn:hover {
    border-color: var(--primary);
    background: var(--primary);
    color: white;
}

/* Pagination */
.pagination-wrapper {
    margin-top: 40px;
}

.pagination {
    gap: 8px;
}

.page-link {
    border: none;
    border-radius: 15px;
    padding: 10px 16px;
    color: var(--gray);
    font-weight: 500;
    background: white;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
}

.page-link:hover {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(67, 97, 238, 0.2);
    border-color: transparent;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    color: white;
    border-color: transparent;
}

.page-item.disabled .page-link {
    background: #f1f5f9;
    color: #94a3b8;
    border-color: #e2e8f0;
}

/* Empty State */
.empty-wrapper {
    background: white;
    border-radius: 25px;
    padding: 60px 20px;
    text-align: center;
    border: 1px solid #e2e8f0;
}

.empty-icon {
    font-size: 5rem;
    color: var(--primary);
    opacity: 0.5;
    margin-bottom: 20px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 1; }
}

.empty-wrapper h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-wrapper p {
    color: var(--gray);
    margin-bottom: 25px;
}

.reset-filter-btn {
    background: linear-gradient(135deg, #4361ee, #7209b7);
    border: none;
    border-radius: 15px;
    padding: 12px 35px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.reset-filter-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .header-title {
        font-size: 2rem;
    }
    
    .ongoing-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .test-title {
        font-size: 1.1rem;
    }
    
    .pagination {
        gap: 5px;
    }
    
    .page-link {
        padding: 8px 12px;
        font-size: 0.9rem;
    }
}

/* Loading Animation */
.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
</style>
@php $isHindi = (isset($lang) && $lang === 'hi'); @endphp
<div class="page-body">
    <!-- Modern Header -->
    <div class="modern-header">
        <div class="container">
            <div class="header-content">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h1 class="header-title">
                            <i class="fas fa-layer-group me-3"></i>
                            {{ $isHindi ? 'टेस्ट सीरीज़' : 'Test Series' }}
                        </h1>
                        <p class="header-subtitle">
                            {{ $isHindi ? 'अपने कौशल को निखारें और परीक्षा की तैयारी करें' : 'Sharpen your skills and prepare for exams' }}
                        </p>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex justify-content-end gap-3">
                            <select id="languageSelect" class="lang-selector">
                                <option value="en" {{ (!$isHindi) ? 'selected' : '' }}>🇬🇧 English</option>
                                <option value="hi" {{ ($isHindi) ? 'selected' : '' }}>🇮🇳 हिंदी</option>
                            </select>
                            <a href="{{ route('student.tests.history', ['lang' => $lang ?? 'en']) }}" class="history-btn">
                                <i class="fas fa-history"></i>
                                {{ $isHindi ? 'इतिहास' : 'History' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Ongoing Tests -->
        @if($ongoingTests->count() > 0)
        <div class="ongoing-wrapper">
            <div class="ongoing-header">
                <div class="ongoing-title">
                    <div class="ongoing-icon">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <div class="ongoing-text">
                        <h3>{{ $isHindi ? 'जारी टेस्ट' : 'Ongoing Tests' }}</h3>
                        <p>{{ $isHindi ? 'जहां से छोड़ा था वहां से जारी रखें' : 'Continue where you left off' }}</p>
                    </div>
                </div>
                <span class="ongoing-badge">
                    {{ $ongoingTests->count() }} {{ $isHindi ? 'सक्रिय' : 'Active' }}
                </span>
            </div>

            <div class="row g-4">
                @foreach($ongoingTests as $ongoing)
                <div class="col-lg-4 col-md-6">
                    <div class="ongoing-card">
                        <span class="ongoing-time">
                            <i class="far fa-clock me-1"></i>
                            {{ floor($ongoing->remaining_time/60) }}:{{ sprintf('%02d', $ongoing->remaining_time%60) }}
                        </span>
                        
                        <h6 class="ongoing-card-title">{{ Str::limit($ongoing->testSeries->title, 35) }}</h6>
                        
                        <div class="ongoing-progress">
                            <div class="progress-info">
                                <span>{{ $isHindi ? 'प्रगति' : 'Progress' }}</span>
                                <span>{{ number_format(($ongoing->time_spent/($ongoing->selected_duration*60))*100, 0) }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" 
                                     style="width: {{ min(($ongoing->time_spent/($ongoing->selected_duration*60))*100, 100) }}%"></div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ $ongoing->started_at->format('d M, h:i A') }}
                            </small>
                        </div>
                        
                        <a href="{{ route('student.tests.resume', [$ongoing->id, 'lang' => $lang ?? 'en']) }}" class="resume-link">
                            <i class="fas fa-play me-2"></i> {{ $isHindi ? 'जारी रखें' : 'Resume' }}
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Main Content -->
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="categories-card">
                    <div class="categories-header" data-bs-toggle="collapse" data-bs-target="#categoriesCollapse">
                        <h5>
                            <i class="fas fa-list-ul"></i>
                            {{ $isHindi ? 'श्रेणियाँ' : 'Categories' }}
                            <i class="fas fa-chevron-down ms-auto"></i>
                        </h5>
                    </div>
                    <div class="collapse show" id="categoriesCollapse">
                        <ul class="categories-list">
                            <li class="category-item">
                                <a href="{{ route('student.tests.index', ['lang' => $lang ?? 'en']) }}" 
                                   class="category-link {{ !$categoryId ? 'active' : '' }}">
                                    <div class="category-icon" style="background: linear-gradient(135deg, #4361ee, #7209b7);">
                                        <i class="fas fa-th-large"></i>
                                    </div>
                                    <span>{{ $isHindi ? 'सभी टेस्ट' : 'All Tests' }}</span>
                                </a>
                            </li>
                            @forelse($categories as $cat)
                            <li class="category-item">
                                <a href="{{ route('student.tests.index', ['category_id' => $cat->id, 'lang' => $lang ?? 'en']) }}" 
                                   class="category-link {{ $categoryId == $cat->id ? 'active' : '' }}">
                                    <div class="category-icon">
                                        @if($cat->image)
                                            <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}">
                                        @else
                                            <div style="width:100%; height:100%; background: linear-gradient(135deg, #f093fb, #f5576c); display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-folder" style="color: white;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <span>{{ $cat->name }}</span>
                                </a>
                            </li>
                            @empty
                            <li class="p-4 text-center text-muted">
                                {{ $isHindi ? 'कोई श्रेणी नहीं' : 'No categories' }}
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Area -->
            <div class="col-lg-9">
                <!-- Filters -->
                <div class="filter-card">
                    <form id="filterForm" method="GET" action="{{ route('student.tests.index') }}">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <div class="input-group" style="position:relative; z-index: 20000;">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input
                                        type="search"
                                        class="form-control"
                                        id="searchInput"
                                        name="search"
                                        autocomplete="off"
                                        spellcheck="false"
                                        placeholder="{{ $isHindi ? 'टेस्ट सीरीज़ खोजें...' : 'Search test series...' }}"
                                        value="{{ request('search') }}">
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <select name="type" class="filter-select">
                                    <option value="">{{ $isHindi ? 'सभी प्रकार' : 'All Types' }}</option>
                                    <option value="free" {{ request('type') == 'free' ? 'selected' : '' }}>{{ $isHindi ? 'मुफ्त' : 'Free' }}</option>
                                    <option value="paid" {{ request('type') == 'paid' ? 'selected' : '' }}>{{ $isHindi ? 'सशुल्क' : 'Paid' }}</option>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <input type="hidden" name="lang" value="{{ $lang ?? 'en' }}">
                                    <input type="hidden" name="category_id" value="{{ $categoryId }}">
                                    <button type="submit" class="filter-btn">
                                        <i class="fas fa-filter me-2"></i>
                                        {{ $isHindi ? 'फ़िल्टर' : 'Filter' }}
                                    </button>
                                    @if(request()->hasAny(['search', 'type']))
                                    <a href="{{ route('student.tests.index', ['category_id' => $categoryId, 'lang' => $lang ?? 'en']) }}" 
                                       class="clear-btn">
                                        <i class="fas fa-times"></i>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Subcategories -->
                @if($categoryId && $subcategories->count() > 0)
                <div class="subcategory-section">
                    <div class="subcategory-title">
                        <i class="fas fa-tags"></i>
                        {{ $isHindi ? 'उप-श्रेणियाँ' : 'Subcategories' }}
                    </div>
                    <div class="chip-container">
                        <a href="{{ route('student.tests.index', ['category_id' => $categoryId, 'lang' => $lang ?? 'en']) }}" 
                           class="chip {{ !$subcategoryId ? 'active' : '' }}">
                            <i class="fas fa-th"></i>
                            {{ $isHindi ? 'सभी' : 'All' }}
                        </a>
                        @foreach($subcategories as $subcat)
                        <a href="{{ route('student.tests.index', ['category_id' => $categoryId, 'subcategory_id' => $subcat->id, 'lang' => $lang ?? 'en']) }}" 
                           class="chip {{ $subcategoryId == $subcat->id ? 'active' : '' }}">
                            @if($subcat->image)
                                <img src="{{ $subcat->image_url }}" alt="">
                            @else
                                <i class="fas fa-tag"></i>
                            @endif
                            {{ $subcat->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Test Series Grid -->
                <div class="row g-4">
                    @forelse($testSeries as $test)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="test-card">
                            @if($test->is_featured)
                            <div class="featured-badge">
                                <i class="fas fa-crown me-1"></i> {{ $isHindi ? 'फीचर्ड' : 'Featured' }}
                            </div>
                            @endif

                            <!-- Category Image -->
                            <div class="category-image-wrapper">
                                @if($test->category && $test->category->image)
                                    <img src="{{ $test->category->image_url }}" 
                                         alt="{{ $test->category->name }}" 
                                         class="category-image">
                                @else
                                    <div class="category-image" style="background: linear-gradient(135deg, #4361ee, #7209b7);"></div>
                                @endif
                                <div class="image-overlay"></div>
                                
                                <!-- Category Name Chip -->
                                <div class="category-chip">
                                    <i class="fas fa-folder"></i>
                                    {{ $test->category->name ?? ($isHindi ? 'बिना श्रेणी' : 'Uncategorized') }}
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <span class="status-indicator {{ $test->status ? 'status-active' : 'status-inactive' }}">
                                <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                {{ $test->status ? ($isHindi ? 'सक्रिय' : 'Active') : ($isHindi ? 'निष्क्रिय' : 'Inactive') }}
                            </span>

                            <!-- Content -->
                            <div class="test-content">
                                <h3 class="test-title">{{ Str::limit($test->title, 40) }}</h3>
                                <p class="test-description">{{ Str::limit($test->description, 60) }}</p>

                                <!-- Price -->
                                <div class="price-tag {{ $test->is_paid ? 'price-paid' : 'price-free' }}">
                                    @if($test->is_paid)
                                        <i class="fas fa-rupee-sign"></i> {{ number_format($test->price, 2) }}
                                    @else
                                        <i class="fas fa-gift"></i> {{ $isHindi ? 'मुफ्त' : 'Free' }}
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="test-actions">
                                    <a href="{{ route('student.tests.show', [$test->id, 'lang' => $lang ?? 'en']) }}" 
                                       class="start-btn">
                                        <i class="fas fa-play-circle"></i>
                                        {{ $isHindi ? 'शुरू करें' : 'Start' }}
                                    </a>
                                    <a href="#" class="preview-btn" onclick="showPreview({{ $test->id }}); return false;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-wrapper">
                            <div class="empty-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h3>{{ $isHindi ? 'कोई टेस्ट नहीं' : 'No Tests Found' }}</h3>
                            <p>
                                @if(request()->hasAny(['search', 'type']))
                                    {{ $isHindi ? 'आपके फ़िल्टर के अनुसार कोई टेस्ट नहीं मिला' : 'No tests match your filters' }}
                                @else
                                    {{ $isHindi ? 'इस श्रेणी में कोई टेस्ट उपलब्ध नहीं है' : 'No tests available in this category' }}
                                @endif
                            </p>
                            @if(request()->hasAny(['search', 'type']))
                            <a href="{{ route('student.tests.index', ['category_id' => $categoryId, 'lang' => $lang ?? 'en']) }}" 
                               class="reset-filter-btn">
                                <i class="fas fa-redo me-2"></i>
                                {{ $isHindi ? 'रीसेट करें' : 'Reset Filters' }}
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($testSeries->hasPages())
                <div class="pagination-wrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            {{-- Previous Page --}}
                            @if($testSeries->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $testSeries->previousPageUrl() }}" rel="prev">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach($testSeries->getUrlRange(1, $testSeries->lastPage()) as $page => $url)
                                @if($page >= $testSeries->currentPage() - 2 && $page <= $testSeries->currentPage() + 2)
                                    <li class="page-item {{ $page == $testSeries->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach

                            {{-- Next Page --}}
                            @if($testSeries->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $testSeries->nextPageUrl() }}" rel="next">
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
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header" style="background: linear-gradient(135deg, #4361ee, #7209b7);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-eye me-2"></i>
                    {{ $isHindi ? 'त्वरित पूर्वावलोकन' : 'Quick Preview' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center" id="previewContent">
                <div class="py-4">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted">{{ $isHindi ? 'लोड हो रहा है...' : 'Loading...' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Safety: ensure template loader overlay is hidden
    $('.loader-wrapper').hide();

    // Language selector
    $('#languageSelect').change(function() {
        const lang = $(this).val();
        const href = window.location.href;
        
        if (href.includes('lang=')) {
            window.location.href = href.replace(/lang=[^&]*/g, 'lang=' + lang);
        } else {
            const separator = href.includes('?') ? '&' : '?';
            window.location.href = href + separator + 'lang=' + lang;
        }
    });

    // Pagination should navigate normally (no AJAX here).
    // Just smooth-scroll after full page load if there's a page param.
    if (new URLSearchParams(window.location.search).has('page')) {
        $('html, body').animate({ scrollTop: $('.filter-card').offset().top - 100 }, 300);
    }
});

// Preview function
function showPreview(testId) {
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    
    // Here you can load preview data via AJAX
    $('#previewContent').html(`
        <div class="text-center py-4">
            <i class="fas fa-rocket fa-3x text-primary mb-3"></i>
            <h5 class="mb-3">${$('#languageSelect').val() === 'hi' ? 'जल्द ही आ रहा है' : 'Coming Soon'}</h5>
            <p class="text-muted mb-0">
                ${$('#languageSelect').val() === 'hi' 
                    ? 'प्रीव्यू सुविधा जल्द ही उपलब्ध होगी' 
                    : 'Preview feature will be available soon'}
            </p>
        </div>
    `);
    
    modal.show();
}
</script>
@endsection