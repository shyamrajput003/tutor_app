{{-- resources/views/frontend/blog.blade.php --}}
@extends('frontend.layouts.app')
@section('title', $title)
@section('content')

<!--Blog Page Start-->
<section class="blog-page mt-5">
    <div class="container">
        <div class="row">
            @forelse($blogs as $blog)
            <!--Blog Two Single Start -->
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $loop->iteration * 100 }}ms">
                <div class="blog-two__single">
                    <div class="blog-two__img">
                        <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}">
                        <div class="blog-two__date">
                            <span class="icon-calendar"></span>
                            <p>{{ $blog->formatted_date }}</p>
                        </div>
                    </div>
                    <div class="blog-two__content">
                        <div class="blog-two__meta-box">
                            <ul class="blog-two__meta list-unstyled">
                                <li>
                                    <a href="{{ route('blog.show', $blog->slug) }}"><span class="icon-tags"></span>
                                        @if($blog->category)
                                            {{ $blog->category }}
                                        @else
                                            Blog
                                        @endif
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('blog.show', $blog->slug) }}"><span class="icon-clock"></span>
                                        {{ $blog->reading_time ?? '5 Min Read' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('blog.show', $blog->slug) }}"><span class="icon-comments"></span>
                                        {{ $blog->comments_count }} Comments
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <h4 class="blog-two__title">
                            <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                        </h4>
                        <p class="blog-two__text">{{ Str::limit($blog->short_description, 100) }}</p>
                    </div>
                </div>
            </div>
            <!--Blog Two Single End -->
            @empty
            <div class="col-12 text-center py-5">
                <h3>No Blog Posts Found</h3>
                <p>Check back later for new content!</p>
            </div>
            @endforelse
        </div>
        
        @if($blogs->hasPages())
        <div class="row">
            <div class="col-xl-12">
                <div class="blog-two__btn-box">
                    {{ $blogs->links() }}
                </div>
                <div class="blog-list__pagination">
                    <ul class="pg-pagination list-unstyled">
                        @if($blogs->onFirstPage())
                            <li class="prev disabled"><span><i class="fas fa-arrow-left"></i></span></li>
                        @else
                            <li class="prev"><a href="{{ $blogs->previousPageUrl() }}"><i class="fas fa-arrow-left"></i></a></li>
                        @endif
                        
                        @for($i = 1; $i <= $blogs->lastPage(); $i++)
                            @if($i == $blogs->currentPage())
                                <li class="count active"><a href="#">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</a></li>
                            @else
                                <li class="count"><a href="{{ $blogs->url($i) }}">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</a></li>
                            @endif
                        @endfor
                        
                        @if($blogs->hasMorePages())
                            <li class="next"><a href="{{ $blogs->nextPageUrl() }}"><i class="fas fa-arrow-right"></i></a></li>
                        @else
                            <li class="next disabled"><span><i class="fas fa-arrow-right"></i></span></li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
<!--Blog Page End-->

<!--Newsletter Two Start -->
<section class="newsletter-two">
    <div class="container">
        <div class="newsletter-two__inner">
            <div class="newsletter-two__img">
                <img src="{{ asset('assets/frontend/images/resources/newsletter-two-img-1.png') }}" alt="">
            </div>
            <div class="newsletter-two__inner-content">
                <div class="newsletter-two__shape-bg"
                    style="background-image: url({{ asset('assets/frontend/images/shapes/newsletter-two-shape-bg.png') }});"></div>
                <div class="newsletter-two__like">
                    <img src="{{ asset('assets/frontend/images/shapes/newsletter-two-like.png') }}" alt="">
                </div>
                <div class="newsletter-two__title-box">
                    <h3 class="newsletter-two__title">Subscribe our <span>Newsletter</span></h3>
                    <p class="newsletter-two__text">Explore a diverse selection of courses all in one platform,
                        <br>
                        designed to cater to various learning</p>
                </div>
                <div class="newsletter-two__form-box">
                    <form class="newsletter-two__form" method="POST" action="{{ route('newsletter.subscribe') }}">
                        @csrf
                        <div class="newsletter-two__input">
                            <input type="email" name="email" placeholder="Enter Your Email" required>
                        </div>
                        <button type="submit" class="newsletter-two__btn"> 
                            <span class="icon-arrow-circle"></span>
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Newsletter Two End -->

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
                        <h5 class="contact-info-one__email"><a href="mailto:info@example.com">info@example.com</a></h5>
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
                        <h5 class="contact-info-one__email"><a href="tel:001239957689">+00 123 (99) 57689</a></h5>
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
                        <h5 class="contact-info-one__email">1234 Elm Street Springfield,</h5>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>
<!--Contact Info One End -->

@endsection