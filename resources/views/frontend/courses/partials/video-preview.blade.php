@if(!empty($course->video_preview_url))
<div class="course-preview-wrap">
    <div class="course-preview-video{{ $course->is_youtube_short_preview ? ' is-short' : '' }}">
        @if($course->is_video_preview_embeddable)
            <iframe
                src="{{ $course->video_preview_embed_url }}"
                title="{{ $course->title }} preview"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
        @else
            <video controls preload="metadata" class="w-100 h-100">
                <source src="{{ $course->video_preview_url }}">
                Your browser does not support the video tag.
            </video>
        @endif
    </div>
</div>
@endif
