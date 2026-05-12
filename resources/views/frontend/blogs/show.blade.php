@extends('frontend.layouts.master')

@section('title', $blog->post_title)
@section('meta_description', Str::limit(strip_tags($blog->long_descp), 160))

@section('content')
<!-- Page Header -->
<section class="bg-primary py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="text-white mb-0">Health Blog</h1>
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
                            <small class="text-muted me-3"><i class="bi bi-calendar me-1"></i>{{ $blog->created_at->format('M d, Y') }}</small>
                        </div>
                    </div>

                    <h2 class="mb-4">{{ $blog->post_title }}</h2>

                    <div class="blog-content">
                        {!! $blog->long_descp !!}
                    </div>

                    <!-- Tags -->
                    @if($blog->post_tags)
                    <div class="mt-4">
                        <h6>Tags:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @php $tagIds = explode(',', $blog->post_tags); @endphp
                            @foreach($tagIds as $tagId)
                            @php $tag = \App\Models\Blogtag::find(trim($tagId)) @endphp
                            @if($tag)
                            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="badge bg-light text-dark text-decoration-none">{{ $tag->tag_name }}</a>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Share -->
                    <div class="mt-4 pt-4 border-top">
                        <h6>Share this article:</h6>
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
                <div class="card mt-4">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $blog->user->name ?? 'Admin' }}</h6>
                            <small class="text-muted">Healthcare Expert</small>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Posts -->
                @if($relatedBlogs->isNotEmpty())
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3">Related Articles</h5>
                        @foreach($relatedBlogs as $related)
                        <div class="d-flex mb-3">
                            <img src="{{ $related->post_image ? asset($related->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $related->post_title }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <a href="{{ route('blogs.show', $related->post_slug) }}" class="text-decoration-none text-dark">
                                    <h6 class="mb-1 small">{{ Str::limit($related->post_title, 40) }}</h6>
                                </a>
                                <small class="text-muted">{{ $related->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Categories -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3">Categories</h5>
                        <ul class="list-unstyled">
                            @foreach($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('blogs.index', ['category' => $category->id]) }}" class="text-decoration-none d-flex justify-content-between align-items-center">
                                    <span>{{ $category->category_name }}</span>
                                    <span class="badge bg-light text-dark">{{ $category->blogs->count() }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Recent Posts</h5>
                        @foreach($recentBlogs as $recent)
                        <div class="d-flex mb-3">
                            <img src="{{ $recent->post_image ? asset($recent->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $recent->post_title }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <a href="{{ route('blogs.show', $recent->post_slug) }}" class="text-decoration-none text-dark">
                                    <h6 class="mb-1 small">{{ Str::limit($recent->post_title, 40) }}</h6>
                                </a>
                                <small class="text-muted">{{ $recent->created_at->format('M d, Y') }}</small>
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