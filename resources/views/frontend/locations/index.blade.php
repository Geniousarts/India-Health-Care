<x-front-layout>
    @section('title', 'Locations — ' . (($template->site_title ?? ''))

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">Locations</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-geo-alt"></i> Our Presence</div>
            <h1 class="hero-title fade-up">Our Locations</h1>
            <p class="hero-subtitle fade-up">Find healthcare facilities near you across India</p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            @if ($locations->isNotEmpty())
                <div class="row g-4">
                    @foreach ($locations as $location)
                        <div class="col-md-4 col-lg-3">
                            <div class="profile-main-card text-center h-100">
                                <div class="contact-icon mx-auto mb-3" style="background:var(--secondary-light);color:var(--secondary);width:60px;height:60px">
                                    <i class="bi bi-geo-alt-fill fs-3"></i>
                                </div>
                                <h5 class="fw-bold">{{ $location->name }}</h5>
                                @if ($location->text)
                                    <p class="text-muted small mb-0">{{ Str::limit($location->text, 100) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-geo-alt fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">No locations available</h5>
                </div>
            @endif
        </div>
    </section>
</x-front-layout>
