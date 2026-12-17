<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag">
                <i class="bi bi-building"></i> Our Network
            </span>
            <h2 class="section-title">Top <em>Hospitals</em></h2>
            <p class="section-subtitle mx-auto">
                India's largest healthcare network with world-class infrastructure
            </p>
        </div>

        <div class="row g-4">
            @forelse($hospitals->take(3) as $hospital)
                <div class="col-md-6 col-lg-4">
                    <div class="hospital-card fade-up">
                        <div class="hosp-cover">
                            <img src="{{ $hospital->image ? asset($hospital->image) : 'upload/no_image_doctor.png' }}"
                                alt="{{ $hospital->name }}">
                        </div>

                        <div class="hosp-body">
                            <h5 class="hosp-name">
                                {{ $hospital->name }}
                            </h5>

                            <p class="hosp-city">
                                <i class="bi bi-geo-alt-fill"></i>
                                {{ $hospital->address ?: ($hospital->locations()->first()?->name ?? '') }}
                            </p>

                            <div class="hosp-stats">
                                <span>
                                    <i class="bi bi-star-fill text-warning"></i>
                                    {{ number_format($hospital->rating ?? 0, 1) }}
                                </span>

                                <span>
                                    <i class="bi bi-person-badge text-secondary-custom"></i>
                                    {{ $hospital->doctors->count() }}+ Doctors
                                </span>
                            </div>

                            <div class="hosp-badges">
                                @if($hospital->year_established)
                                    <span class="badge bg-primary">
                                        Est. {{ $hospital->year_established }}
                                    </span>
                                @endif

                                @if($hospital->number_of_beds)
                                    <span class="badge bg-primary">
                                        {{ $hospital->number_of_beds }} Beds
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('front.hospitals.show', $hospital->slug) }}"
                                class="btn btn-outline-custom btn-sm w-100 mt-2">
                                View Hospital
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No hospitals found.</p>
                </div>
            @endforelse
        </div>

        @if($hospitals->count() > 3)
            <div class="text-center mt-4 fade-up">
                <a href="{{ route('front.hospitals.index') }}" class="btn btn-outline-custom">
                    View All Hospitals
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>
</section>
