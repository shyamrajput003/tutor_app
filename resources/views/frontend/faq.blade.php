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
                    <li>FAQ</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="cms-content-section">
        <div class="container">
            <div class="cms-layout">
                @include('frontend.partials.cms-sidebar', ['activeSlug' => 'faq'])

                <div>
                    @if($page->content)
                        <div class="cms-intro mb-4">
                            {!! $page->content !!}
                        </div>
                    @endif

                    <div class="cms-main-card">
                        @if($faqItems->isNotEmpty())
                            <div class="accrodion-grp faq-one-accrodion cms-faq-accrodion" data-grp-name="cms-faq-accrodion">
                                @foreach($faqItems as $index => $item)
                                    <div class="accrodion {{ $index === 0 ? 'active' : '' }}">
                                        <div class="accrodion-title">
                                            <div class="accrodion-title-box">
                                                <div class="accrodion-title__count"></div>
                                                <div class="accrodion-title-text">
                                                    <h4>{{ $item->question }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accrodion-content" style="{{ $index === 0 ? '' : 'display: none;' }}">
                                            <div class="inner">
                                                {!! $item->answer !!}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-circle-question fa-3x text-muted mb-3" style="opacity:0.4;"></i>
                                <p class="text-muted mb-0">No FAQs available at the moment. Please check back later.</p>
                            </div>
                        @endif

                        <div class="cms-help-box">
                            <p>Still need help? Reach out to our team.</p>
                            <a href="{{ url('/contact') }}" class="thm-btn">
                                <span class="icon-angles-right"></span> Contact Us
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

@push('scripts')
<script>
$(function () {
    var $grp = $('.cms-faq-accrodion');
    if (!$grp.length) return;

    // Replace default accordion behaviour so items open AND close on click
    $grp.find('.accrodion-title').off('click').on('click', function () {
        var $acc = $(this).closest('.accrodion');
        var $content = $acc.find('.accrodion-content');
        var wasActive = $acc.hasClass('active');

        $grp.find('.accrodion').removeClass('active');
        $grp.find('.accrodion-content').stop(true, true).slideUp(280);

        if (!wasActive) {
            $acc.addClass('active');
            $content.stop(true, true).slideDown(280);
        }
    });
});
</script>
@endpush
