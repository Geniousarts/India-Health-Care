<x-front-layout>
    @section('title', 'Health Blog — Stay Informed with Expert Health Advice')
    @section('meta_description', 'Read expert health articles, medical insights, and wellness tips from healthcare professionals.')

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">Health Blog</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-newspaper"></i> Health Articles</div>
            <h1 class="hero-title fade-up">Health Blog</h1>
            <p class="hero-subtitle fade-up">Stay informed with expert health advice and medical insights from our specialists</p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2 mb-4" id="blogCategories">
                        <a href="{{ route('blogs.index') }}" class="btn btn-sm rounded-pill px-3 py-1 blog-category-btn {{ !request('category') ? 'active' : '' }}" style="border:1px solid var(--gray-200);font-weight:500;font-size:13px">All</a>
                        @foreach($categories as $cat)
                            <a href="{{ route('blogs.index', ['category' => $cat->id]) }}"
                               class="btn btn-sm rounded-pill px-3 py-1 blog-category-btn {{ request('category') == $cat->id ? 'active' : '' }}"
                               style="border:1px solid var(--gray-200);font-weight:500;font-size:13px">
                                {{ $cat->category_name }}
                            </a>
                        @endforeach
                    </div>

                    <div class="row g-4" id="blogGrid">
                        @forelse($blogs as $blog)
                            <div class="col-md-6 col-lg-6">
                                <div class="blog-card fade-up">
                                    <div class="blog-img">
                                        <a href="{{ route('blogs.show', $blog->post_slug) }}">
                                            <img src="{{ $blog->post_image ? asset($blog->post_image) : 'https://via.placeholder.com/400x250?text=Blog' }}"
                                                 alt="{{ $blog->post_title }}" />
                                        </a>
                                    </div>
                                    <div class="blog-body">
                                        @if($blog->category)
                                            <span class="blog-category">{{ $blog->category->category_name }}</span>
                                        @endif
                                        <h5 class="blog-title">
                                            <a href="{{ route('blogs.show', $blog->post_slug) }}" class="text-decoration-none text-dark">
                                                {{ $blog->post_title }}
                                            </a>
                                        </h5>
                                        <p class="blog-excerpt">{{ Str::limit(strip_tags($blog->short_descp), 120) }}</p>
                                        <div class="blog-meta">
                                            <span><i class="bi bi-person"></i> {{ $blog->user?->name ?? 'Admin' }}</span>
                                            <span><i class="bi bi-calendar3"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <a href="{{ route('blogs.show', $blog->post_slug) }}" class="btn btn-outline-custom btn-sm mt-2">Read More</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-journal-text display-1 text-muted"></i>
                                <h4 class="mt-3 fw-bold">No articles found</h4>
                                <p class="text-muted">Try different search terms or browse categories</p>
                            </div>
                        @endforelse
                    </div>

                    @if($blogs->hasPages())
                        <div class="mt-4">
                            {{ $blogs->links() }}
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="profile-main-card">
                        <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary-custom"></i>Recent Posts</h5>
                        @foreach($recentBlogs as $recent)
                            <div class="d-flex gap-3 mb-3">
                                <div style="width:70px;height:50px;border-radius:8px;overflow:hidden;flex-shrink:0">
                                    <img src="{{ $recent->post_image ? asset($recent->post_image) : 'https://via.placeholder.com/70x50' }}"
                                         style="width:100%;height:100%;object-fit:cover" alt="{{ $recent->post_title }}" />
                                </div>
                                <div>
                                    <a href="{{ route('blogs.show', $recent->post_slug) }}"
                                       style="font-size:14px;font-weight:600;color:var(--dark);text-decoration:none;line-height:1.3">
                                        {{ Str::limit($recent->post_title, 40) }}
                                    </a>
                                    <div style="font-size:12px;color:var(--gray-400)">{{ $recent->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="profile-main-card mt-3">
                        <h5 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary-custom"></i>Categories</h5>
                        @foreach($categories as $cat)
                            <a href="{{ route('blogs.index', ['category' => $cat->id]) }}"
                               style="display:inline-block;padding:4px 14px;border-radius:50px;font-size:12px;font-weight:500;background:var(--primary-light);color:var(--primary);margin:3px;text-decoration:none">
                                {{ $cat->category_name }}
                            </a>
                        @endforeach
                    </div>

                    @if($tags->isNotEmpty())
                        <div class="profile-main-card mt-3">
                            <h5 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary-custom"></i>Popular Tags</h5>
                            @foreach($tags as $tag)
                                <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}"
                                   style="display:inline-block;padding:4px 14px;border-radius:50px;font-size:12px;font-weight:500;background:var(--primary-light);color:var(--primary);margin:3px;text-decoration:none">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @section('script')
        <script>
            // Fade-up animation on scroll
            document.addEventListener('DOMContentLoaded', function () {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, { threshold: 0.1 });

                document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
            });
        </script>
    @stop
</x-front-layout>
