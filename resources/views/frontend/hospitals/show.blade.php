<x-front-layout>
    @section('title', $hospital->name . ' — ' . ($template->site_title ?? ''))

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('front.hospitals.index') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Hospitals</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">{{ $hospital->name }}</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-building"></i> Hospital Profile</div>
            <h1 class="hero-title fade-up">{{ $hospital->name }}</h1>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    @if ($hospital->short_description || $hospital->text)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-info-circle me-2 text-primary-custom"></i>About {{ $hospital->name }}</h4>
                            <p class="mb-0" style="font-size:14px;color:var(--gray-600);line-height:1.8">
                                {{ $hospital->short_description ?: Str::limit(strip_tags($hospital->text), 500) }}
                            </p>
                        </div>
                    @endif

                    @if ($specialties->isNotEmpty())
                        <div class="profile-main-card">
                            <h4><i class="bi bi-grid-3x3-gap me-2 text-primary-custom"></i>Departments &amp; Specialties</h4>
                            <div class="d-flex flex-wrap">
                                @foreach ($specialties as $specialty)
                                    <span class="spec-tag">{{ $specialty->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($facilities->isNotEmpty())
                        <div class="profile-main-card">
                            <h4><i class="bi bi-building-gear me-2 text-primary-custom"></i>Facilities</h4>
                            <div class="row g-2">
                                @foreach ($facilities as $facility)
                                    <div class="col-6 col-md-4">
                                        <div class="p-2 px-3 rounded-3" style="background:var(--gray-100);font-size:13px;font-weight:500">
                                            <i class="bi bi-check2 text-success me-1"></i>{{ $facility->name }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($doctors->isNotEmpty())
                        <div class="profile-main-card">
                            <h4><i class="bi bi-person-badge me-2 text-primary-custom"></i>Our Doctors ({{ $doctors->count() }})</h4>
                            <div class="row g-3">
                                @foreach ($doctors as $doctor)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="doctor-card">
                                            <div class="doc-img-wrap">
                                                <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : 'https://via.placeholder.com/300x200?text=Doctor' }}" alt="{{ $doctor->full_name }}" />
                                                <div class="doc-specialty-label">
                                                    {{ $doctor->specialties()->first()?->name ?? '' }}
                                                </div>
                                            </div>
                                            <div class="doc-body">
                                                <h5 class="doc-name">{{ $doctor->full_name }}</h5>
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
                                                <a href="{{ route('front.doctors.show', $doctor->slug) }}" class="btn btn-outline-custom btn-sm w-100">View Profile</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($hospital->text)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-file-text me-2 text-primary-custom"></i>Full Details</h4>
                            <div style="font-size:14px;color:var(--gray-600);line-height:1.8">
                                {!! $hospital->text !!}
                            </div>
                        </div>
                    @endif

                    @if ($hospital->address)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-geo-alt me-2 text-primary-custom"></i>Location</h4>
                            <p class="text-muted">{{ $hospital->address }}</p>
                            <div style="height:250px;background:var(--gray-200);border-radius:14px;display:flex;align-items:center;justify-content:center;color:var(--gray-400)">
                                <i class="bi bi-map fs-1 me-2"></i> Map View
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="profile-sidebar">
                        <div class="text-center mb-3">
                            <img src="{{ $hospital->logo ? asset($hospital->logo) : 'https://via.placeholder.com/60?text=H' }}" alt="{{ $hospital->name }}" style="height:60px;margin-bottom:8px" />
                            <h5 class="fw-bold">{{ $hospital->name }}</h5>
                            @if ($hospital->address)
                                <p class="text-muted small"><i class="bi bi-geo-alt"></i> {{ $hospital->address }}</p>
                            @endif
                            <div>
                                @if ($hospital->number_of_beds)
                                    <span class="badge bg-primary">{{ $hospital->number_of_beds }} Beds</span>
                                @endif
                                @if ($hospital->year_established)
                                    <span class="badge bg-primary">Est. {{ $hospital->year_established }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-label"><i class="bi bi-star text-warning me-1"></i>Rating</div>
                        <div class="sidebar-text">
                            <span class="stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= floor($hospital->rating))
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @elseif($i - $hospital->rating < 1)
                                        <i class="bi bi-star-half text-warning"></i>
                                    @else
                                        <i class="bi bi-star text-warning"></i>
                                    @endif
                                @endfor
                            </span>
                            {{ number_format($hospital->rating, 1) }}/5
                        </div>
                        <div class="sidebar-label"><i class="bi bi-person-badge me-1 text-primary-custom"></i>Doctors</div>
                        <div class="sidebar-text">{{ $doctors->count() }}+ Specialists</div>
                        <div class="sidebar-label"><i class="bi bi-grid-3x3-gap me-1 text-primary-custom"></i>Departments</div>
                        <div class="sidebar-text">{{ $specialties->count() }} Departments</div>
                        @if ($hospital->phone)
                            <div class="sidebar-label"><i class="bi bi-telephone me-1 text-primary-custom"></i>Phone</div>
                            <div class="sidebar-text">{{ $hospital->phone }}</div>
                        @endif
                        @if ($hospital->email)
                            <div class="sidebar-label"><i class="bi bi-envelope me-1 text-primary-custom"></i>Email</div>
                            <div class="sidebar-text">{{ $hospital->email }}</div>
                        @endif
                    </div>
                    <div class="profile-main-card mt-3">
                        <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check me-2 text-primary-custom"></i>Book Appointment</h5>
                        <p class="small text-muted mb-3">Schedule a consultation with doctors at this hospital</p>
                        <a href="{{ $doctors->isNotEmpty() ? route('appointments.create', $doctors->first()->slug) : '#' }}" class="btn btn-primary-custom w-100 justify-content-center">
                            <i class="bi bi-calendar-check"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-front-layout>
