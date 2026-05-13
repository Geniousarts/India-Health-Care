@extends('frontend.layouts.master')

@section('title', $blog->post_title)
@section('meta_description', Str::limit(strip_tags($blog->long_descp), 160))

@section('style')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 3rem 0;
    }
    .display-hero {
        font-size: clamp(2rem,4vw,3rem);
        font-weight: 800;
    }
    .blog-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--mp-on-surface);
    }
    .blog-content img {
        max-width: 100%;
        border-radius: 0.5rem;
        margin: 1rem 0;
    }
    .blog-content p {
        margin-bottom: 1.5rem;
    }
    .author-box {
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        padding: 1.5rem;
    }
    .author-avatar {
        width: 50px;
        height: 50px;
        background: var(--mp-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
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
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 0.5rem;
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
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="text-white mb-0 display-hero">Health Blog</h1>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}" class="text-white">Blog</a></li>
                        <li class="breadcrumb-item active text-white">{{ Str::limit($blog->post_title, 20) }}</li>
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
                    <img src="{{ $blog->post_image ? asset($blog->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $blog->post_title }}" class="w-100 rounded mb-4" style="max-height: 400px; object-fit: cover;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        @if($blog->category)
                        <span class="badge bg-primary">{{ $blog->category->category_name }}</span>
                        @endif
                        <div>
                            <small class="text-on-surface-variant me-3"><i class="bi bi-calendar me-1"></i>{{ $blog->created_at->format('M d, Y') }}</small>
                        </div>
                    </div>

                    <h2 class="mb-4 fw-bold ff-heading">{{ $blog->post_title }}</h2>

                    <div class="blog-content">
                        {!! $blog->long_descp !!}
                    </div>

                    <!-- Tags -->
                    @if($blog->post_tags)
                    <div class="mt-4">
                        <h6 class="fw-bold ff-heading">Tags:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @php $tagIds = explode(',', $blog->post_tags); @endphp
                            @foreach($tagIds as $tagId)
                            @php $tag = \App\Models\Blogtag::find(trim($tagId)) @endphp
                            @if($tag)
                            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="badge bg-surface-low text-on-surface-variant text-decoration-none">{{ $tag->tag_name }}</a>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Share -->
                    <div class="mt-4 pt-4 border-top">
                        <h6 class="fw-bold ff-heading">Share this article:</h6>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-facebook"></i> Facebook</button>
                            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-twitter-x"></i> Twitter</button>
                            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-whatsapp"></i> WhatsApp</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="navigator.clipboard.writeText(window.location.href)"><i class="bi bi-link-45deg"></i> Copy Link</button>
                        </div>
                    </div>
                </article>

                <!-- Author Box -->
                @if($blog->user)
                <div class="author-box mt-4">
                    <div class="d-flex align-items-center">
                        <div class="author-avatar me-3">
                            <i class="bi bi-person fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $blog->user->name ?? 'Admin' }}</h6>
                            <small class="text-on-surface-variant">Healthcare Expert</small>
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
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Related Articles</h5>
                        @foreach($relatedBlogs as $related)
                        <div class="popular-post-item">
                            <img src="{{ $related->post_image ? asset($related->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $related->post_title }}">
                            <div class="ms-3">
                                <a href="{{ route('blogs.show', $related->post_slug) }}" class="text-decoration-none text-dark">
                                    <h6 class="mb-1 small fw-bold">{{ Str::limit($related->post_title, 40) }}</h6>
                                </a>
                                <small class="text-on-surface-variant">{{ $related->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Categories -->
                <div class="card-premium mb-4">
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Categories</h5>
                        @foreach($categories as $category)
                        <div class="category-item">
                            <a href="{{ route('blogs.index', ['category' => $category->id]) }}" class="text-decoration-none text-on-surface">
                                <span>{{ $category->category_name }}</span>
                            </a>
                            <span class="badge bg-surface-low text-on-surface-variant">{{ $category->blogs->count() }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="card-premium">
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Recent Posts</h5>
                        @foreach($recentBlogs as $recent)
                        <div class="popular-post-item">
                            <img src="{{ $recent->post_image ? asset($recent->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $recent->post_title }}">
                            <div class="ms-3">
                                <a href="{{ route('blogs.show', $recent->post_slug) }}" class="text-decoration-none text-dark">
                                    <h6 class="mb-1 small fw-bold">{{ Str::limit($recent->post_title, 40) }}</h6>
                                </a>
                                <small class="text-on-surface-variant">{{ $recent->created_at->format('M d, Y') }}</small>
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