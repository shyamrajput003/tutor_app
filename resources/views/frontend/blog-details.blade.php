{{-- resources/views/frontend/blog-details.blade.php --}}
@extends('frontend.layouts.app')

@section('title', $blog->meta_title ?? $blog->title . ' | TutorWale')

@section('content')
<style>
/* Blog Detail Styles */
.blog-detail-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 24px;
    padding: 40px;
    color: white;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
}

.blog-detail-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1%, transparent 1%);
    background-size: 50px 50px;
    animation: shimmer 20s linear infinite;
}

@keyframes shimmer {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

.blog-main-image {
    width: 100%;
    max-width: 280px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    border: 3px solid white;
    transition: transform 0.3s ease;
}

.blog-main-image:hover {
    transform: scale(1.02);
}

.blog-meta-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.blog-meta-badges .badge {
    padding: 8px 16px;
    font-weight: 500;
    font-size: 13px;
}

.blog-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.3;
}

.blog-excerpt {
    font-size: 1rem;
    line-height: 1.6;
    color: rgba(255,255,255,0.9);
    margin-bottom: 20px;
}

.blog-author-info {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.2);
}

.blog-author-img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
}

.blog-author-name {
    font-weight: 600;
    margin-bottom: 2px;
}

.blog-author-designation {
    font-size: 12px;
    opacity: 0.8;
}

.content-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.blog-content {
    font-size: 16px;
    line-height: 1.8;
    color: #4a5568;
}

.blog-content h1,
.blog-content h2,
.blog-content h3 {
    margin-top: 30px;
    margin-bottom: 15px;
    color: #2d3748;
    font-weight: 600;
}

.blog-content h2 {
    font-size: 1.75rem;
}

.blog-content h3 {
    font-size: 1.5rem;
}

.blog-content p {
    margin-bottom: 20px;
}

.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    margin: 20px 0;
}

.blog-content ul,
.blog-content ol {
    margin-bottom: 20px;
    padding-left: 20px;
}

.blog-content li {
    margin-bottom: 8px;
}

.blog-content blockquote {
    background: #f7fafc;
    border-left: 4px solid #667eea;
    padding: 20px 25px;
    margin: 25px 0;
    border-radius: 12px;
    font-style: italic;
    color: #4a5568;
}

.info-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.info-card-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-list li {
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-list li:last-child {
    border-bottom: none;
}

.info-list li strong {
    color: #333;
    font-weight: 600;
}

.info-list li span {
    color: #666;
}

.share-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 15px;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    text-decoration: none;
}

.share-btn:hover {
    transform: translateY(-3px);
    text-decoration: none;
}

.share-btn.facebook {
    background: #3b5998;
    color: white;
}

.share-btn.twitter {
    background: #1da1f2;
    color: white;
}

.share-btn.linkedin {
    background: #0077b5;
    color: white;
}

.share-btn.whatsapp {
    background: #25d366;
    color: white;
}

.share-btn.email {
    background: #6c757d;
    color: white;
}

.author-card {
    background: #f8f9fa;
    border-radius: 20px;
    padding: 25px;
    margin-top: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.author-card-img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.author-card-name {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 5px;
}

.author-card-designation {
    color: #666;
    margin-bottom: 10px;
}

.author-card-bio {
    color: #888;
    font-size: 14px;
    line-height: 1.5;
}

.related-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #e0e0e0;
    margin-bottom: 20px;
    height: 100%;
}

.related-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.related-image {
    height: 180px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-content {
    padding: 20px;
}

.related-date {
    font-size: 12px;
    color: #888;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.related-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.4;
}

.related-title a {
    color: #333;
    text-decoration: none;
}

.related-title a:hover {
    color: #667eea;
}

.related-excerpt {
    font-size: 13px;
    color: #666;
    line-height: 1.5;
    margin-bottom: 15px;
}

.read-more-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-block;
    text-decoration: none;
}

.read-more-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.navigation-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #eee;
}

.nav-btn {
    background: white;
    border: 1px solid #e0e0e0;
    padding: 10px 20px;
    border-radius: 25px;
    color: #333;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.nav-btn:hover {
    background: #667eea;
    border-color: #667eea;
    color: white;
    text-decoration: none;
}
</style>

<div class="container" style="position:relative;top:180px;margin-bottom:150px;">
    <!-- Blog Header -->
    <section class="blog-detail-header">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="{{ $blog->featured_image_url }}" 
                     id="mainImage"
                     alt="{{ $blog->title }}" 
                     class="blog-main-image">
            </div>
            <div class="col-md-8">
                <div class="blog-meta-badges">
                    @if($blog->is_featured)
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-star me-1"></i> Featured
                        </span>
                    @endif
                    <span class="badge bg-primary">
                        <i class="fas fa-calendar me-1"></i> {{ $blog->formatted_date }}
                    </span>
                    <span class="badge bg-info">
                        <i class="fas fa-eye me-1"></i> {{ number_format($blog->views) }} views
                    </span>
                    <span class="badge bg-secondary">
                        <i class="fas fa-comment me-1"></i> {{ $blog->comments_count }} comments
                    </span>
                    @if($blog->reading_time)
                    <span class="badge bg-success">
                        <i class="fas fa-clock me-1"></i> {{ $blog->reading_time }} min read
                    </span>
                    @endif
                </div>
                
                <h1 class="blog-title">{{ $blog->title }}</h1>
                
                @if($blog->short_description)
                <p class="blog-excerpt">{{ $blog->short_description }}</p>
                @endif
                
                <div class="blog-author-info">
                    <img src="{{ $blog->author_image_url }}" alt="{{ $blog->author_name }}" class="blog-author-img">
                    <div>
                        <div class="blog-author-name">{{ $blog->author_name ?? 'Admin' }}</div>
                        <div class="blog-author-designation">{{ $blog->author_designation ?? 'Blogger' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <div class="row g-4">
        <!-- Left Column - Blog Content -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="blog-content">
                    {!! $blog->content !!}
                </div>
                
                <!-- Tags -->
                @if($blog->meta_keywords)
                <div class="mt-4 pt-3">
                    <strong><i class="fas fa-tags me-2"></i> Tags:</strong>
                    @foreach(explode(',', $blog->meta_keywords) as $tag)
                        <a href="{{ route('blog', ['search' => trim($tag)]) }}" 
                           class="badge bg-light text-dark me-1 py-2 px-3 text-decoration-none">
                            {{ trim($tag) }}
                        </a>
                    @endforeach
                </div>
                @endif
                
                <!-- Author Bio -->
                <div class="author-card">
                    <img src="{{ $blog->author_image_url }}" alt="{{ $blog->author_name }}" class="author-card-img">
                    <div>
                        <h5 class="author-card-name">{{ $blog->author_name ?? 'Admin' }}</h5>
                        <p class="author-card-designation">{{ $blog->author_designation ?? 'Blogger' }}</p>
                        @if($blog->author_bio)
                        <p class="author-card-bio">{{ $blog->author_bio }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Navigation Buttons -->
                <div class="navigation-buttons">
                    @if($prevBlog)
                    <a href="{{ route('blog.show', $prevBlog->slug) }}" class="nav-btn">
                        <i class="fas fa-arrow-left"></i> Previous Post
                    </a>
                    @else
                    <div></div>
                    @endif
                    
                    <a href="{{ route('blog') }}" class="nav-btn">
                        <i class="fas fa-list"></i> All Posts
                    </a>
                    
                    @if($nextBlog)
                    <a href="{{ route('blog.show', $nextBlog->slug) }}" class="nav-btn">
                        Next Post <i class="fas fa-arrow-right"></i>
                    </a>
                    @else
                    <div></div>
                    @endif
                </div>
            </div>
            
            <!-- Comments Section (Optional) -->
            <div class="content-card mt-4">
                <h4 class="mb-4">
                    <i class="fas fa-comments me-2"></i> Comments ({{ $blog->comments_count }})
                </h4>
                <div class="alert alert-info text-center py-4">
                    <i class="fas fa-comment-dots fa-2x mb-2 d-block"></i>
                    <p class="mb-0">Comments feature coming soon!</p>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Sidebar -->
        <div class="col-lg-4">
            <!-- Author Info Card -->
            <div class="info-card">
                <h5 class="info-card-title">
                    <i class="fas fa-user-circle text-primary"></i> About Author
                </h5>
                <div class="text-center mb-3">
                    <img src="{{ $blog->author_image_url }}" alt="{{ $blog->author_name }}" 
                         style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #667eea;">
                    <h5 class="mt-3 mb-1">{{ $blog->author_name ?? 'Admin' }}</h5>
                    <p class="text-muted small">{{ $blog->author_designation ?? 'Blogger' }}</p>
                </div>
            </div>
            
            <!-- Share Card -->
            <div class="info-card">
                <h5 class="info-card-title">
                    <i class="fas fa-share-alt text-primary"></i> Share This Post
                </h5>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                       target="_blank" class="share-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url()->current()) }}" 
                       target="_blank" class="share-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($blog->title) }}" 
                       target="_blank" class="share-btn linkedin">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($blog->title . ' - ' . url()->current()) }}" 
                       target="_blank" class="share-btn whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="mailto:?subject={{ urlencode($blog->title) }}&body={{ urlencode(url()->current()) }}" 
                       class="share-btn email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
            
            <!-- Blog Info Card -->
            <div class="info-card">
                <h5 class="info-card-title">
                    <i class="fas fa-info-circle text-primary"></i> Blog Info
                </h5>
                <ul class="info-list">
                    <li><strong>📅 Published:</strong> <span>{{ $blog->formatted_date }}</span></li>
                    <li><strong>👁️ Views:</strong> <span>{{ number_format($blog->views) }}</span></li>
                    <li><strong>💬 Comments:</strong> <span>{{ $blog->comments_count }}</span></li>
                    @if($blog->reading_time)
                    <li><strong>⏱️ Read Time:</strong> <span>{{ $blog->reading_time }} min</span></li>
                    @endif
                    <li><strong>📝 Category:</strong> <span>{{ $blog->category ?? 'General' }}</span></li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Related Posts -->
    @if($relatedBlogs->count() > 0)
    <section class="py-5 mt-4" style="background: #f8f9fa; border-radius: 24px;">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold">You May Also Like</h3>
                <p class="text-muted">More articles you might be interested in</p>
            </div>
            <div class="row g-4">
                @foreach($relatedBlogs as $related)
                <div class="col-md-4">
                    <div class="related-card">
                        <div class="related-image">
                            <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}">
                        </div>
                        <div class="related-content">
                            <div class="related-date">
                                <i class="far fa-calendar-alt"></i> {{ $related->formatted_date }}
                                <span class="mx-1">•</span>
                                <i class="far fa-eye"></i> {{ number_format($related->views) }}
                            </div>
                            <h5 class="related-title">
                                <a href="{{ route('blog.show', $related->slug) }}">{{ Str::limit($related->title, 60) }}</a>
                            </h5>
                            <p class="related-excerpt">{{ Str::limit($related->short_description ?? strip_tags($related->content), 80) }}</p>
                            <a href="{{ route('blog.show', $related->slug) }}" class="read-more-btn">
                                Read More <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection