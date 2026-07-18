<x-front-layout>
    @section('title', 'Medical Specialties — ' . ($template->site_title ?? ''))

    @php
        $colorPalette = [
            ['bg' => '#FEE2E2', 'c' => '#EF4444', 'i' => 'bi bi-heart-pulse-fill'],
            ['bg' => '#DBEAFE', 'c' => '#3B82F6', 'i' => 'bi bi-cpu'],
            ['bg' => '#EDE9FE', 'c' => '#8B5CF6', 'i' => 'bi bi-person-wheelchair'],
            ['bg' => '#FCE7F3', 'c' => '#EC4899', 'i' => 'bi bi-emoji-smile'],
            ['bg' => '#FED7AA', 'c' => '#F97316', 'i' => 'bi bi-hand-index-thumb'],
            ['bg' => '#CCFBF1', 'c' => '#14B8A6', 'i' => 'bi bi-ear'],
            ['bg' => '#FCE4EC', 'c' => '#E91E63', 'i' => 'bi bi-gender-female'],
            ['bg' => '#EDE9FE', 'c' => '#7C3AED', 'i' => 'bi bi-capsule'],
            ['bg' => '#E0F2FE', 'c' => '#0EA5E9', 'i' => 'bi bi-heart'],
            ['bg' => '#D1FAE5', 'c' => '#10B981', 'i' => 'bi bi-eye'],
            ['bg' => '#FEF3C7', 'c' => '#F59E0B', 'i' => 'bi bi-brain'],
            ['bg' => '#E0E7FF', 'c' => '#6366F1', 'i' => 'bi bi-shield-plus'],
            ['bg' => '#DCFCE7', 'c' => '#22C55E', 'i' => 'bi bi-lungs'],
            ['bg' => '#CFFAFE', 'c' => '#06B6D4', 'i' => 'bi bi-wind'],
        ];
    @endphp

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
                    @foreach ($specialties as $index => $specialty)
                        @php
                            $c = $colorPalette[$index % count($colorPalette)];
                        @endphp
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                            <a href="{{ route('front.doctors.index', ['specialty' => $specialty->id]) }}" class="text-decoration-none">
                                <div class="specialty-card fade-up">
                                    <div class="spec-icon" style="background:{{ $c['bg'] }};color:{{ $c['c'] }}">
                                        @if ($specialty->icon)
                                            <img src="{{ asset($specialty->icon) }}" alt="{{ $specialty->name }}" style="width:28px;height:28px;object-fit:contain" />
                                        @else
                                            <i class="{{ $c['i'] }}"></i>
                                        @endif
                                    </div>
                                    <h6>{{ $specialty->name }}</h6>
                                    @if ($specialty->text)
                                        <p>{{ Str::limit($specialty->text, 60) }}</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endforeach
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
