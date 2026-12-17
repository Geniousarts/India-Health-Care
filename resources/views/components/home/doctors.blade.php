<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag">
                <i class="bi bi-person-badge"></i> Our Specialists
            </span>
            <h2 class="section-title">Featured <em>Doctors</em></h2>
            <p class="section-subtitle mx-auto">
                Consult with India's top medical specialists across all major specialties
            </p>
        </div>

        <div class="row g-4">
            @foreach ($doctors->take(4) as $doctor)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="doctor-card fade-up">
                        <div class="doc-img-wrap">
                            <img class="w-100" src="{{ $doctor->profile_image ? asset($doctor->profile_image) : 'upload/no_image_doctor.png' }}"
                                alt="{{ $doctor->full_name }}">

                            @if ($doctor->specialties()->first())
                                <div class="doc-specialty-label">
                                    {{ $doctor->specialties()->first()?->name ?? '' }}
                                </div>
                            @endif
                        </div>

                        <div class="doc-body">
                            <h5 class="doc-name">{{ $doctor->full_name }}</h5>

                            <p class="doc-qual">
                                {{ $doctor->educations()->first()?->degree ?? '' }}
                            </p>

                            <div class="doc-meta">
                                <span>
                                    <i class="bi bi-building"></i>
                                    {{ $doctor->hospital->name ?? '' }}
                                </span>
                            </div>

                            <div class="doc-rating">
                                <span class="stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($doctor->rating))
                                            <i class="bi bi-star-fill text-warning"></i>
                                        @elseif($i - $doctor->rating < 1)
                                            <i class="bi bi-star-half text-warning"></i>
                                        @else
                                            <i class="bi bi-star text-warning"></i>
                                        @endif
                                    @endfor
                                </span>

                                <span class="num">{{ number_format($doctor->rating, 1) }}</span>
                            </div>
                        </div>

                        <div class="doc-footer">
                            <div class="doc-fee">
                               {{ MONEY }}{{ number_format($doctor->consultation_price ?? 0) }}
                                <small>+</small>
                            </div>

                            <a href="{{ route('front.doctors.show', $doctor->slug) }}" class="btn btn-sm btn-outline-custom">
                                View Profile
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($doctors->count() > 4)
            <div class="text-center mt-4 fade-up">
                <a href="{{ route('front.doctors.index') }}" class="btn btn-outline-custom">
                    View All Doctors
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>
</section>
