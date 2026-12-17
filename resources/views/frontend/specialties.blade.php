<x-front-layout>

    @section('title', $menu->meta->meta_title ?? 'Medical Specialties — ' . $template->site_title ?? '')
    @section('meta_description', $menu->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template->meta_keywords)

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">Specialties</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-grid-3x3-gap"></i> Medical Specialties</div>
            <h1 class="hero-title fade-up">All Specialties</h1>
            <p class="hero-subtitle fade-up">Browse medical specialties and find the right specialist for your healthcare needs</p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            @if ($specialties->isNotEmpty())
                <div class="row g-4">
                     <x-home.specialty :$specialties />
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-grid-3x3-gap fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">No specialties available</h5>
                </div>
            @endif
        </div>
    </section>
</x-front-layout>
