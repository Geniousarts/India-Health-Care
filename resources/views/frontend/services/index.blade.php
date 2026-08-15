<x-front-layout>
    @section('title', 'Services — ' . (($template->site_title ?? ''))

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">Services</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-gear"></i> Healthcare Services</div>
            <h1 class="hero-title fade-up">Our Services</h1>
            <p class="hero-subtitle fade-up">Comprehensive healthcare services tailored to your needs</p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            @if ($services->isNotEmpty())
                <div class="row g-4">
                    @foreach ($services as $service)
                        <div class="col-md-6 col-lg-4">
                            <div class="profile-main-card h-100">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="contact-icon" style="background:var(--primary-light);color:var(--primary);width:50px;height:50px">
                                        <i class="bi bi-check2-circle fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0">{{ $service->name }}</h5>
                                </div>
                                @if ($service->text)
                                    <p class="text-muted small mb-0">{{ Str::limit($service->text, 200) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-gear fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">No services available</h5>
                </div>
            @endif
        </div>
    </section>
</x-front-layout>
