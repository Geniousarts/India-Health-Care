<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag">
                <i class="bi bi-grid-3x3-gap"></i> Specialties
            </span>

            <h2 class="section-title">
                Browse by <em>Specialty</em>
            </h2>

            <p class="section-subtitle mx-auto">
                Find the right specialist for your healthcare needs
            </p>
        </div>

        <div class="row g-3">
            @forelse($specialties as $specialty)
                <div class="col-6 col-md-4 col-lg-3 col-xl">
                    <a href="{{ route('front.doctors.specialty', $specialty->slug) }}" class="text-decoration-none">

                        <div class="specialty-card fade-up">

                            <div class="spec-icon"
                                style="background:{{ $specialty->bg_color ?? '#E0F2FE' }};color:{{ $specialty->color ?? '#0EA5E9' }}">
                                <i class="{{ $specialty->icon ?? 'bi bi-heart-pulse-fill' }}"></i>
                            </div>

                            <h6>{!! $specialty->name !!}
                                {{ $specialty->doctors_count ? '(' . $specialty->doctors_count . ')' : '' }}</h6>

                            <p>{{ $specialty->short_description }}</p>

                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No specialties found.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
