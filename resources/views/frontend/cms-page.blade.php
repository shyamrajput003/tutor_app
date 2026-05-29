@extends('frontend.layouts.app')

@section('title', ($page->meta_title ?? $page->title) . ' | TutorWale')

@section('content')
<div class="cms-page-wrap">
    <section class="page-header" style="background-image: url({{ asset('assets/frontend/images/backgrounds/page-header-bg.jpg') }});">
        <div class="container">
            <div class="page-header__inner">
                <h2>{{ $page->title }}</h2>
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span>-</span></li>
                    <li>{{ $page->title }}</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="cms-content-section">
        <div class="container">
            <div class="cms-layout">
                @include('frontend.partials.cms-sidebar', ['activeSlug' => $page->slug])

                <div>
                    <div class="cms-main-card">
                        <div class="cms-page-content">
                            {!! $page->content !!}
                        </div>

                        <div class="cms-help-box">
                            <p>Have questions? Our support team is happy to help you.</p>
                            <a href="{{ url('/contact') }}" class="thm-btn">
                                <span class="icon-angles-right"></span> Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@include('frontend.partials.cms-page-styles')
@endsection
