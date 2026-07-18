<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag">
                <i class="bi bi-newspaper"></i> Health Articles
            </span>

            <h2 class="section-title">
                Latest <em>Health Articles</em>
            </h2>

            <p class="section-subtitle mx-auto">
                Stay informed with expert health advice and medical insights
            </p>
        </div>

        <div class="row g-4">
            @forelse($blogs->take(4) as $blog)
                <div class="col-md-6 col-lg-3">
                    <div class="blog-card fade-up">

                        <div class="blog-img">
                            <a href="{{ route('blogs.show', $blog->post_slug) }}">
                                <img src="{{ $blog->post_image ? asset($blog->post_image) : 'https://via.placeholder.com/400x250?text=Blog' }}"
                                    alt="{{ $blog->post_title }}">
                            </a>
                        </div>

                        <div class="blog-body">

                            @if($blog->category)
                                <span class="blog-category">
                                    {{ $blog->category->category_name }}
                                </span>
                            @endif

                            <h5 class="blog-title">
                                <a href="{{ route('blogs.show', $blog->post_slug) }}"
                                    class="text-decoration-none text-dark">
                                    {{ Str::limit($blog->post_title, 60) }}
                                </a>
                            </h5>

                            <p class="blog-excerpt">
                                {{ Str::limit(strip_tags($blog->short_descp), 90) }}
                            </p>

                            <div class="blog-meta">
                                <span>
                                    <i class="bi bi-person"></i>
                                    {{ $blog->user?->name ?? 'Admin' }}
                                </span>

                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    {{ $blog->created_at->format('M d, Y') }}
                                </span>
                            </div>

                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No articles found.</p>
                </div>
            @endforelse
        </div>

        @if($blogs->count() > 4)
            <div class="text-center mt-4 fade-up">
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-custom">
                    View All Articles
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>
</section>
