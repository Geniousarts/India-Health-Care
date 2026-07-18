@extends('frontend.layouts.master')

@section('title', 'Health Blog - Latest Articles & News')

@section('style')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .display-hero {
        font-size: clamp(2rem,4vw,3rem);
        font-weight: 800;
    }
    .blog-card {
        transition: all 0.3s ease;
    }
    .blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,94,184,0.12);
    }
    .blog-card .blog-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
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
    .category-item a {
        transition: color 0.2s;
    }
    .category-item a:hover {
        color: var(--mp-primary);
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
    .tag-badge {
        background: var(--mp-surface-low);
        color: var(--mp-on-surface-variant);
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .tag-badge:hover {
        background: var(--mp-primary);
        color: white;
    }
    .search-btn {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        border: none;
    }
    .search-btn:hover {
        background: linear-gradient(135deg, var(--mp-secondary), var(--mp-primary));
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="text-white mb-2 display-hero"><i class="bi bi-journal-medical me-3"></i>Health Blog</h1>
                <p class="text-white opacity-75 mb-0">Latest articles, health tips, and medical news</p>
            </div>
            <div class="col-md-4 text-md-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white opacity-75"><i class="bi bi-house me-1"></i>Home</a></li>
                        <li class="breadcrumb-item active text-white"><i class="bi bi-journal-text me-1"></i>Blog</li>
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
                <!-- Search Bar -->
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <form action="{{ route('blogs.index') }}" method="GET" class="row g-3">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-surface-low"><i class="bi bi-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search articles..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn search-btn text-white w-100 fw-semibold">
                                    <i class="bi bi-search me-2"></i>Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Blog Grid -->
                <div class="row g-4">
                    @forelse($blogs as $blog)
                    <div class="col-md-6">
                        <div class="card-premium blog-card h-100">
                            <div class="position-relative">
                                <img src="{{ $blog->post_image ? asset($blog->post_image) : asset('upload/no_image.jpg') }}" class="blog-img" alt="{{ $blog->post_title }}">
                                @if($blog->category)
                                <span class="position-absolute top-0 start-0 m-3 badge" style="background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));">
                                    {{ $blog->category->category_name }}
                                </span>
                                @endif
                            </div>
                            <div class="card-body p-4">
                                <h5 class="fw-bold ff-heading mb-2">{{ $blog->post_title }}</h5>
                                <p class="card-text text-on-surface-variant">{{ Str::limit(strip_tags($blog->short_descp), 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <small class="text-on-surface-variant"><i class="bi bi-calendar3 me-1"></i>{{ $blog->created_at->format('M d, Y') }}</small>
                                    <a href="{{ route('blogs.show', $blog->post_slug) }}" class="btn btn-sm btn-outline-primary">Read More <i class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-journal-text display-1 text-muted"></i>
                        <h4 class="mt-3 fw-bold ff-heading">No articles found</h4>
                        <p class="text-on-surface-variant">Try different search terms or browse categories</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($blogs->hasPages())
                <div class="mt-5">
                    {{ $blogs->links('components.pagination.tailwind') }}
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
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

                <!-- Popular Posts -->
                <div class="card-premium mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-fire me-2 text-warning"></i>Popular Posts</h5>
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

                <!-- Tags -->
                @if($tags->isNotEmpty())
                <div class="card-premium">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-tags me-2 text-success"></i>Popular Tags</h5>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="tag-badge text-decoration-none">{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection