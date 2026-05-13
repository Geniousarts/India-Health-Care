@extends('frontend.layouts.master')

@section('title', 'Health Blog - Latest Articles & News')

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
    .blog-card .blog-img {
        width: 100%;
        height: 200px;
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
                        <li class="breadcrumb-item active text-white">Blog</li>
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
                    <div class="card-body">
                        <form action="{{ route('blogs.index') }}" method="GET" class="row g-3">
                            <div class="col-md-8">
                                <input type="text" name="search" class="form-control" placeholder="Search articles..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100 fw-semibold">Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Blog Grid -->
                <div class="row g-4">
                    @forelse($blogs as $blog)
                    <div class="col-md-6">
                        <div class="card-premium blog-card h-100">
                            <img src="{{ $blog->post_image ? asset($blog->post_image) : asset('upload/no_image.jpg') }}" class="blog-img" alt="{{ $blog->post_title }}">
                            <div class="card-body">
                                @if($blog->category)
                                <span class="badge bg-primary mb-2">{{ $blog->category->category_name }}</span>
                                @endif
                                <h5 class="fw-bold ff-heading">{{ $blog->post_title }}</h5>
                                <p class="card-text text-on-surface-variant small">{{ Str::limit(strip_tags($blog->short_descp), 120) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-on-surface-variant"><i class="bi bi-calendar me-1"></i>{{ $blog->created_at->format('M d, Y') }}</small>
                                    <a href="{{ route('blogs.show', $blog->post_slug) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-journal-text display-1 text-muted"></i>
                        <h4 class="mt-3">No articles found</h4>
                        <p class="text-on-surface-variant">Try different search terms or browse categories</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-5">
                    {{ $blogs->links('components.pagination.tailwind') }}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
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

                <!-- Popular Posts -->
                <div class="card-premium mb-4">
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Popular Posts</h5>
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

                <!-- Tags -->
                @if($tags->isNotEmpty())
                <div class="card-premium">
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Popular Tags</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="badge bg-surface-low text-on-surface-variant text-decoration-none">{{ $tag->name }}</a>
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