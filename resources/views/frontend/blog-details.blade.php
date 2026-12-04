<x-front-layout>
    @section('title', filled($blog->meta?->meta_title)
    ? $blog->meta->meta_title
    : $blog->post_title . ' — ' . $template->site_title)
    @section('meta_description', $blog->meta_description ? $blog->meta_description : $template->meta_description)
    @section('meta_keywords', $blog->meta_keywords ? $blog->meta_keywords : $template->meta_keywords)

    @section('style')
    <style>
        .tags{display:inline-block;padding:4px 14px;border-radius:50px;font-size:12px;font-weight:500;background:var(--primary-light);color:var(--primary);margin:3px;text-decoration:none}
    </style>
    @stop
    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Blog</a>
                    </li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">
                        {{ $blog->category?->category_name ?? 'Article' }}</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-newspaper"></i>
                <span>{{ $blog->category?->category_name ?? 'Health Article' }}</span></div>
            <h1 class="hero-title fade-up">{{ $blog->post_title }}</h1>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="profile-main-card">
                        @if ($blog->post_image)
                            <div class="mb-4">
                                <img src="{{ asset($blog->post_image) }}" alt="{{ $blog->post_title }}"
                                    style="width:100%;border-radius:14px;max-height:400px;object-fit:cover" />
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-3 mb-3 small text-muted">
                            <span><i class="bi bi-person"></i> {{ $blog->user?->name ?? 'Admin' }}</span>
                            <span><i class="bi bi-calendar3"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                            @if ($blog->category)
                                <span><i class="bi bi-tag"></i> {{ $blog->category->category_name }}</span>
                            @endif
                            <span><i class="bi bi-eye"></i> {{ $blog->views ?? 0 }} views</span>
                        </div>

                        <h3 class="fw-bold mb-3">{{ $blog->post_title }}</h3>

                        <div class="blog-content" style="font-size:1.05rem;line-height:1.8;color:var(--gray-600)">
                            {!! $blog->long_descp !!}
                        </div>

                        @if ($blog->post_tags)
                            @php $tagModels = $blog->tags($blog->post_tags); @endphp
                            @if ($tagModels->isNotEmpty())
                                <div class="mt-5 pt-4 border-top">
                                    <h6 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary-custom"></i>Tags:
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($tagModels as $tag)
                                            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}"
                                                style="display:inline-block;padding:4px 14px;border-radius:50px;font-size:12px;font-weight:500;background:var(--primary-light);color:var(--primary);text-decoration:none">
                                                {{ $tag->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif

                        <div class="mt-5 pt-4 border-top">
                            <h6 class="fw-bold mb-3"><i class="bi bi-share me-2 text-primary-custom"></i>Share this
                                article:</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                    target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3"><i
                                        class="bi bi-facebook me-1"></i> Facebook</a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->post_title) }}&url={{ urlencode(request()->url()) }}"
                                    target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3"><i
                                        class="bi bi-twitter-x me-1"></i> Twitter</a>
                                <a href="https://wa.me/?text={{ urlencode($blog->post_title . ' ' . request()->url()) }}"
                                    target="_blank" class="btn btn-outline-success btn-sm rounded-pill px-3"><i
                                        class="bi bi-whatsapp me-1"></i> WhatsApp</a>
                                <button class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                                    onclick="navigator.clipboard.writeText(window.location.href).then(() => { this.innerHTML='<i class=\"bi bi-check-lg\"></i> Copied'; setTimeout(() => { this.innerHTML='<i class=\"bi bi-link-45deg me-1\"></i> Copy Link'; }, 2000); })"><i
                                        class="bi bi-link-45deg me-1"></i> Copy Link</button>
                            </div>
                        </div>
                    </div>

                    @if ($blog->user)
                        <div class="profile-main-card mt-3">
                            <div class="d-flex align-items-center">
                                <div style="width:60px;height:60px;background:linear-gradient(135deg,var(--primary),#006b3e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:1.5rem;flex-shrink:0"
                                    class="me-3">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $blog->user->name ?? 'Admin' }}</h6>
                                    <small class="text-muted">Healthcare Expert</small>
                                    <p class="mb-0 mt-2 small text-muted">Author and contributor to our health blog,
                                        sharing valuable insights on medical topics.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="profile-main-card mt-3">
                        <h4 class="fw-bold mb-3"><i class="bi bi-chat-dots me-2 text-primary-custom"></i>Leave a Comment
                        </h4>
                        <form>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Your Name *" />
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Your Email *" />
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="4" placeholder="Your Comment..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom">Post Comment <i
                                    class="bi bi-send"></i></button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    @if ($relatedBlogs->isNotEmpty())
                        <div class="profile-main-card">
                            <h5 class="fw-bold mb-3"><i class="bi bi-link-45deg me-2 text-primary-custom"></i>Related
                                Articles</h5>
                            @foreach ($relatedBlogs as $related)
                                <div class="d-flex gap-3 mb-3">
                                    <div style="width:70px;height:50px;border-radius:8px;overflow:hidden;flex-shrink:0">
                                        <img src="{{ $related->post_image ? asset($related->post_image) : 'https://via.placeholder.com/70x50' }}"
                                            style="width:100%;height:100%;object-fit:cover"
                                            alt="{{ $related->post_title }}" />
                                    </div>
                                    <div>
                                        <a href="{{ route('blogs.show', $related->post_slug) }}"
                                            style="font-size:14px;font-weight:600;color:var(--dark);text-decoration:none;line-height:1.3">
                                            {{ Str::limit($related->post_title, 40) }}
                                        </a>
                                        <div style="font-size:12px;color:var(--gray-400)">
                                            {{ $related->created_at->format('M d, Y') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="profile-main-card mt-3">
                        <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary-custom"></i>Recent
                            Posts</h5>
                        @foreach ($recentBlogs as $recent)
                            <div class="d-flex gap-3 mb-3">
                                <div style="width:70px;height:50px;border-radius:8px;overflow:hidden;flex-shrink:0">
                                    <img src="{{ $recent->post_image ? asset($recent->post_image) : 'https://via.placeholder.com/70x50' }}"
                                        style="width:100%;height:100%;object-fit:cover"
                                        alt="{{ $recent->post_title }}" />
                                </div>
                                <div>
                                    <a href="{{ route('blogs.show', $recent->post_slug) }}"
                                        style="font-size:14px;font-weight:600;color:var(--dark);text-decoration:none;line-height:1.3">
                                        {{ Str::limit($recent->post_title, 40) }}
                                    </a>
                                    <div style="font-size:12px;color:var(--gray-400)">
                                        {{ $recent->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="profile-main-card mt-3">
                        <h5 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary-custom"></i>Categories</h5>
                        @foreach ($categories as $cat)
                            <a href="{{ route('blogs.index', ['category' => $cat->id]) }}"
                                class="tags">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .blog-content img {
            max-width: 100%;
            border-radius: 0.5rem;
            margin: 1.5rem 0;
        }

        .blog-content p {
            margin-bottom: 1.5rem;
        }

        .blog-content h2,
        .blog-content h3,
        .blog-content h4,
        .blog-content h5 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .blog-content ul,
        .blog-content ol {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }

        .blog-content li {
            margin-bottom: 0.5rem;
        }

        .blog-content blockquote {
            border-left: 4px solid var(--primary);
            padding-left: 1rem;
            margin: 1.5rem 0;
            color: var(--gray-500);
            font-style: italic;
        }
    </style>

    @section('script')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, {
                    threshold: 0.1
                });
                document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
            });
        </script>
    @stop
</x-front-layout>
