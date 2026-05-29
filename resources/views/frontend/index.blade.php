@extends('frontend.layouts.app')
@section('title', $title)
@section('content')
<style>
    .banner-one__category-search-inner {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    background: white;
    padding: 10px;
    border-radius: 50px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.banner-one__category-select-box {
    flex-shrink: 0;
}

.banner-one__category-select-box .select-box select {
    padding: 12px 20px;
    border-radius: 40px;
    border: 1px solid #e0e0e0;
    background: white;
    font-size: 14px;
    cursor: pointer;
    outline: none;
    transition: all 0.3s ease;
}

.banner-one__category-select-box .select-box select:hover {
    border-color: #667eea;
}

.banner-one__category-form {
    flex: 1;
    display: flex;
    gap: 10px;
    align-items: center;
}

.banner-one__category-input {
    flex: 1;
    position: relative;
}

.banner-one__category-input input {
    width: 100%;
    padding: 12px 20px;
    border-radius: 40px;
    border: 1px solid #e0e0e0;
    font-size: 14px;
    outline: none;
    transition: all 0.3s ease;
}

.banner-one__category-input input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

.banner-one__category-btn {
    padding: 12px 35px;
    border-radius: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.banner-one__category-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102,126,234,0.3);
}

.banner-one__tags {
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}

.banner-one__tags a {
    padding: 6px 18px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    color: #000000;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.banner-one__tags a:hover {
    background: white;
    color: #667eea;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .banner-one__category-search-inner {
        flex-direction: column;
        border-radius: 20px;
        padding: 15px;
    }
    
    .banner-one__category-form {
        width: 100%;
        flex-direction: column;
    }
    
    .banner-one__category-btn {
        width: 100%;
    }
    
    .banner-one__category-select-box {
        width: 100%;
    }
    
    .banner-one__category-select-box .select-box select {
        width: 100%;
    }
}

.enroll-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    background: #fff;
    min-width: 180px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: 0.3s ease;
    z-index: 999;
}

.enroll-dropdown a {
    display: block;
    padding: 12px 15px;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #eee;
}

.enroll-dropdown a:last-child {
    border-bottom: none;
}

.enroll-dropdown a:hover {
    background: #f5f5f5;
    color: #ff6a00;
}

/* Hover trigger */
.banner-one__btn-box:hover .enroll-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* E-Store Products Section Styles */
.estore-product-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
}

.estore-product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.estore-product-img {
    position: relative;
    overflow: hidden;
    padding-top: 100%;
}

.estore-product-img img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.estore-product-card:hover .estore-product-img img {
    transform: scale(1.05);
}

.free-badge,
.discount-badge,
.new-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    z-index: 2;
}

.free-badge {
    background: #28a745;
    color: #fff;
}

.discount-badge {
    background: #ff6b6b;
    color: #fff;
}

.new-badge {
    background: #17a2b8;
    color: #fff;
}

.popular-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: #ff6b6b;
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    z-index: 2;
}

.estore-product-content {
    padding: 20px;
}

.estore-product-meta {
    display: flex;
    gap: 10px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.class-tag,
.subject-tag {
    font-size: 11px;
    padding: 3px 10px;
    background: #f0f0f0;
    border-radius: 15px;
    color: #666;
}

.estore-product-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.4;
}

.estore-product-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.estore-product-title a:hover {
    color: #ff6b6b;
}

.estore-product-rating {
    margin-bottom: 15px;
    font-size: 12px;
}

.estore-product-rating .fa-star {
    margin-right: 2px;
}

.rating-count {
    margin-left: 5px;
    color: #999;
}

.estore-product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}

.estore-product-price .original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 12px;
    margin-right: 8px;
}

.estore-product-price .discount-price,
.estore-product-price .price,
.estore-product-price .free-price {
    font-size: 18px;
    font-weight: bold;
    color: #ff6b6b;
}

.view-detail-btn {
    padding: 6px 15px;
    background: #ff6b6b;
    color: #fff;
    border-radius: 20px;
    font-size: 12px;
    text-decoration: none;
    transition: all 0.3s;
}

.view-detail-btn:hover {
    background: #ff5252;
    color: #fff;
}

.estore-product-stats {
    display: flex;
    gap: 15px;
    font-size: 12px;
    color: #666;
    margin-bottom: 10px;
}

.estore-product-stats i {
    margin-right: 5px;
}

.estore-categories {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.category-box h5 {
    margin-bottom: 15px;
    font-weight: 600;
}

.category-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.category-tag {
    padding: 5px 15px;
    background: #f0f0f0;
    color: #666;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s;
}

.category-tag:hover {
    background: #ff6b6b;
    color: #fff;
}

/* Nav Tabs Styling */
.estore-tabs .nav-tabs .nav-link {
    border: none;
    padding: 10px 25px;
    margin: 0 5px;
    border-radius: 30px;
    color: #666;
    font-weight: 500;
    transition: all 0.3s;
}

.estore-tabs .nav-tabs .nav-link.active {
    background: #ff6b6b;
    color: #fff;
}

.estore-tabs .nav-tabs .nav-link:hover:not(.active) {
    background: #f0f0f0;
    color: #ff6b6b;
}

/* Responsive */
@media (max-width: 768px) {
    .estore-product-title {
        font-size: 14px;
    }
    
    .estore-product-footer {
        flex-direction: column;
        gap: 10px;
    }
    
    .category-box {
        margin-bottom: 20px;
    }
}
</style>
<!-- Banner One Start -->
<section class="banner-one">
    <div class="banner-one__bg-shape-1"
        style="background-image: url({{ asset('assets/frontend/images/shapes/banner-one-bg-shape-1.png') }});"></div>
    <div class="banner-one__icon-1 img-bounce">
        <img src="{{ asset('assets/frontend/images/icon/idea-bulb.png') }}" alt="">
    </div>
    <div class="banner-one__icon-2 float-bob-x">
        <img src="{{ asset('assets/frontend/images/icon/3d-alarm.png') }}" alt="">
    </div>
    <div class="banner-one__icon-3 float-bob-y">
        <img src="{{ asset('assets/frontend/images/icon/linke-icon.png') }}" alt="">
    </div>
    <div class="banner-one__shape-4 float-bob-x">
        <img src="{{ asset('assets/frontend/images/shapes/banner-one-shape-4.png') }}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="banner-one__left">
                    <div class="banner-one__title-box">
                        <div class="banner-one__title-box-shape">
                            <img src="{{ asset('assets/frontend/images/shapes/banner-one-title-box-shape-1.png') }}" alt="">
                        </div>
                        <h2 class="banner-one__title">
                            <span class="banner-one__title-clr-1">Will grow</span>
                            <span class="banner-one__title-clr-2">Your <br> Creativity</span>
                        </h2>
                    </div>
                    <p class="banner-one__text">
                        Practice with our expert-designed test series to improve accuracy, boost confidence,<br>
                        and crack your exams from anywhere at your own pace.
                    </p>
                    <div class="banner-one__thm-and-other-btn-box">
                        <div class="banner-one__btn-box" style="position: relative; display: inline-block;">

                            <a href="#" class="thm-btn enroll-btn">
                                <span class="icon-angles-right"></span> Enroll Now
                            </a>
                        
                            <!-- Dropdown -->
                            <div class="enroll-dropdown">
                                <a href="{{ url('test-series') }}">Test Series</a>
                                <a href="{{ url('courses') }}">Course</a>
                            </div>
                        
                        </div>
                        <div class="banner-one__other-btn-box">
                            <a href="{{ url('contact') }}"
                                class="banner-one__other-btn-1 video-popup">Free Trial</a>
                            <a href="{{ url('register') }}" class="banner-one__other-btn-1 banner-one__other-btn-2">Free Register</a>
                            <a href="javascript:void(0);" class="banner-one__other-btn-1 banner-one__other-btn-2" id="callbackBtn"></span>Callback</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="banner-one__right">
                    <div class="banner-one__img-box">
                        <div class="banner-one__img">
                            <img src="{{ asset('assets/frontend/images/resources/banner-two-img-1.png') }}" alt="">
                            <div class="banner-one__img-shape-box rotate-me">
                                <div class="banner-one__img-shape-1">
                                    <div class="banner-one__img-shape-2"></div>
                                </div>
                                <div class="banner-one__shape-1">
                                    <img src="{{ asset('assets/frontend/images/shapes/banner-one-shape-1.png') }}" alt="">
                                </div>
                                <div class="banner-one__shape-2 rotate-me">
                                    <img src="{{ asset('assets/frontend/images/shapes/banner-one-shape-2.png') }}" alt="">
                                </div>
                                <div class="banner-one__shape-3">
                                    <img src="{{ asset('assets/frontend/images/shapes/banner-one-shape-3.png') }}" alt="">
                                </div>
                            </div>
                            <div class="banner-one__udemy-review">
                                <div class="banner-one__udemy-review-img">
                                    <img src="{{ asset('assets/frontend/images/resources/banner-one-udemy-review-img.jpg') }}" alt="">
                                </div>
                                <div class="banner-one__udemy-review-logo">
                                    <p>TutorWale</p>
                                </div>
                                <div class="banner-one__udemy-review-client-info">
                                    <p class="banner-one__udemy-review-client-name">Sandhya/</p>
                                    <div class="banner-one__udemy-review-star">
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="banner-one__student-trained">
                                <div class="banner-one__student-trained-shape-1 rotate-me">
                                    <img src="{{ asset('assets/frontend/images/shapes/banner-one-student-trained-shape-1.png') }}"
                                        alt="">
                                </div>
                                <ul class="list-unstyled banner-one__student-trained-list">
                                    <li>
                                        <div class="banner-one__student-trained-img">
                                            <img src="{{ asset('assets/frontend/images/resources/banner-one-student-trained-img-1-1.jpg') }}"
                                                alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="banner-one__student-trained-img">
                                            <img src="{{ asset('assets/frontend/images/resources/banner-one-student-trained-img-1-2.jpg') }}"
                                                alt="">
                                        </div>
                                    </li>
                                </ul>
                                <div class="banner-one__student-trained-count-box">
                                    <div class="banner-one__student-trained-count-box-inner count-box">
                                        <p class="count-text" data-stop="2000" data-speed="3000">00</p>
                                        <span>+</span>
                                    </div>
                                    <p class="banner-one__student-trained-text">Success Student</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
    <div class="col-xl-12">
        <div class="banner-one__category-search-box">
            <div class="banner-one__category-search-inner">
                <div class="banner-one__category-select-box">
                    <div class="select-box">
                        <select class="wide" id="searchTypeSelect">
                            <option value="test_series">📚 Test Series</option>
                            <option value="courses">🎓 Courses</option>
                        </select>
                    </div>
                </div>
                <div class="banner-one__category-select-box">
                    <div class="select-box">
                        <select class="wide" id="categorySelect">
                            <option value="">All Categories</option>
                            @php
                                use App\Models\Admin\Test_Series\TestCategory;
                                $categories = TestCategory::where('status', true)
                                    ->orderBy('name')
                                    ->get();
                            @endphp
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <form class="banner-one__category-form" id="searchForm" onsubmit="handleSearch(event)">
                    <div class="banner-one__category-input">
                        <input type="search" 
                               name="search" 
                               id="searchInput"
                               placeholder="Search test series..." 
                               value="">
                        <input type="hidden" name="category" id="categoryInput">
                    </div>
                    <button type="submit" class="banner-one__category-btn">Search</button>
                </form>
            </div>
            <div class="banner-one__tags">
                @php
                    $popularCategories = TestCategory::where('status', true)
                        ->withCount('testSeries')
                        ->orderBy('test_series_count', 'desc')
                        ->limit(6)
                        ->get();
                @endphp
                @foreach($popularCategories as $cat)
                    <a href="#" onclick="searchByCategory('{{ $cat->id }}')">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
<script>
function handleSearch(event) {
    event.preventDefault();
    
    // Get values
    const searchType = document.getElementById('searchTypeSelect').value;
    const searchInput = document.getElementById('searchInput').value;
    const categorySelect = document.getElementById('categorySelect').value;
    
    // Build URL
    let url = '';
    let params = [];
    
    // Determine which page to go to
    if (searchType === 'test_series') {
        url = '{{ route("test-series.index") }}';
    } else {
        url = '{{ route("courses.index") }}';
    }
    
    // Add search parameter if not empty
    if (searchInput.trim() !== '') {
        params.push('search=' + encodeURIComponent(searchInput.trim()));
    }
    
    // Add category parameter if selected
    if (categorySelect !== '') {
        params.push('category=' + encodeURIComponent(categorySelect));
    }
    
    // Add parameters to URL
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    // Debug - check what's happening
    console.log('Search Type:', searchType);
    console.log('Search Input:', searchInput);
    console.log('Category:', categorySelect);
    console.log('Redirect URL:', url);
    
    // Redirect
    window.location.href = url;
}

function searchByCategory(categoryId) {
    // Get current search type
    const searchType = document.getElementById('searchTypeSelect').value;
    
    // Build URL
    let url = '';
    if (searchType === 'test_series') {
        url = '{{ route("test-series.index") }}?category=' + categoryId;
    } else {
        url = '{{ route("courses.index") }}?category=' + categoryId;
    }
    
    // Redirect
    window.location.href = url;
}

// Update placeholder when search type changes
document.getElementById('searchTypeSelect').addEventListener('change', function() {
    const searchInput = document.getElementById('searchInput');
    if (this.value === 'test_series') {
        searchInput.placeholder = 'Search test series by name, category...';
    } else {
        searchInput.placeholder = 'Search courses by name, category...';
    }
});
</script>
    </div>
</section>
<!--Banner One End -->

<!-- Sliding Text One Start-->
<section class="sliding-text-one">
    <div class="sliding-text-one__wrap">
        <ul class="sliding-text__list list-unstyled marquee_mode">
            <li>
                <h2 data-hover="20+ Instructor" class="sliding-text__title">
                    <span class="odometer" data-count="20">00</span>+ Instructor
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-shape-1.png') }}" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="500+ Online Courses" class="sliding-text__title">
                    <span class="odometer" data-count="500">00</span>+ Online Courses
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-shape-1.png') }}" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="24 Hors Support" class="sliding-text__title">24 Hors Support
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-shape-1.png') }}" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="Courses Certificate" class="sliding-text__title">Courses Certificate
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-shape-1.png') }}" alt="">
                </h2>
            </li>
        </ul>
    </div>
</section>
<!-- Sliding Text One End -->

@if($aboutUs)
<!-- About One Start -->
<section class="about-one">
    <div class="about-one__shape-1">
        <img src="{{ $aboutUs->shape1_url }}" alt="">
    </div>
    <div class="about-one__shape-2">
        <img src="{{ $aboutUs->shape2_url }}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                <div class="about-one__left">
                    <div class="about-one__left-shape-1 rotate-me">
                        <img src="{{ $aboutUs->left_shape1_url }}" alt="">
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="about-one__img-box">
                                <div class="about-one__img">
                                    <img src="{{ $aboutUs->left_image1_url }}" alt="">
                                </div>
                            </div>
                            <div class="about-one__awards-box">
                                <div class="about-one__awards-count-box">
                                    <h3 class="odometer" data-count="{{ $aboutUs->awards_count }}">00</h3>
                                    <span>+</span>
                                </div>
                                <p>{{ $aboutUs->awards_text }}</p>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="about-one__experience-box">
                                <div class="about-one__experience-box-inner">
                                    <div class="about-one__experience-icon">
                                        <img src="{{ $aboutUs->experience_icon_url }}" alt="">
                                    </div>
                                    <div class="about-one__experience-count-box">
                                        <div class="about-one__experience-count">
                                            <h3 class="odometer" data-count="{{ $aboutUs->experience_years }}">00</h3>
                                            <span>+</span>
                                            <p>{{ $aboutUs->experience_years_text }}</p>
                                        </div>
                                        <p>{{ $aboutUs->experience_text }}</p>
                                    </div>
                                </div>
                                <div class="about-one__experience-box-shape">
                                    <img src="{{ $aboutUs->experience_box_shape_url }}" alt="">
                                </div>
                            </div>
                            <div class="about-one__img-box-2">
                                <div class="about-one__img-2">
                                    <img src="{{ $aboutUs->left_image2_url }}" alt="">
                                </div>
                                <div class="about-one__img-shape-1 float-bob-y">
                                    <img src="{{ $aboutUs->img_shape1_url }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="about-one__right">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <div class="section-title__tagline-shape"></div>
                            <span class="section-title__tagline">{{ $aboutUs->tagline }}</span>
                        </div>
                        <h2 class="section-title__title title-animation">
                            {!! $aboutUs->title !!}
                            <span>
                                TutorWale
                                <img src="{{ $aboutUs->title_shape_image_url }}" alt="">
                            </span>
                        </h2>
                    </div>
                    
                    <p class="about-one__text">{{ $aboutUs->description }}</p>
                    
                    <ul class="about-one__mission-and-vision list-unstyled">
                        <li>
                            <div class="about-one__icon-and-title">
                                <div class="about-one__icon">
                                    <img src="{{ $aboutUs->mission_icon_url }}" alt="Mission Icon">
                                </div>
                                <h3>{{ $aboutUs->mission_title }}</h3>
                            </div>
                            <p class="about-one__mission-and-vision-text">{{ $aboutUs->mission_text }}</p>
                        </li>
                        <li>
                            <div class="about-one__icon-and-title">
                                <div class="about-one__icon">
                                    <img src="{{ $aboutUs->vision_icon_url }}" alt="Vision Icon">
                                </div>
                                <h3>{{ $aboutUs->vision_title }}</h3>
                            </div>
                            <p class="about-one__mission-and-vision-text">{{ $aboutUs->vision_text }}</p>
                        </li>
                    </ul>
                    
                    <div class="about-one__btn-and-live-class">
                        <div class="about-one__btn-box">
                            <a href="{{ $aboutUs->button_link }}" class="about-one__btn thm-btn">
                                <span class="icon-angles-right"></span>{{ $aboutUs->button_text }}
                            </a>
                        </div>
                        <h3 class="about-one__live-class">
                            {{ $aboutUs->live_class_text }}
                            <img src="{{ $aboutUs->live_class_shape_url }}" alt="">
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About One End -->
@endif

@include('frontend.partials.home-lead-section')

<style>
/* Home — test series cards: avoid overlapping FREE vs category; tighten CTA row */
.home-test-series .home-test-card .courses-one__img-box {
    margin: -19px -19px 0;
    overflow: visible;
}

@media (max-width: 767px) {
    .home-test-series .home-test-card .courses-one__img-box {
        margin-left: -12px;
        margin-right: -12px;
        margin-top: -12px;
    }
}

.home-test-series .home-test-card__gradient {
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 14px 16px 18px;
    color: #fff;
    border-radius: 14px 14px 0 0;
}

.home-test-series .home-test-card__head-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.home-test-series .home-test-chip {
    font-size: 12px;
    background: rgba(255, 255, 255, 0.22);
    padding: 5px 12px;
    border-radius: 20px;
    line-height: 1.35;
    max-width: 100%;
    word-break: break-word;
}

.home-test-series .home-test-pay-badge {
    flex-shrink: 0;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    padding: 5px 12px;
    border-radius: 8px;
    text-transform: uppercase;
}

.home-test-series .home-test-pay-badge.is-free {
    background: #28a745;
    color: #fff;
}

.home-test-series .home-test-pay-badge.is-paid {
    background: rgba(255, 255, 255, 0.92);
    color: #764ba2;
}

.home-test-series .home-test-card__gradient h4 {
    margin: 12px 0 0;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.35;
    word-break: break-word;
}

.home-test-series .home-test-meta-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px 16px;
}

.home-test-series .home-test-meta-row .courses-one__tag {
    margin: 0;
}

.home-test-series .home-test-meta-row .courses-one__tag span {
    font-style: normal;
    line-height: 1.35;
}

.home-test-series .home-test-card .courses-one__btn-and-doller-box {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 12px;
}

.home-test-series .home-test-card .courses-one__btn-and-doller-box > span:last-child {
    font-weight: 700;
    font-size: 17px;
    color: var(--fistudy-primary);
    font-family: var(--fistudy-font-two);
}

.home-test-series .home-test-card .courses-one__btn-box {
    flex: 1 1 auto;
    min-width: 0;
}

.home-test-series .home-test-card .courses-one__btn {
    white-space: normal;
    text-align: center;
}

@media (max-width: 400px) {
    .home-test-series .home-test-card .courses-one__btn-box {
        flex: 1 1 100%;
    }

    .home-test-series .home-test-card .courses-one__btn-and-doller-box > span:last-child {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 991px) {
    .courses-one.home-test-series {
        padding-bottom: 100px;
    }
}
</style>

<!-- Test Series Section Start -->
<section class="courses-one home-test-series">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">Test Series</span>
            </div>
            <h2 class="section-title__title title-animation">
                Practice With Our <br>
                <span>Expert Test Series 
                    <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}" alt="">
                </span>
            </h2>
        </div>

        <div class="courses-one__carousel owl-theme owl-carousel">
            @forelse($testSeries as $test)
            <div class="item">
                <div class="courses-one__single home-test-card">
                    
                    <!-- Header -->
                    <div class="courses-one__img-box">
                        <div class="home-test-card__gradient">
                            <div class="home-test-card__head-row">
                                <span class="home-test-chip">{{ $test->category->name ?? 'General' }}</span>
                                @if(!$test->is_paid)
                                    <span class="home-test-pay-badge is-free">Free</span>
                                @else
                                    <span class="home-test-pay-badge is-paid">Paid</span>
                                @endif
                            </div>
                            <h4>{{ $test->title }}</h4>
                            <p style="font-size:12px; opacity:.9; margin:.5rem 0 0;">
                                <i class="fas fa-clock"></i> {{ $test->duration ?? 0 }} mins
                            </p>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="courses-one__content">
                        
                        <!-- Category + meta -->
                        <div class="courses-one__tag-and-meta home-test-meta-row">
                            <div class="courses-one__tag">
                                <span>{{ $test->category->name ?? 'General' }}</span>
                            </div>
                            <ul class="courses-one__meta list-unstyled mb-0">
                                <li>
                                    <div class="icon">
                                        <span class="icon-book"></span>
                                    </div>
                                    <p>{{ $test->total_questions ?? 0 }} Questions</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-clock"></span>
                                    </div>
                                    <p>{{ $test->duration ?? 0 }} min</p>
                                </li>
                            </ul>
                        </div>

                        <!-- Title -->
                        <h3 class="courses-one__title">
                            <a href="{{ route('test-series.show', $test->slug) }}">
                                {{ Str::limit($test->title, 50) }}
                            </a>
                        </h3>

                        <!-- Teacher -->
                        <p style="font-size: 13px; color:#777;">
                            <i class="fas fa-user"></i>
                            {{ $test->teacher->name ?? 'Admin' }}
                        </p>

                        <!-- Bottom -->
                        <div class="courses-one__btn-and-doller-box">
                            <div class="courses-one__btn-box">
                                <a href="{{ route('test-series.show', $test->slug) }}" class="courses-one__btn thm-btn">
                                    <span class="icon-angles-right"></span>Start Test
                                </a>
                            </div>

                            <span>
                                @if($test->is_paid)
                                    ₹{{ number_format($test->price, 2) }}
                                @else
                                    FREE
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="item">
                <div class="courses-one__single text-center p-5">
                    <h4>No Test Series Available</h4>
                </div>
            </div>
            @endforelse
        </div>

        <!-- View All Button -->
        <div class="text-center mt-4">
            <a href="{{ route('test-series.index') }}" class="thm-btn">
                View All Test Series
            </a>
        </div>
    </div>
</section>
<!-- Test Series Section End -->

<!-- E-Store Products Section Start -->
<section class="estore-products-section" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">E-Store</span>
            </div>
            <h2 class="section-title__title title-animation">
                Digital Learning <br>
                <span>Products & Resources 
                    <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}" alt="">
                </span>
            </h2>
            <p class="section-title__text">Discover our collection of digital products, e-books, and learning resources</p>
        </div>

        <!-- Tab Navigation for Product Categories -->
        <div class="estore-tabs mb-5">
            <ul class="nav nav-tabs justify-content-center border-0" id="estoreTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#featured" type="button" role="tab">
                        <i class="fa fa-star"></i> Featured Products
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#latest" type="button" role="tab">
                        <i class="fa fa-clock-o"></i> Latest Arrivals
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#popular" type="button" role="tab">
                        <i class="fa fa-fire"></i> Most Popular
                    </button>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="estoreTabContent">
            <!-- Featured Products Tab -->
            <div class="tab-pane fade" id="featured" role="tabpanel">
                <div class="row">
                    @forelse($featuredProducts as $product)
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                        <div class="estore-product-card">
                            <div class="estore-product-img">
                                <img src="{{ $product->first_image_url }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';"
                                     alt="{{ $product->title }}">
                                @if($product->pricing_type == 'free')
                                    <span class="free-badge">FREE</span>
                                @endif
                                @if($product->discount_price)
                                    <span class="discount-badge">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
                                @endif
                            </div>
                            <div class="estore-product-content">
                                <div class="estore-product-meta">
                                    <span class="class-tag"><i class="fa fa-graduation-cap"></i> {{ $product->class }}</span>
                                    <span class="subject-tag"><i class="fa fa-book"></i> {{ $product->subject }}</span>
                                </div>
                                <h4 class="estore-product-title">
                                    <a href="{{ estore_show_url($product) }}">{{ Str::limit($product->title, 50) }}</a>
                                </h4>
                                <div class="estore-product-rating">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fa fa-star {{ $i <= ($product->avg_rating ?? 0) ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    <span class="rating-count">({{ $product->reviews_count ?? 0 }} reviews)</span>
                                </div>
                                <div class="estore-product-footer">
                                    <div class="estore-product-price">
                                        @if($product->pricing_type == 'free')
                                            <span class="free-price">FREE</span>
                                        @else
                                            @if($product->discount_price)
                                                <span class="original-price">₹{{ number_format($product->price, 2) }}</span>
                                                <span class="discount-price">₹{{ number_format($product->discount_price, 2) }}</span>
                                            @else
                                                <span class="price">₹{{ number_format($product->price, 2) }}</span>
                                            @endif
                                        @endif
                                    </div>
                                    <a href="{{ estore_show_url($product) }}" class="view-detail-btn">
                                        View Details <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fa fa-box-open fa-3x text-muted mb-3"></i>
                            <h4>No Featured Products Available</h4>
                            <p class="text-muted">Check back soon for new products!</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Latest Products Tab -->
            <div class="tab-pane fade show active" id="latest" role="tabpanel">
                <div class="row">
                    @forelse($latestProducts as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div class="estore-product-card">
                            <div class="estore-product-img">
                                <img src="{{ $product->first_image_url }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';"
                                     alt="{{ $product->title }}">
                                <span class="new-badge">NEW</span>
                            </div>
                            <div class="estore-product-content">
                                <div class="estore-product-meta">
                                    <span class="class-tag">{{ $product->class }}</span>
                                </div>
                                <h4 class="estore-product-title">
                                    <a href="{{ estore_show_url($product) }}">{{ Str::limit($product->title, 40) }}</a>
                                </h4>
                                <div class="estore-product-footer">
                                    <div class="estore-product-price">
                                        @if($product->pricing_type == 'free')
                                            FREE
                                        @else
                                            ₹{{ number_format($product->price, 2) }}
                                        @endif
                                    </div>
                                    <a href="{{ estore_show_url($product) }}" class="btn-sm btn-primary">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <h4>No Products Available</h4>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Popular Products Tab -->
            <div class="tab-pane fade" id="popular" role="tabpanel">
                <div class="row">
                    @forelse($popularProducts as $product)
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                        <div class="estore-product-card popular">
                            <div class="estore-product-img">
                                <img src="{{ $product->first_image_url }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';"
                                     alt="{{ $product->title }}">
                                <div class="popular-badge">
                                    <i class="fa fa-fire"></i> Popular
                                </div>
                            </div>
                            <div class="estore-product-content">
                                <h4 class="estore-product-title">
                                    <a href="{{ estore_show_url($product) }}">{{ Str::limit($product->title, 50) }}</a>
                                </h4>
                                <div class="estore-product-stats">
                                    <span><i class="fa fa-eye"></i> {{ $product->views_count ?? 0 }} views</span>
                                    <span><i class="fa fa-shopping-cart"></i> {{ $product->purchases_count ?? 0 }} sold</span>
                                </div>
                                <div class="estore-product-footer">
                                    <div class="estore-product-price">
                                        @if($product->pricing_type == 'free')
                                            FREE
                                        @else
                                            ₹{{ number_format($product->price, 2) }}
                                        @endif
                                    </div>
                                    <a href="{{ estore_show_url($product) }}" class="view-detail-btn">
                                        Buy Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <h4>No Popular Products Yet</h4>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Category Filters (Optional) -->
        <div class="estore-categories mt-5">
            <div class="row">
                <div class="col-md-6">
                    <div class="category-box">
                        <h5>Popular Classes</h5>
                        <div class="category-tags">
                            @foreach($homepageClasses as $class)
                                <a href="{{ route('estore.index', ['class' => $class]) }}" class="category-tag">
                                    Class {{ $class }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="category-box">
                        <h5>Popular Subjects</h5>
                        <div class="category-tags">
                            @foreach($homepageSubjects as $subject)
                                <a href="{{ route('estore.index', ['subject' => $subject]) }}" class="category-tag">
                                    {{ $subject }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- View All Button -->
        <div class="text-center mt-5">
            <a href="{{ route('estore.index') }}" class="thm-btn">
                Explore All Products <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<!-- E-Store Products Section End -->

<style>
    /* Equal-height course cards on Home -> "More Than Just A Brand" carousel */
    .courses-one__carousel.owl-carousel .owl-stage {
        display: flex;
    }
    .courses-one__carousel.owl-carousel .owl-item {
        display: flex;
        height: auto;
    }
    .courses-one__carousel.owl-carousel .owl-item > .item {
        width: 100%;
        display: flex;
    }
    .courses-one__carousel.owl-carousel .owl-item .courses-one__single {
        width: 100%;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .courses-one__carousel.owl-carousel .courses-one__single .courses-one__img-box {
        position: relative;
        overflow: hidden;
    }
    .courses-one__carousel.owl-carousel .courses-one__single .courses-one__img {
        width: 100%;
        height: 230px;
        overflow: hidden;
    }
    .courses-one__carousel.owl-carousel .courses-one__single .courses-one__img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .courses-one__carousel.owl-carousel .courses-one__single .courses-one__content {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }
    .courses-one__carousel.owl-carousel .courses-one__single .courses-one__title {
        min-height: 52px;
    }
    .courses-one__carousel.owl-carousel .courses-one__single .courses-one__btn-and-doller-box {
        margin-top: auto;
    }
    @media (max-width: 575px) {
        .courses-one__carousel.owl-carousel .courses-one__single .courses-one__img {
            height: 200px;
        }
    }
</style>

<!-- Courses One Start -->
<section class="courses-one">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">Our Courses</span>
            </div>
            <h2 class="section-title__title title-animation">More Than Just A Brand: A <br>Journey Of
                <span>Excellence <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}" alt=""></span></h2>
        </div>
        <div class="courses-one__carousel owl-theme owl-carousel">
            @forelse($latestCourses as $course)
            <!--Courses One Single Start-->
            <div class="item">
                <div class="courses-one__single">
                    <div class="courses-one__img-box">
                        <div class="courses-one__img">
                            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}">
                        </div>
                        @if($course->is_free)
                        <div class="courses-one__tag" style="position: absolute; top: 15px; left: 15px; background: #28a745; padding: 5px 12px; border-radius: 4px; z-index: 1;">
                            <span style="color: white; font-size: 12px; font-weight: 600;">FREE</span>
                        </div>
                        @elseif($course->discount_price)
                        <div class="courses-one__tag" style="position: absolute; top: 15px; left: 15px; background: #dc3545; padding: 5px 12px; border-radius: 4px; z-index: 1;">
                            <span style="color: white; font-size: 12px; font-weight: 600;">{{ $course->discount_percentage }}% OFF</span>
                        </div>
                        @endif
                    </div>
                    <div class="courses-one__content">
                        <div class="courses-one__tag-and-meta">
                            <div class="courses-one__tag">
                                <span>{{ $course->category->name ?? 'General' }}</span>
                            </div>
                            <ul class="courses-one__meta list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="icon-book"></span>
                                    </div>
                                    <p>{{ $course->total_lessons ?? 0 }} Lesson{{ ($course->total_lessons ?? 0) != 1 ? 's' : '' }}</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-clock"></span>
                                    </div>
                                    <p>{{ $course->duration ?? 'N/A' }}</p>
                                </li>
                            </ul>
                        </div>
                        <h3 class="courses-one__title">
                            <a href="{{ route('courses.show', $course->slug) }}">{{ Str::limit($course->title, 50) }}</a>
                        </h3>
                        <div class="courses-one__ratting-and-heart-box">
                            <div class="courses-one__ratting-box">
                                <ul class="courses-one__ratting list-unstyled">
                                    @php
                                        $rating = $course->average_rating ?? 0;
                                        $fullStars = floor($rating);
                                        $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <li><span class="icon-star"></span></li>
                                        @elseif($hasHalfStar && $i == $fullStars + 1)
                                            <li><span class="icon-star-half-alt"></span></li>
                                        @else
                                            <li><span class="icon-star" style="opacity: 0.3;"></span></li>
                                        @endif
                                    @endfor
                                </ul>
                                <p class="courses-one__ratting-text">{{ $course->reviews_count ?? 0 }} Reviews</p>
                            </div>
                            <div class="courses-one__heart">
                                <a href="{{ route('courses.show', $course->slug) }}"><span class="icon-heart"></span></a>
                            </div>
                        </div>
                        <div class="courses-one__btn-and-doller-box">
                            <div class="courses-one__btn-box">
                                <a href="{{ route('courses.show', $course->slug) }}" class="courses-one__btn thm-btn">
                                    <span class="icon-angles-right"></span>Enroll Now
                                </a>
                            </div>
                            <span>
                                @if($course->is_free)
                                    FREE
                                @elseif($course->discount_price)
                                    <del style="font-size: 14px; color: #999; margin-right: 5px;">${{ number_format($course->price, 2) }}</del>
                                    ${{ number_format($course->discount_price, 2) }}
                                @else
                                    ${{ number_format($course->price, 2) }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <!--Courses One Single End-->
            @empty
            <div class="item">
                <div class="courses-one__single text-center p-5">
                    <h4>No Course Available</h4>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
<!-- Courses One End -->

@if($whyChooseUs)
<!-- Why Choose One Start -->
<section class="why-choose-one">
    @if($whyChooseUs->shape_6)
    <div class="why-choose-one__shape-6 float-bob-x">
        <img src="{{ $whyChooseUs->shape6_url }}" alt="">
    </div>
    @endif
    
    @if($whyChooseUs->shape_7)
    <div class="why-choose-one__shape-7 float-bob-y">
        <img src="{{ $whyChooseUs->shape7_url }}" alt="">
    </div>
    @endif
    
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="why-choose-one__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="why-choose-one__img-box">
                        @if($whyChooseUs->main_image)
                        <div class="why-choose-one__img">
                            <img src="{{ $whyChooseUs->main_image_url }}" alt="">
                        </div>
                        @endif
                        
                        @if($whyChooseUs->second_image)
                        <div class="why-choose-one__img-2">
                            <img src="{{ $whyChooseUs->second_image_url }}" alt="">
                        </div>
                        @endif
                        
                        @if($whyChooseUs->shape_1)
                        <div class="why-choose-one__shape-1 float-bob-y">
                            <img src="{{ $whyChooseUs->shape1_url }}" alt="">
                        </div>
                        @endif
                        
                        @if($whyChooseUs->shape_2)
                        <div class="why-choose-one__shape-2 float-bob-x">
                            <img src="{{ $whyChooseUs->shape2_url }}" alt="">
                        </div>
                        @endif
                        
                        @if($whyChooseUs->shape_3)
                        <div class="why-choose-one__shape-3 float-bob-y">
                            <img src="{{ $whyChooseUs->shape3_url }}" alt="">
                        </div>
                        @endif
                        
                        @if($whyChooseUs->shape_4)
                        <div class="why-choose-one__shape-4">
                            <img src="{{ $whyChooseUs->shape4_url }}" alt="">
                        </div>
                        @endif
                        
                        @if($whyChooseUs->shape_5)
                        <div class="why-choose-one__shape-5 img-bounce">
                            <img src="{{ $whyChooseUs->shape5_url }}" alt="">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="why-choose-one__right">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <div class="section-title__tagline-shape"></div>
                            <span class="section-title__tagline">{{ $whyChooseUs->tagline }}</span>
                        </div>
                        <h2 class="section-title__title title-animation">
                            {!! $whyChooseUs->title !!}
                            @if($whyChooseUs->title_shape_image)
                            <span>
                                Choose us 
                                <img src="{{ $whyChooseUs->title_shape_image_url }}" alt="">
                            </span>
                            @endif
                        </h2>
                    </div>
                    
                    <p class="why-choose-one__text">{{ $whyChooseUs->description }}</p>
                    
                    <div class="why-choose-one__points-box">
                        <div class="row">
                            @php
                                $features = $whyChooseUs->features ?? [];
                                $half = ceil(count($features) / 2);
                                $leftFeatures = array_slice($features->toArray(), 0, $half);
                                $rightFeatures = array_slice($features->toArray(), $half);
                            @endphp
                            
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <ul class="why-choose-one__points-list list-unstyled">
                                    @foreach($leftFeatures as $feature)
                                    <li>
                                        <div class="why-choose-one__points-icon-inner">
                                            <div class="why-choose-one__points-icon">
                                                @if($feature['icon'])
                                                    <img src="{{ asset('uploads/' . $feature['icon']) }}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="why-choose-one__points-content">
                                            <h3>{{ $feature['title'] }}</h3>
                                            <p>{{ $feature['description'] }}</p>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <ul class="why-choose-one__points-list list-unstyled">
                                    @foreach($rightFeatures as $feature)
                                    <li>
                                        <div class="why-choose-one__points-icon-inner">
                                            <div class="why-choose-one__points-icon">
                                                @if($feature['icon'])
                                                    <img src="{{ asset('uploads/' . $feature['icon']) }}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="why-choose-one__points-content">
                                            <h3>{{ $feature['title'] }}</h3>
                                            <p>{{ $feature['description'] }}</p>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="why-choose-one__btn-and-client-box">
                        <div class="why-choose-one__btn-box">
                            <a href="{{ $whyChooseUs->button_link }}" class="why-choose-one__btn thm-btn">
                                <span class="icon-angles-right"></span>{{ $whyChooseUs->button_text }}
                            </a>
                        </div>
                        <div class="why-choose-one__client-box">
                            <ul class="why-choose-one__client-img-list list-unstyled">
                                @if($whyChooseUs->client_image_1)
                                <li>
                                    <img src="{{ $whyChooseUs->client_image1_url }}" alt="">
                                </li>
                                @endif
                                @if($whyChooseUs->client_image_2)
                                <li>
                                    <img src="{{ $whyChooseUs->client_image2_url }}" alt="">
                                </li>
                                @endif
                                @if($whyChooseUs->client_image_3)
                                <li>
                                    <img src="{{ $whyChooseUs->client_image3_url }}" alt="">
                                </li>
                                @endif
                            </ul>
                            <div class="why-choose-one__client-content">
                                <div class="why-choose-one__count-box">
                                    <h3 class="odometer" data-count="{{ $whyChooseUs->instructor_count }}">00</h3>
                                    <span>+</span>
                                </div>
                                <p>{{ $whyChooseUs->instructor_text }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Why Choose One End -->
@endif

<!-- Team One Start -->
<section class="team-one">
    <div class="team-one__shape-1 shapemover">
        <img src="{{ asset('assets/frontend/images/shapes/team-one-shape-1.png') }}" alt="">
    </div>
    <div class="team-one__shape-2 float-bob-y">
        <img src="{{ asset('assets/frontend/images/shapes/team-one-shape-2.png') }}" alt="">
    </div>
    <div class="team-one__shape-3">
        <img src="{{ asset('assets/frontend/images/shapes/team-one-shape-3.png') }}" alt="">
    </div>
    <div class="team-one__shape-4 float-bob-x">
        <img src="{{ asset('assets/frontend/images/shapes/team-one-shape-4.png') }}" alt="">
    </div>
    <div class="container">
        <div class="section-title text-left sec-title-animation animation-style2">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">Our Instructore</span>
            </div>
            <h2 class="section-title__title title-animation">Meet the Team Passionate <br>People, Exceptional
                <span>Talents <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}" alt=""></span></h2>
        </div>
        <div class="team-one__carousel owl-theme owl-carousel">
            @forelse($teachers as $teacher)
            <!--Team One Single Start-->
            <div class="item">
                <div class="team-one__single">
                    <div class="team-one__img-box">
                        <div class="team-one__img">
                            <img src="{{ $teacher->profile_image_url }}" alt="{{ $teacher->first_name }}">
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
                                <div class="team-one__social">
                                    @if($teacher->linkedin)
                                    <a href="{{ $teacher->linkedin }}" target="_blank"><span class="fab fa-linkedin-in"></span></a>
                                    @endif
                                    @if($teacher->twitter)
                                    <a href="{{ $teacher->twitter }}" target="_blank"><span class="fab fa-twitter"></span></a>
                                    @endif
                                    @if($teacher->facebook)
                                    <a href="{{ $teacher->facebook }}" target="_blank"><span class="fab fa-facebook-f"></span></a>
                                    @endif
                                    @if($teacher->instagram)
                                    <a href="{{ $teacher->instagram }}" target="_blank"><span class="fab fa-instagram"></span></a>
                                    @endif
                                    @if(!$teacher->linkedin && !$teacher->twitter && !$teacher->facebook && !$teacher->instagram)
                                    <a href="javascript:void(0)"><span class="fab fa-linkedin-in"></span></a>
                                    <a href="javascript:void(0)"><span class="fab fa-facebook-f"></span></a>
                                    <a href="javascript:void(0)"><span class="fab fa-instagram"></span></a>
                                    @endif
                                </div>
                            </div>
                            <h3 class="team-one__title">
                                <a href="{{ instructor_show_url($teacher) }}">{{ $teacher->first_name }}</a>
                            </h3>
                            <p class="team-one__sub-title">
                                {{ $teacher->specialization ?? $teacher->teacherDetail->specialization ?? 'Expert Teacher' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!--Team One Single End-->
            @empty
            <!-- Default static items if no teachers found -->
            @for($i = 1; $i <= 4; $i++)
            <div class="item">
                <div class="team-one__single">
                    <div class="team-one__img-box">
                        <div class="team-one__img">
                            <img src="{{ asset('assets/frontend/images/team/team-1-'.$i.'.jpg') }}" alt="Teacher">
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
                                <div class="team-one__social">
                                    <a href="#"><span class="fab fa-linkedin-in"></span></a>
                                    <a href="#"><span class="fab fa-pinterest-p"></span></a>
                                    <a href="#"><span class="fab fa-facebook-f"></span></a>
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                            <h3 class="team-one__title"><a href="#">Teacher Name</a></h3>
                            <p class="team-one__sub-title">Coming Soon</p>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>
    </div>
</section>
<!-- Team One End -->

<!-- Newsletter One Start -->
<section class="newsletter-one">
    <div class="container">
        <div class="newsletter-one__inner">
            <div class="newsletter-one__bg-shape"
                style="background-image: url({{ asset('assets/frontend/images/shapes/newsletter-one-bg-shape.png') }});"></div>
            <div class="newsletter-one__shape-1 float-bob-y">
                <img src="{{ asset('assets/frontend/images/shapes/newsletter-one-shape-1.png') }}" alt="">
            </div>
            <div class="newsletter-one__shape-2 img-bounce">
                <img src="{{ asset('assets/frontend/images/shapes/newsletter-one-shape-2.png') }}" alt="">
            </div>
            <div class="newsletter-one__img">
                <img src="{{ asset('assets/frontend/images/resources/newsletter-one-img-1.png') }}" alt="">
            </div>
            <h2 class="newsletter-one__title">Subscribe Our Newsletter</h2>
            <p class="newsletter-one__text">Explore a diverse selection of courses all in one platform,<br>
                designed to cater to various learning</p>
            <form class="newsletter-one__contact-form">
                <div class="newsletter-one__contact-input-box">
                    <input type="email" placeholder="Enter email address" name="email">
                    <button type="submit" class="thm-btn"><span
                            class="icon-angles-right"></span>Subscribe</button>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Newsletter One End -->

<!-- Testimonial One Start-->
<section class="testimonial-one">
    <div class="testimonial-one__shape-1 float-bob-x">
        <img src="{{ asset('assets/frontend/images/shapes/testimonial-one-shape-1.png') }}" alt="">
    </div>
    <div class="testimonial-one__shape-2">
        <img src="{{ asset('assets/frontend/images/shapes/testimonial-one-shape-2.png') }}" alt="">
    </div>
    <div class="container">
        <div class="section-title text-left sec-title-animation animation-style2">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">Testimonial</span>
            </div>
            <h2 class="section-title__title title-animation">Explore Genuine Feedback <br>from
                <span>Happy Clients <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}" alt=""></span>
            </h2>
        </div>
        <div class="testimonial-one__inner">
            <div class="testimonial-one__carousel owl-theme owl-carousel">
                @forelse($testimonials as $testimonial)
                <!--Testimonial One Single Start-->
                <div class="item">
                    <div class="testimonial-one__single">
                        <div class="testimonial-one__img-inner">
                            <div class="testimonial-one__img">
                                <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}">
                                <div class="testimonial-one__icon">
                                    <span class="{{ $testimonial->icon_class }}"></span>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-one__content">
                            <div class="testimonial-one__client-info">
                                <h3 class="testimonial-one__client-name">
                                    <a href="javascript:void(0)">{{ $testimonial->name }}</a>
                                </h3>
                                <p class="testimonial-one__client-sub-title">{{ $testimonial->designation ?? 'Happy Client' }}</p>
                            </div>
                            <p class="testimonial-one__text">{{ $testimonial->feedback }}</p>
                            <div class="testimonial-one__ratting-and-social">
                                <ul class="testimonial-one__ratting list-unstyled">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <li><span class="icon-star"></span></li>
                                        @else
                                            <li><span class="icon-star" style="opacity: 0.3;"></span></li>
                                        @endif
                                    @endfor
                                </ul>
                                <div class="testimonial-one__social">
                                    @if($testimonial->linkedin)
                                        <a href="{{ $testimonial->linkedin }}" target="_blank"><span class="fab fa-linkedin-in"></span></a>
                                    @endif
                                    @if($testimonial->facebook)
                                        <a href="{{ $testimonial->facebook }}" target="_blank"><span class="fab fa-facebook-f"></span></a>
                                    @endif
                                    @if($testimonial->twitter)
                                        <a href="{{ $testimonial->twitter }}" target="_blank"><span class="fab fa-twitter"></span></a>
                                    @endif
                                    @if($testimonial->instagram)
                                        <a href="{{ $testimonial->instagram }}" target="_blank"><span class="fab fa-instagram"></span></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Testimonial One Single End-->
                @empty
                <!-- Default static testimonials if no data -->
                @for($i = 1; $i <= 3; $i++)
                <div class="item">
                    <div class="testimonial-one__single">
                        <div class="testimonial-one__img-inner">
                            <div class="testimonial-one__img">
                                <img src="{{ asset('assets/frontend/images/testimonial/testimonial-1-'.$i.'.jpg') }}" alt="Client">
                                <div class="testimonial-one__icon">
                                    <span class="icon-graduation-cap"></span>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-one__content">
                            <div class="testimonial-one__client-info">
                                <h3 class="testimonial-one__client-name">Client Name</h3>
                                <p class="testimonial-one__client-sub-title">Coming Soon</p>
                            </div>
                            <p class="testimonial-one__text">Testimonials will appear here. Add your first testimonial from admin panel.</p>
                            <div class="testimonial-one__ratting-and-social">
                                <ul class="testimonial-one__ratting list-unstyled">
                                    @for($j = 1; $j <= 5; $j++)
                                        <li><span class="icon-star"></span></li>
                                    @endfor
                                </ul>
                                <div class="testimonial-one__social">
                                    <a href="#"><span class="fab fa-linkedin-in"></span></a>
                                    <a href="#"><span class="fab fa-facebook-f"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endfor
                @endforelse
            </div>
        </div>
    </div>
</section>
<!-- Testimonial One End-->

<!-- Sliding Text Three Start-->
@if($slidingTexts && $slidingTexts->count() > 0)
<section class="sliding-text-three">
    <div class="sliding-text-three__wrap">
        <ul class="sliding-text-three__list list-unstyled marquee_mode">
            @foreach($slidingTexts as $slidingText)
            <li>
                @if($slidingText->link)
                    <a href="{{ $slidingText->link }}" style="text-decoration: none;">
                        <h2 data-hover="{{ $slidingText->hover_text ?? $slidingText->text }}" 
                            class="sliding-text-three__title count-box">
                            {{ $slidingText->text }}
                            @if($slidingText->image)
                                <img src="{{ $slidingText->image_url }}" alt="">
                            @else
                                <img src="{{ asset('assets/frontend/images/shapes/sliding-text-three-shape.png') }}" alt="">
                            @endif
                        </h2>
                    </a>
                @else
                    <h2 data-hover="{{ $slidingText->hover_text ?? $slidingText->text }}" 
                        class="sliding-text-three__title count-box">
                        {{ $slidingText->text }}
                        @if($slidingText->image)
                            <img src="{{ $slidingText->image_url }}" alt="">
                        @else
                            <img src="{{ asset('assets/frontend/images/shapes/sliding-text-three-shape.png') }}" alt="">
                        @endif
                    </h2>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
</section>
@else
<!-- Fallback default if no data -->
<section class="sliding-text-three">
    <div class="sliding-text-three__wrap">
        <ul class="sliding-text-three__list list-unstyled marquee_mode">
            <li>
                <h2 data-hover="TESTIMONIAL" class="sliding-text-three__title count-box">
                    TESTIMONIAL
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-three-shape.png') }}" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="20+ Expert" class="sliding-text-three__title count-box">
                    20+ Expert Instructors
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-three-shape.png') }}" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="5000+ Students" class="sliding-text-three__title count-box">
                    5000+ Happy Students
                    <img src="{{ asset('assets/frontend/images/shapes/sliding-text-three-shape.png') }}" alt="">
                </h2>
            </li>
        </ul>
    </div>
</section>
@endif
<!-- Sliding Text Three End-->

<!-- Live Class One Start -->
<section class="live-class-one">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="live-class-one__left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <h2 class="section-title__title title-animation">Join now Our Live classes Verify our
                            <span>creativity <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}"
                                    alt=""></span></h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="live-class-one__right">
                    <div class="live-class-one__carousel owl-theme owl-carousel">
                        <!-- Live Class One Single Start -->
                        <div class="item">
                            <div class="live-class-one__single">
                                <div class="live-class-one__img">
                                    <img src="{{ asset('assets/frontend/images/resources/live-class-1-1.jpg') }}" alt="">
                                    <div class="live-class-one__btn-box">
                                        <a href="course-details.html" class="thm-btn">Join Class</a>
                                    </div>
                                </div>
                                <div class="live-class-one__content">
                                    <h4 class="live-class-one__title"><a href="course-details.html">Master
                                            Python Programming for
                                            Beginners and Beyond</a></h4>
                                    <div class="live-class-one__class-time">
                                        <div class="live-class-one__circle"></div>
                                        <p class="live-class-one__class-time-text">Live - 01:30:56</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Live Class One Single End -->
                        <!-- Live Class One Single Start -->
                        <div class="item">
                            <div class="live-class-one__single">
                                <div class="live-class-one__img">
                                    <img src="{{ asset('assets/frontend/images/resources/live-class-1-2.jpg') }}" alt="">
                                    <div class="live-class-one__btn-box">
                                        <a href="course-details.html" class="thm-btn">Join Class</a>
                                    </div>
                                </div>
                                <div class="live-class-one__content">
                                    <h4 class="live-class-one__title"><a href="course-details.html">AI
                                            Foundations: Machine
                                            Learning Networks</a></h4>
                                    <div class="live-class-one__class-time">
                                        <div class="live-class-one__circle"></div>
                                        <p class="live-class-one__class-time-text">Live - 01:30:56</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Live Class One Single End -->
                        <!-- Live Class One Single Start -->
                        <div class="item">
                            <div class="live-class-one__single">
                                <div class="live-class-one__img">
                                    <img src="{{ asset('assets/frontend/images/resources/live-class-1-3.jpg') }}" alt="">
                                    <div class="live-class-one__btn-box">
                                        <a href="course-details.html" class="thm-btn">Join Class</a>
                                    </div>
                                </div>
                                <div class="live-class-one__content">
                                    <h4 class="live-class-one__title"><a href="course-details.html">Front end
                                            development with
                                            React js & Next js</a></h4>
                                    <div class="live-class-one__class-time">
                                        <div class="live-class-one__circle"></div>
                                        <p class="live-class-one__class-time-text">Live - 01:30:56</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Live Class One Single End -->
                        <!-- Live Class One Single Start -->
                        <div class="item">
                            <div class="live-class-one__single">
                                <div class="live-class-one__img">
                                    <img src="{{ asset('assets/frontend/images/resources/live-class-1-1.jpg') }}" alt="">
                                    <div class="live-class-one__btn-box">
                                        <a href="course-details.html" class="thm-btn">Join Class</a>
                                    </div>
                                </div>
                                <div class="live-class-one__content">
                                    <h4 class="live-class-one__title"><a href="course-details.html">Master
                                            Python Programming for
                                            Beginners and Beyond</a></h4>
                                    <div class="live-class-one__class-time">
                                        <div class="live-class-one__circle"></div>
                                        <p class="live-class-one__class-time-text">Live - 01:30:56</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Live Class One Single End -->
                        <!-- Live Class One Single Start -->
                        <div class="item">
                            <div class="live-class-one__single">
                                <div class="live-class-one__img">
                                    <img src="{{ asset('assets/frontend/images/resources/live-class-1-2.jpg') }}" alt="">
                                    <div class="live-class-one__btn-box">
                                        <a href="course-details.html" class="thm-btn">Join Class</a>
                                    </div>
                                </div>
                                <div class="live-class-one__content">
                                    <h4 class="live-class-one__title"><a href="course-details.html">AI
                                            Foundations: Machine
                                            Learning Networks</a></h4>
                                    <div class="live-class-one__class-time">
                                        <div class="live-class-one__circle"></div>
                                        <p class="live-class-one__class-time-text">Live - 01:30:56</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Live Class One Single End -->
                        <!-- Live Class One Single Start -->
                        <div class="item">
                            <div class="live-class-one__single">
                                <div class="live-class-one__img">
                                    <img src="{{ asset('assets/frontend/images/resources/live-class-1-3.jpg') }}" alt="">
                                    <div class="live-class-one__btn-box">
                                        <a href="course-details.html" class="thm-btn">Join Class</a>
                                    </div>
                                </div>
                                <div class="live-class-one__content">
                                    <h4 class="live-class-one__title"><a href="course-details.html">Front end
                                            development with
                                            React js & Next js</a></h4>
                                    <div class="live-class-one__class-time">
                                        <div class="live-class-one__circle"></div>
                                        <p class="live-class-one__class-time-text">Live - 01:30:56</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Live Class One Single End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Live Class One End -->

<!-- Video One Start -->
<section class="video-one">
    <div class="video-one__shape-3 float-bob-y">
        <img src="{{ asset('assets/frontend/images/shapes/video-one-shape-3.png') }}" alt="">
    </div>
    <div class="video-one__shape-4 img-bounce">
        <img src="{{ asset('assets/frontend/images/shapes/video-one-shape-4.png') }}" alt="">
    </div>
    <div class="container">
        <div class="video-one__inner">
            <div class="video-one__shape-1"></div>
            <div class="video-one__shape-2 rotate-me"></div>
            <div class="video-one__img-box">
                <img src="{{ asset('assets/frontend/images/resources/video-one-img-1.jpg') }}" alt="">
                <div class="video-one__video-link">
                    <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                        <div class="video-one__video-shape-1">
                            <img src="{{ asset('assets/frontend/images/shapes/video-one-video-shape-1.png') }}" alt="">
                        </div>
                        <div class="video-one__video-icon">
                            <span class="fa fa-play"></span>
                            <i class="ripple"></i>
                        </div>
                    </a>
                </div>
                <ul class="list-unstyled video-one__video-control">
                    <li><a href="#"><span class="icon-screen-share"></span></a></li>
                    <li><a href="#"><span class="icon-microphone"></span></a></li>
                    <li><a href="#"><span class="icon-phone"></span></a></li>
                    <li><a href="#"><span class="icon-video-slash"></span></a></li>
                    <li><a href="#"><span class="icon-share-from"></span></a></li>
                </ul>
                <div class="video-one__live">
                    <div class="video-one__live-icon">
                        <span class="icon-wifi"></span>
                    </div>
                    <p class="video-one__live-text">LIVE - 01:30:56</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Video One End -->

<!-- Sliding Text Two Start -->
<div class="sliding-text-two">
    <div class="sliding-text-two__wrap">
        <ul class="sliding-text-two__list list-unstyled marquee_mode-2">
            <li>
                <h2 data-hover="LIVE VIDEO" class="sliding-text-two__title">LIVE VIDEO</h2>
            </li>
            <li><img src="{{ asset('assets/frontend/images/shapes/sliding-text-two-shape-1.png') }}" alt=""></li>
            <li>
                <h2 data-hover="LIVE VIDEO" class="sliding-text-two__title">LIVE VIDEO</h2>
            </li>
            <li><img src="{{ asset('assets/frontend/images/shapes/sliding-text-two-shape-1.png') }}" alt=""></li>
            <li>
                <h2 data-hover="LIVE VIDEO" class="sliding-text-two__title">LIVE VIDEO</h2>
            </li>
            <li><img src="{{ asset('assets/frontend/images/shapes/sliding-text-two-shape-1.png') }}" alt=""></li>
        </ul>
    </div>
</div>
<!-- Sliding Text Two End -->

<!-- Blog One Start -->
<section class="blog-one">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">Our Blogs</span>
            </div>
            <h2 class="section-title__title title-animation">Insights & Ideas Dive into Our <br>Latest
                <span>Blog Post <img src="{{ asset('assets/frontend/images/shapes/section-title-shape-1.png') }}" alt=""></span></h2>
        </div>
        <div class="blog-one__carousel owl-theme owl-carousel">
            @forelse($latestBlogs as $blog)
            <!-- Blog One Single Start -->
            <div class="item">
                <div class="blog-one__single">
                    <div class="blog-one__img">
                        <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}">
                    </div>
                    <div class="blog-one__content">
                        <ul class="blog-one__meta list-unstyled">
                            <li>
                                <a href="{{ route('blog.show', $blog->slug) }}"><span class="icon-calendar"></span>{{ $blog->formatted_date }}</a>
                            </li>
                            <li>
                                <a href="{{ route('blog.show', $blog->slug) }}"><span class="icon-comment"></span>{{ $blog->comments_count }} Comments</a>
                            </li>
                        </ul>
                        <h3 class="blog-one__title"><a href="{{ route('blog.show', $blog->slug) }}">{{ Str::limit($blog->title, 60) }}</a></h3>
                        <p class="blog-one__text">{{ Str::limit($blog->short_description, 100) }}</p>
                        <div class="blog-one__btn-and-user-box">
                            <div class="blog-one__btn-box">
                                <a href="{{ route('blog.show', $blog->slug) }}" class="thm-btn">
                                    <span class="icon-angles-right"></span>Read More
                                </a>
                            </div>
                            <div class="blog-one__user-box">
                                <div class="blog-one__user-img">
                                    <img src="{{ $blog->author_image_url }}" alt="{{ $blog->author_name }}">
                                </div>
                                <div class="blog-one__user-content">
                                    <h5 class="blog-one__user-name">{{ $blog->author_name ?? 'Admin' }}</h5>
                                    <p class="blog-one__user-sub-title">{{ $blog->author_designation ?? 'Blogger' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog One Single End -->
            @empty
            <!-- Default static items if no blogs -->
            @for($i = 1; $i <= 3; $i++)
            <div class="item">
                <div class="blog-one__single">
                    <div class="blog-one__img">
                        <img src="{{ asset('assets/frontend/images/blog/blog-1-'.$i.'.jpg') }}" alt="Blog Image">
                    </div>
                    <div class="blog-one__content">
                        <ul class="blog-one__meta list-unstyled">
                            <li><a href="#"><span class="icon-calendar"></span>Coming Soon</a></li>
                            <li><a href="#"><span class="icon-comment"></span>0 Comments</a></li>
                        </ul>
                        <h3 class="blog-one__title"><a href="#">New Blog Coming Soon</a></h3>
                        <p class="blog-one__text">Stay tuned for our latest insights and updates.</p>
                        <div class="blog-one__btn-and-user-box">
                            <div class="blog-one__btn-box">
                                <a href="#" class="thm-btn"><span class="icon-angles-right"></span>Read More</a>
                            </div>
                            <div class="blog-one__user-box">
                                <div class="blog-one__user-img">
                                    <img src="{{ asset('assets/frontend/images/blog/blog-one-user-img-1.jpg') }}" alt="Author">
                                </div>
                                <div class="blog-one__user-content">
                                    <h5 class="blog-one__user-name">TutorWale</h5>
                                    <p class="blog-one__user-sub-title">Team</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>
    </div>
</section>
<!-- Blog One End -->

@endsection