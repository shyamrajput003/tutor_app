@extends('frontend.layouts.app')
@section('title', $title ?? 'E-Store - Digital Learning Products')
@section('content')
<style>
    /* Main listing section (scoped so other shop pages stay untouched) */
    .estore-listing-wrap {
        margin-top: 213px !important;
        padding-top: clamp(20px, 3vw, 40px);
        padding-bottom: clamp(40px, 6vw, 80px);
    }

    /* Equal-height grid columns */
    .estore-listing-wrap .product__all > .row > [class*="col-"] {
        display: flex;
        flex-direction: column;
        margin-bottom: 24px;
    }

    .estore-listing-wrap .product__all-single {
        display: flex;
        flex-direction: column;
        height: 100%;
        margin-bottom: 0;
        border-radius: 14px;
        overflow: hidden;
        padding: 0 0 22px;
        box-shadow: 0 6px 24px rgba(17, 24, 39, 0.06);
        transition: box-shadow 0.25s ease, transform 0.25s ease;
    }

    .estore-listing-wrap .product__all-single:hover {
        box-shadow: 0 12px 36px rgba(17, 24, 39, 0.1);
        transform: translateY(-3px);
    }

    /* Fixed frame for product art (stops variable image heights breaking the grid) */
    .estore-listing-wrap .product__all-img {
        aspect-ratio: 4 / 5;
        width: 100%;
        background: linear-gradient(160deg, #f3f6fb 0%, #eef2f9 100%);
    }

    .estore-listing-wrap .product__all-img img:first-child,
    .estore-listing-wrap .product__all-img img:nth-child(2) {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
    }

    .estore-listing-wrap .product__all-img img:first-child {
        z-index: 1;
    }

    .estore-listing-wrap .product__all-img img:nth-child(2) {
        z-index: 1;
    }

    .estore-listing-wrap .product__all-content {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        align-items: center;
        text-align: center;
        margin-top: 20px;
        padding-left: 14px;
        padding-right: 14px;
    }

    .estore-listing-wrap .product__all-review {
        flex-shrink: 0;
    }

    .estore-listing-wrap .product__all-title {
        flex-shrink: 0;
        width: 100%;
        margin-top: 10px;
        line-height: 1.35;
        min-height: 2.7em;
    }

    .estore-listing-wrap .product__all-title a {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }

    .estore-listing-wrap .product__all-price {
        flex-shrink: 0;
        margin-top: 6px;
        font-weight: 600;
    }

    .estore-listing-wrap .product__meta-info {
        flex-shrink: 0;
        width: 100%;
        justify-content: center;
        align-items: flex-start;
        min-height: 2.75em;
        margin-top: 6px;
        margin-bottom: 0;
        gap: 8px 14px;
        line-height: 1.35;
    }

    .estore-listing-wrap .product__meta-info span {
        max-width: 100%;
        text-align: center;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }

    /* Pin CTA to card bottom across the row */
    .estore-listing-wrap .product__all-btn-box {
        margin-top: auto;
        width: 100%;
        padding-top: 14px;
        padding-left: 8px;
        padding-right: 8px;
    }

    .estore-listing-wrap .product__all-btn-box .product__all-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 100%;
    }

    @media (max-width: 767px) {
        .estore-listing-wrap .product__all > .row > [class*="col-"] {
            margin-bottom: 18px;
        }
    }
</style>

<!--Product Start-->
<section class="product estore-listing-wrap">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-12">
                <div class="product__sidebar">
                    <!-- Search Form -->
                    <div class="shop-search product__sidebar-single">
                        <form action="{{ route('estore.index') }}" method="GET" id="filterForm">
                            <input type="text" name="search" placeholder="Search" value="{{ request('search') }}">
                            @if(request('class'))
                                <input type="hidden" name="class" value="{{ request('class') }}">
                            @endif
                            @if(request('subject'))
                                <input type="hidden" name="subject" value="{{ request('subject') }}">
                            @endif
                            @if(request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>

                    <!-- Classes Filter (Dynamic) -->
                    <div class="shop-category product__sidebar-single">
                        <h3 class="product__sidebar-title">Classes</h3>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{ route('estore.index', request()->except(['class', 'subject', 'page'])) }}"
                                   class="{{ !request('class') ? 'active-filter' : '' }}">
                                    All Classes
                                </a>
                            </li>
                            @foreach($classes as $class)
                                <li>
                                    <a href="{{ route('estore.index', array_merge(request()->except(['subject', 'page']), ['class' => $class->class_name])) }}"
                                       data-filter-type="class" data-filter-value="{{ $class->class_name }}"
                                       class="{{ request('class') == $class->class_name ? 'active-filter' : '' }}">
                                        {{ $class->class_name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Subject Filter (Dynamic) -->
                    <div class="shop-color-option product__sidebar-single">
                        <h3 class="product__sidebar-title">Subject</h3>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{ route('estore.index', request()->except(['subject', 'page'])) }}"
                                   class="{{ !request('subject') ? 'active-filter' : '' }}">
                                    All Subjects
                                </a>
                            </li>
                            @foreach($subjects as $subject)
                                <li>
                                    <a href="{{ route('estore.index', array_merge(request()->except(['subject', 'page']), ['subject' => $subject])) }}"
                                       data-filter-type="subject" data-filter-value="{{ $subject }}"
                                       class="{{ request('subject') == $subject ? 'active-filter' : '' }}">
                                        {{ $subject }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Recent Products (Dynamic from actual data) -->
                    <div class="shop-product-recent-products product__sidebar-single">
                        <h3 class="product__sidebar-title">Recent Products</h3>
                        <ul class="clearfix">
                            @forelse($recentProducts ?? [] as $recent)
                            <li>
                                <div class="img">
                                    <img src="{{ $recent->first_image_url }}" onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';" alt="{{ $recent->title }}">
                                    <a href="{{ estore_show_url($recent) }}"><i class="fa fa-link" aria-hidden="true"></i></a>
                                </div>
                                <div class="content">
                                    <div class="title">
                                        <h5><a href="{{ estore_show_url($recent) }}">{{ Str::limit($recent->title, 20) }}</a></h5>
                                    </div>
                                    <div class="price">
                                        <p>{{ $recent->pricing_type == 'free' ? 'FREE' : '₹'.number_format($recent->price, 2) }}</p>
                                    </div>
                                    <div class="review">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fa fa-star {{ $i <= ($recent->avg_rating ?? 0) ? '' : 'color' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                            </li>
                            @empty
                            <li>No recent products</li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- Product Tags (Dynamic from subjects) -->
                    <div class="shop-product-tags product__sidebar-single">
                        <h3 class="product__sidebar-title">Product Tags</h3>
                        <div class="shop-product__tags-list">
                            @foreach($subjects as $subject)
                                <a href="{{ route('estore.index', array_merge(request()->except(['subject', 'page']), ['subject' => $subject])) }}"
                                   data-filter-type="subject" data-filter-value="{{ $subject }}"
                                   class="{{ request('subject') == $subject ? 'active-tag' : '' }}">
                                    {{ $subject }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-9 col-lg-12">
                <div class="product__items">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="product__showing-result">
                                <div class="product__showing-text-box">
                                    <p class="product__showing-text">
                                        Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} 
                                        of {{ $products->total() }} results
                                    </p>
                                </div>
                                <div class="product__showing-sort">
                                    <div class="select-box">
                                        <select class="wide" id="sortSelect" name="sort">
                                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Sort by latest</option>
                                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Sort by oldest</option>
                                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Sort by price: low to high</option>
                                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Sort by price: high to low</option>
                                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}" {{ request('sort') == 'popular' ? 'selected' : '' }}>Sort by most viewed</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product__all">
                        <div class="row">
                            @forelse($products as $product)
                            <!-- Product All Single Start -->
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="product__all-single">
                                    <div class="product__all-img">
                                        <img src="{{ $product->first_image_url }}" 
                                             onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';"
                                             alt="{{ $product->title }}">
                                        <img src="{{ $product->first_image_url }}" 
                                             onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';"
                                             alt="{{ $product->title }}">
                                        @if($product->is_featured)
                                            <span class="featured-badge">Featured</span>
                                        @endif
                                        @if($product->pricing_type == 'free')
                                            <span class="free-badge">FREE</span>
                                        @endif
                                    </div>
                                    <div class="product__all-content">
                                        <div class="product__all-review">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="icon-star {{ $i <= ($product->avg_rating ?? 0) ? '' : 'gray' }}"></i>
                                            @endfor
                                            <span class="rating-count">({{ $product->reviews_count ?? 0 }})</span>
                                        </div>
                                        <h4 class="product__all-title">
                                            <a href="{{ estore_show_url($product) }}">{{ Str::limit($product->title, 40) }}</a>
                                        </h4>
                                        <p class="product__all-price">
                                            @if($product->pricing_type == 'free')
                                                FREE
                                            @else
                                                ₹{{ number_format($product->price, 2) }}
                                            @endif
                                        </p>
                                        <div class="product__meta-info">
                                            <span><i class="fa fa-graduation-cap"></i> {{ $product->class }}</span>
                                            <span><i class="fa fa-book"></i> {{ $product->subject }}</span>
                                        </div>
                                        <div class="product__all-btn-box">
                                            <a class="thm-btn product__all-btn" href="{{ estore_show_url($product) }}">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product All Single End -->
                            @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fa fa-box-open fa-3x text-muted mb-3"></i>
                                    <h4>No Products Found</h4>
                                    <p class="text-muted">Try adjusting your filters or search criteria.</p>
                                    <a href="{{ route('estore.index') }}" class="thm-btn">Clear All Filters</a>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Pagination -->
                    @if($products->hasPages())
                    <div class="row mt-5">
                        <div class="col-xl-12">
                            <div class="product__pagination">
                                {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!--Product End-->

<!--Contact Info One Start -->
<section class="contact-info-one">
    <div class="container">
        <ul class="list-unstyled contact-info-one__list">
            <li>
                <div class="contact-info-one__single">
                    <div class="contact-info-one__icon">
                        <span class="icon-envelope"></span>
                    </div>
                    <div class="contact-info-one__content">
                        <p class="contact-info-one__sub-title">Email Address:</p>
                        <h5 class="contact-info-one__email"><a href="mailto:{{ $settings['email'] ?? 'info@example.com' }}">{{ $settings['email'] ?? 'info@example.com' }}</a></h5>
                    </div>
                </div>
            </li>
            <li>
                <div class="contact-info-one__single">
                    <div class="contact-info-one__icon">
                        <span class="icon-phone"></span>
                    </div>
                    <div class="contact-info-one__content">
                        <p class="contact-info-one__sub-title">Phone Number</p>
                        <h5 class="contact-info-one__email"><a href="tel:{{ $settings['phone'] ?? '001239957689' }}">{{ $settings['phone'] ?? '+00 123 (99) 57689' }}</a>
                        </h5>
                    </div>
                </div>
            </li>
            <li>
                <div class="contact-info-one__single">
                    <div class="contact-info-one__icon">
                        <span class="icon-location"></span>
                    </div>
                    <div class="contact-info-one__content">
                        <p class="contact-info-one__sub-title">Our Address</p>
                        <h5 class="contact-info-one__email">{{ $settings['address'] ?? '1234 Elm Street Springfield' }}</h5>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>
<!--Contact Info One End -->

@push('scripts')
<script>
$(function() {
    const inr = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 });
    const actualMax = 100000;

    function clamp(n, min, max) {
        return Math.min(max, Math.max(min, n));
    }

    function toInt(val, fallback) {
        const n = parseInt(String(val ?? '').replace(/[^\d]/g, ''), 10);
        return Number.isFinite(n) ? n : fallback;
    }

    function setPriceInputs(minVal, maxVal) {
        minVal = clamp(toInt(minVal, 0), 0, actualMax);
        maxVal = clamp(toInt(maxVal, actualMax), 0, actualMax);

        if (minVal > maxVal) {
            const t = minVal;
            minVal = maxVal;
            maxVal = t;
        }

        // Hidden numeric inputs (used for query string)
        $("#min_price").val(minVal);
        $("#max_price").val(maxVal);

        // Visible INR display
        $("#min_price_display").val('₹' + inr.format(minVal));
        $("#max_price_display").val('₹' + inr.format(maxVal));
    }

    // Ensure we run AFTER theme script.js (it also initializes slider + "$" labels)
    setTimeout(function() {
        const initialMin = toInt('{{ request('min_price', 0) }}', 0);
        const initialMax = toInt('{{ request('max_price', 100000) }}', actualMax);

        // Reset any empty query params into sane defaults
        setPriceInputs(initialMin, initialMax);

        // Re-init slider with our range and values
        try {
            var sliderEl = $("#slider-range");
            if (sliderEl.length && typeof sliderEl.slider === 'function') {
                if (sliderEl.hasClass("ui-slider")) {
                    sliderEl.slider("destroy");
                }
                sliderEl.slider({
                    range: true,
                    min: 0,
                    max: actualMax,
                    values: [toInt($("#min_price").val(), 0), toInt($("#max_price").val(), actualMax)],
                    slide: function(event, ui) {
                        setPriceInputs(ui.values[0], ui.values[1]);
                    },
                    change: function(event, ui) {
                        setPriceInputs(ui.values[0], ui.values[1]);
                    }
                });
            }
        } catch (e) {}

        // Build URL with filters
        function buildUrl() {
            let params = new URLSearchParams(window.location.search);

            // Clean any empty params already present
            for (const [k, v] of params.entries()) {
                if (v === '') params.delete(k);
            }

            // Update from sidebar links
            $('a[data-filter-type]').each(function() {
                let type = $(this).data('filter-type');
                let value = $(this).data('filter-value');
                if ($(this).hasClass('active-filter')) {
                    if (value) params.set(type, value);
                    else params.delete(type);
                }
            });

            // Price range (numeric, 0..100000)
            let minVal = toInt($("#min_price").val(), 0);
            let maxVal = toInt($("#max_price").val(), actualMax);
            if (minVal > 0) params.set('min_price', String(minVal));
            else params.delete('min_price');
            if (maxVal < actualMax) params.set('max_price', String(maxVal));
            else params.delete('max_price');

            // Rating filter
            let rating = $('input[name="rating_filter"]:checked').val();
            if (rating) params.set('rating_filter', rating);
            else params.delete('rating_filter');

            // Sort
            let sort = $('#sortSelect').val();
            if (sort && sort !== 'latest') params.set('sort', sort);
            else params.delete('sort');

            // Search
            let search = $('input[name="search"]').val();
            if (search) params.set('search', search);
            else params.delete('search');

            const qs = params.toString();
            return qs ? ('{{ route("estore.index") }}?' + qs) : '{{ route("estore.index") }}';
        }

        // Filter link click handler
        $('a[data-filter-type]').off('click.estore').on('click.estore', function(e) {
            e.preventDefault();
            let $this = $(this);
            let filterType = $this.data('filter-type');
            let filterValue = $this.data('filter-value');

            $(`a[data-filter-type="${filterType}"]`).removeClass('active-filter');
            $this.addClass('active-filter');

            if (filterType === 'class') {
                $('a[data-filter-type="subject"]').removeClass('active-filter');
                $('a[data-filter-type="subject"][data-filter-value=""]').addClass('active-filter');

                if (filterValue) {
                    $.ajax({
                        url: '{{ route("estore.get-subjects", ":class") }}'.replace(':class', encodeURIComponent(filterValue)),
                        type: 'GET',
                        success: function(response) {
                            if (response.success && response.subjects) {
                                $('a[data-filter-type="subject"]').each(function() {
                                    let subjectValue = $(this).data('filter-value');
                                    if (subjectValue && !response.subjects.includes(subjectValue)) $(this).parent().hide();
                                    else if (subjectValue) $(this).parent().show();
                                });
                            }
                        }
                    });
                } else {
                    $('a[data-filter-type="subject"]').parent().show();
                }
            }

            window.location.href = buildUrl();
        });

        $('#sortSelect').off('change.estore').on('change.estore', function() {
            var selected = $(this).val();
            if (selected && selected.indexOf('http') === 0) {
                window.location.href = selected;
            } else {
                window.location.href = buildUrl();
            }
        });

        $('input[name="rating_filter"]').off('change.estore').on('change.estore', function() {
            window.location.href = buildUrl();
        });

        $('.shop-search form').off('submit.estore').on('submit.estore', function(e) {
            e.preventDefault();
            window.location.href = buildUrl();
        });

        $('.ranger-min-max-block input[type="submit"]').off('click.estore').on('click.estore', function(e) {
            e.preventDefault();
            window.location.href = buildUrl();
        });

        // Ensure visible INR display is correct even if theme wrote "$"
        setPriceInputs($("#min_price").val(), $("#max_price").val());
    }, 0);
});
</script>
@endpush

<style>
.active-filter {
    color: #ff6b6b !important;
    font-weight: 600;
}
.active-tag {
    background: #ff6b6b !important;
    color: #fff !important;
}
.featured-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #ffc107;
    color: #333;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
    z-index: 2;
}
.free-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: #28a745;
    color: #fff;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
    z-index: 2;
}
.product__meta-info {
    font-size: 12px;
    color: #6c757d;
    margin: 8px 0;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.product__meta-info i {
    margin-right: 4px;
}
.product__all-img {
    position: relative;
}
.product__all-review .rating-count {
    font-size: 12px;
    margin-left: 5px;
    color: #6c757d;
}
.icon-star.gray {
    opacity: 0.3;
}
</style>
@endsection