@extends('frontend.layouts.master')

@section('title', $blog->post_title)
@section('meta_description', Str::limit(strip_tags($blog->long_descp), 160))

@section('style')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .display-hero {
        font-size: clamp(2rem,4vw,3rem);
        font-weight: 800;
    }
    .blog-hero-img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 0.75rem;
    }
    .blog-content {
        font-size: 1.05rem;
        line-height: 1.8;
        color: var(--mp-on-surface);
    }
    .blog-content img {
        max-width: 100%;
        border-radius: 0.5rem;
        margin: 1.5rem 0;
    }
    .blog-content p {
        margin-bottom: 1.5rem;
    }
    .blog-content h2, .blog-content h3, .blog-content h4 {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    .author-box {
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        padding: 1.5rem;
    }
    .author-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    .popular-post-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--mp-surface-low);
    }
    .popular-post-item:last-child {
        border-bottom: none;
    }
    .popular-post-item img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 0.5rem;
        flex-shrink: 0;
    }
    .popular-post-item a:hover {
        color: var(--mp-primary);
    }
    .category-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--mp-surface-low);
    }
    .category-item:last-child {
        border-bottom: none;
    }
    .category-item a:hover {
        color: var(--mp-primary);
    }
    .share-btn {
        transition: all 0.2s;
    }
    .share-btn:hover {
        transform: translateY(-2px);
    }
    .tag-badge {
        background: var(--mp-surface-low);
        color: var(--mp-on-surface-variant);
        padding: 0.4rem 0.8rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .tag-badge:hover {
        background: var(--mp-primary);
        color: white;
    }
    .breadcrumb-item {
        color: rgba(255,255,255,0.8);
    }
    .breadcrumb-item a {
        color: rgba(255,255,255,0.9);
    }
    .breadcrumb-item.active {
        color: white;
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="text-white mb-2 display-hero"><i class="bi bi-journal-text me-3"></i>Health Blog</h1>
            </div>
            <div class="col-md-4 text-md-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white"><i class="bi bi-house me-1"></i>Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}" class="text-white">Blog</a></li>
                        <li class="breadcrumb-item active text-white">{{ Str::limit($blog->post_title, 25) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Blog Post -->
                <article>
                    <img src="{{ $blog->post_image ? asset($blog->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $blog->post_title }}" class="blog-hero-img mb-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-4 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            @if($blog->category)
                            <span class="badge" style="background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));">
                                <i class="bi bi-folder me-1"></i>{{ $blog->category->category_name }}
                            </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center text-on-surface-variant">
                            <span class="me-3"><i class="bi bi-calendar3 me-1"></i>{{ $blog->created_at->format('M d, Y') }}</span>
                            <span><i class="bi bi-eye me-1"></i>{{ $blog->views ?? 0 }} views</span>
                        </div>
                    </div>

                    <h2 class="mb-4 fw-bold ff-heading">{{ $blog->post_title }}</h2>

                    <div class="blog-content">
                        {!! $blog->long_descp !!}
                    </div>

                    <!-- Tags -->
                    @if($blog->post_tags)
                    <div class="mt-5 pt-4 border-top">
                        <h6 class="fw-bold ff-heading mb-3"><i class="bi bi-tags me-2 text-primary"></i>Tags:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @php $tagIds = explode(',', $blog->post_tags); @endphp
                            @foreach($tagIds as $tagId)
                            @php $tag = \App\Models\Blogtag::find(trim($tagId)) @endphp
                            @if($tag)
                            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="tag-badge text-decoration-none">{{ $tag->tag_name }}</a>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Share -->
                    <div class="mt-5 pt-4 border-top">
                        <h6 class="fw-bold ff-heading mb-3"><i class="bi bi-share me-2 text-primary"></i>Share this article:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn share-btn btn-outline-primary"><i class="bi bi-facebook me-1"></i> Facebook</button>
                            <button class="btn share-btn btn-outline-dark"><i class="bi bi-twitter-x me-1"></i> Twitter</button>
                            <button class="btn share-btn btn-outline-success"><i class="bi bi-whatsapp me-1"></i> WhatsApp</button>
                            <button class="btn share-btn btn-outline-secondary" onclick="navigator.clipboard.writeText(window.location.href)"><i class="bi bi-link-45deg me-1"></i> Copy Link</button>
                        </div>
                    </div>
                </article>

                <!-- Author Box -->
                @if($blog->user)
                <div class="author-box mt-5">
                    <div class="d-flex align-items-center">
                        <div class="author-avatar me-3">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold ff-heading">{{ $blog->user->name ?? 'Admin' }}</h6>
                            <small class="text-on-surface-variant">Healthcare Expert</small>
                            <p class="mb-0 mt-2 text-on-surface-variant small">Author and contributor to our health blog, sharing valuable insights on medical topics.</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Posts -->
                @if($relatedBlogs->isNotEmpty())
                <div class="card-premium mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-link-45deg me-2 text-primary"></i>Related Articles</h5>
                    </div>
                    <div class="card-body px-4 py-3">
                        @foreach($relatedBlogs as $related)
                        <div class="popular-post-item">
                            <img src="{{ $related->post_image ? asset($related->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $related->post_title }}">
                            <div class="ms-3 flex-grow-1">
                                <a href="{{ route('blogs.show', $related->post_slug) }}" class="text-decoration-none text-dark">
                                    <h6 class="mb-1 fw-bold ff-heading">{{ Str::limit($related->post_title, 35) }}</h6>
                                </a>
                                <small class="text-on-surface-variant"><i class="bi bi-calendar3 me-1"></i>{{ $related->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Categories -->
                <div class="card-premium mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-folder me-2 text-primary"></i>Categories</h5>
                    </div>
                    <div class="card-body px-4 py-3">
                        @foreach($categories as $category)
                        <div class="category-item">
                            <a href="{{ route('blogs.index', ['category' => $category->id]) }}" class="text-decoration-none text-on-surface fw-medium">
                                <i class="bi bi-folder2-open me-2 text-primary"></i>{{ $category->category_name }}
                            </a>
                            <span class="badge bg-surface-low text-on-surface-variant">{{ $category->blogs->count() }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="card-premium">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-clock me-2 text-warning"></i>Recent Posts</h5>
                    </div>
                    <div class="card-body px-4 py-3">
                        @foreach($recentBlogs as $recent)
                        <div class="popular-post-item">
                            <img src="{{ $recent->post_image ? asset($recent->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $recent->post_title }}">
                            <div class="ms-3 flex-grow-1">
                                <a href="{{ route('blogs.show', $recent->post_slug) }}" class="text-decoration-none text-dark">
                                    <h6 class="mb-1 fw-bold ff-heading">{{ Str::limit($recent->post_title, 35) }}</h6>
                                </a>
                                <small class="text-on-surface-variant"><i class="bi bi-calendar3 me-1"></i>{{ $recent->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection