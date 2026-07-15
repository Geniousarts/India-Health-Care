@extends('frontend.layouts.master')

@section('title', 'Find Best Doctors & Hospitals Near You')

@section('style')
<style>
    .hero-section {
        min-height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
        padding: 6rem 0 3rem;
    }
    .hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }
    .hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(0,42,90,0.88) 0%, rgba(0,71,141,0.72) 25%, rgba(0,100,150,0.55) 50%, rgba(0,60,100,0.7) 75%, rgba(0,30,60,0.85) 100%);
    }
    .hero-content {
        position: relative;
        z-index: 1;
    }
    .float-orb-1 {
        position: absolute;
        top: 20%;
        left: 10%;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(0,106,106,0.15) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        animation: float 8s ease-in-out infinite;
    }
    .float-orb-2 {
        position: absolute;
        bottom: 30%;
        right: 5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(60px);
        animation: float 10s ease-in-out infinite reverse;
    }
    .float-orb-3 {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(0,71,141,0.12) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(35px);
        animation: float 6s ease-in-out infinite;
    }
    .display-hero {
        font-size: clamp(2.5rem,6vw,4.5rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }
    .hero-stat {
        background: rgba(255,255,255,0.1);
        padding: 12px 20px;
        border-radius: 12px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.15);
    }
    .appointment-form {
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 0.75rem;
        padding: 1.75rem;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .appointment-form .form-control, 
    .appointment-form .form-select {
        border-color: var(--mp-outline);
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        border-radius: 0.5rem;
        background: var(--mp-surface-low);
    }
    .appointment-form .form-control:focus, 
    .appointment-form .form-select:focus {
        border-color: var(--mp-primary);
        box-shadow: 0 0 0 3px rgba(0,71,141,0.1);
    }
    .appointment-form label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--mp-on-surface-variant);
        margin-bottom: 0.25rem;
    }
    .badge-available {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: white;
        padding: 0.35em 0.65em;
        font-size: 0.7rem;
    }
    .gradient-bg {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-primary-dark));
    }
    @media (max-width: 767.98px) {
        .hero-section {
            min-height: auto;
            padding: 5rem 0 2rem;
        }
        .appointment-form {
            margin: 1rem -0.5rem;
            padding: 1.25rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg">
        <img src="https://images.unsplash.com/photo-1587351021759-3e566b6af7cc?w=1920&q=80" alt="Hospital">
    </div>
    <div class="hero-overlay"></div>
    <div class="float-orb-1"></div>
    <div class="float-orb-2"></div>
    <div class="float-orb-3"></div>

    <div class="hero-content container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill bg-blue bg-opacity-15 text-white small fw-semibold mb-3 reveal" style="backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.2);">
                    <i class="bi bi-patch-check-fill"></i> Leading Precision Healthcare Network
                </span>
                <h1 class="display-hero text-white reveal" style="text-shadow: 0 4px 20px rgba(0,0,0,0.4);">
                    Your Health, Measured with Absolute Precision
                </h1>
                <p class="fs-5 text-white my-4 reveal" style="opacity:0.9;">
                    Connect with <strong class="text-white">{{ $doctorsCount }}+ world-class specialists</strong> and <strong class="text-white">{{ $hospitalsCount }}+ state-of-the-art hospitals</strong> using our advanced diagnostic-first matching system.
                </p>

                <div class="d-flex flex-wrap gap-4 mb-4 reveal">
                    <div class="hero-stat d-flex align-items-center gap-3">
                        <div class="stat-number display-6 fw-bold ff-heading text-white">{{ $doctorsCount }}+</div>
                        <small class="text-white fw-semibold" style="opacity:0.9;">Specialists</small>
                    </div>
                    <div class="hero-stat d-flex align-items-center gap-3">
                        <div class="stat-number display-6 fw-bold ff-heading text-white">{{ $hospitalsCount }}+</div>
                        <small class="text-white fw-semibold" style="opacity:0.9;">Hospitals</small>
                    </div>
                    <div class="hero-stat d-flex align-items-center gap-3">
                        <div class="stat-number display-6 fw-bold ff-heading text-white">{{ $specialtiesCount }}+</div>
                        <small class="text-white fw-semibold" style="opacity:0.9;">Specialties</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 reveal">
                <div class="appointment-form">
                    <div class="d-flex gap-2 mb-3 border-bottom border-secondary border-opacity-25 pb-3">
                        <span class="fw-bold ff-heading text-dark fs-5"><i class="bi bi-search me-2 text-primary"></i>Start Your Search</span>
                    </div>
                    <ul class="nav nav-pills mb-3" id="searchTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="doctor-tab" data-bs-toggle="pill" data-bs-target="#doctor-search" type="button" role="tab">
                                <i class="bi bi-person-check me-1"></i> Find Doctors
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="hospital-tab" data-bs-toggle="pill" data-bs-target="#hospital-search" type="button" role="tab">
                                <i class="bi bi-building me-1"></i> Find Hospitals
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="searchTabContent">
                        <div class="tab-pane fade show active" id="doctor-search" role="tabpanel">
                            <form action="{{ route('front.doctors.index') }}" method="GET" class="row g-3">
                                <div class="col-12">
                                    <label>Search for</label>
                                    <input type="text" name="search" class="form-control" placeholder="Doctor name, specialty...">
                                </div>
                                <div class="col-12">
                                    <label>Specialty</label>
                                    <select name="specialty" class="form-select">
                                        <option value="">All Specialties</option>
                                        @foreach($specialties as $specialty)
                                        <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button type="submit" class="btn btn-primary flex-fill py-3 fw-semibold">
                                        <i class="bi bi-search me-2"></i>Search
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="hospital-search" role="tabpanel">
                            <form action="{{ route('front.hospitals.index') }}" method="GET" class="row g-3">
                                <div class="col-12">
                                    <label>Search for</label>
                                    <input type="text" name="search" class="form-control" placeholder="Hospital name, location...">
                                </div>
                                <div class="col-12">
                                    <label>Location</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-surface-low border-outline"><i class="bi bi-geo-alt text-primary"></i></span>
                                        <input type="text" class="form-control" placeholder="City, ZIP, or area...">
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button type="submit" class="btn btn-primary flex-fill py-3 fw-semibold">
                                        <i class="bi bi-search me-2"></i>Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trusted Stats -->
<section class="bg-surface py-4 border-bottom border-outline border-opacity-25">
    <div class="container">
        <div class="row g-0">
            <div class="col-6 col-md-3 stat-item reveal">
                <div class="stat-number">{{ $doctorsCount }}+</div>
                <div class="stat-label">Vetted Specialists</div>
            </div>
            <div class="col-6 col-md-3 stat-item reveal">
                <div class="stat-number">{{ $hospitalsCount }}+</div>
                <div class="stat-label">Partner Hospitals</div>
            </div>
            <div class="col-6 col-md-3 stat-item reveal">
                <div class="stat-number">{{ $specialtiesCount }}+</div>
                <div class="stat-label">Medical Specialties</div>
            </div>
            <div class="col-6 col-md-3 stat-item reveal">
                <div class="stat-number">99%</div>
                <div class="stat-label">Patient Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- Specialties Section -->
<section class="py-5 overflow-hidden" style="background: linear-gradient(180deg, #fff 0%, #f6faff 100%);">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <small class="text-primary fw-bold text-uppercase tracking-wider">Comprehensive Care</small>
            <h2 class="fw-bold ff-heading mt-2">Medical Specialties</h2>
            <div class="section-divider"></div>
            <p class="text-on-surface-variant mx-auto" style="max-width:560px;">Expert care across a comprehensive range of clinical departments, powered by pioneering research.</p>
        </div>

        <div class="row g-4">
            @foreach($specialties as $specialty)
            <div class="col-6 col-md-4 col-lg-3 reveal">
                <a href="{{ route('front.doctors.index', ['specialty' => $specialty->id]) }}" class="text-decoration-none">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="{{ $specialty->icon ?? 'bi bi-heart-pulse' }}"></i>
                        </div>
                        <h5 class="fw-bold ff-heading" style="color: var(--mp-primary);">{{ $specialty->name }}</h5>
                        <small class="text-on-surface-variant">View Doctors</small>
                    </div>
                </a>
            </div>
            @endforeach

            @if($specialties->isEmpty())
            <div class="col-12 text-center py-4">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="mt-3 text-muted">No specialties available yet.</p>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Featured Hospitals Section -->
<section class="py-5" style="background: linear-gradient(180deg, #f6faff 0%, #e8f4fc 100%);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 reveal">
            <div>
                <span class="badge bg-primary text-white mb-2">Partner Network</span>
                <h2 class="fw-bold ff-heading mt-1">Featured Hospitals</h2>
                <div class="section-divider" style="margin:0.5rem 0 0 0;"></div>
            </div>
            <a href="{{ route('front.hospitals.index') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-3 d-none d-sm-inline-flex">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($featuredHospitals as $hospital)
            <div class="col-md-6 col-lg-4 reveal">
                <div class="card-premium card border h-100">
                    <div class="position-relative">
                        <img src="{{ $hospital->image ? asset($hospital->image) : asset('upload/no_image.jpg') }}" alt="{{ $hospital->name }}" class="card-img-top" style="height:200px;object-fit:cover;">
                        @if($hospital->featured)
                        <span class="position-absolute top-0 start-0 badge bg-danger m-2"><i class="bi bi-activity me-1"></i>Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold ff-heading mb-0">{{ $hospital->name }}</h5>
                                <small class="text-on-surface-variant">{{ $hospital->address ?? 'Address not specified' }}</small>
                            </div>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-star-fill me-1"></i>{{ $hospital->rating }}</span>
                        </div>
                        <div class="d-flex gap-3 small text-on-surface-variant mb-2">
                            @if($hospital->number_of_beds)
                            <span><i class="bi bi-hospital me-1"></i>{{ $hospital->number_of_beds }} Beds</span>
                            @endif
                        </div>
                        <a href="{{ route('front.hospitals.show', $hospital->slug) }}" class="btn btn-primary w-100 btn-sm fw-semibold mt-2">View Details</a>
                    </div>
                </div>
            </div>
            @endforeach

            @if($featuredHospitals->isEmpty())
            <div class="col-12 text-center py-4">
                <i class="bi bi-building display-1 text-muted"></i>
                <p class="mt-3 text-muted">No hospitals available yet.</p>
            </div>
            @endif
        </div>

        <div class="text-center mt-3 d-sm-none">
            <a href="{{ route('front.hospitals.index') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-4">View All Hospitals <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<!-- Top Doctors Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <small class="text-primary fw-bold text-uppercase">Our Team</small>
            <h2 class="fw-bold ff-heading mt-2">Renowned Specialists</h2>
            <div class="section-divider"></div>
            <p class="text-on-surface-variant mx-auto" style="max-width:560px;">Meet our board-certified medical professionals with decades of combined experience.</p>
        </div>

        <div class="row g-4">
            @foreach($featuredDoctors as $doctor)
            <div class="col-6 col-lg-3 reveal">
                <div class="card-premium card border h-100">
                    <div class="position-relative">
                        <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}" class="card-img-top" style="height:280px;object-fit:cover;">
                        @if($doctor->featured)
                        <span class="position-absolute top-0 start-0 badge-available m-2"><i class="bi bi-check-circle me-1"></i>Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h5 class="fw-bold ff-heading mb-0">{{ $doctor->full_name }}</h5>
                            <span class="small fw-bold"><i class="bi bi-star-fill text-warning me-1"></i>{{ $doctor->rating }}</span>
                        </div>
                        @if($doctor->specialty_ids)
                        <small class="text-primary fw-semibold">
                            @foreach(array_slice($doctor->specialty_ids, 0, 2) as $specialtyId)
                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                            @if($specialty){{ $specialty->name }}@endif
                            @if(!$loop->last), @endif
                            @endforeach
                        </small>
                        @endif
                        @if($doctor->hospital)
                        <p class="small text-on-surface-variant mt-2 mb-0">{{ $doctor->hospital->name }}</p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            @if($doctor->consultation_price)
                            <span class="text-success fw-bold">${{ $doctor->consultation_price }}</span>
                            @endif
                            <a href="{{ route('front.doctors.show', $doctor->slug) }}" class="btn btn-sm btn-primary">Book</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            @if($featuredDoctors->isEmpty())
            <div class="col-12 text-center py-4">
                <i class="bi bi-person display-1 text-muted"></i>
                <p class="mt-3 text-muted">No doctors available yet.</p>
            </div>
            @endif
        </div>

        <div class="text-center mt-4 reveal">
            <a href="{{ route('front.doctors.index') }}" class="btn btn-outline-primary fw-semibold rounded-pill px-4">View All Doctors <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- Healthcare Services -->
<section class="py-5 bg-surface-low">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <small class="text-primary fw-bold text-uppercase">What We Offer</small>
            <h2 class="fw-bold ff-heading mt-2">Comprehensive Care Services</h2>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card-premium card border p-4 h-100 text-center">
                    <div class="mx-auto bg-gradient d-flex align-items-center justify-content-center rounded-3 mb-3 gradient-bg" style="width:72px;height:72px;">
                        <i class="bi bi-robot text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold ff-heading">Advanced Diagnostics</h5>
                    <p class="small text-on-surface-variant">AI-assisted precision laboratory testing and imaging for faster, accurate results.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card-premium card border p-4 h-100 text-center">
                    <div class="mx-auto bg-gradient d-flex align-items-center justify-content-center rounded-3 mb-3 gradient-bg" style="width:72px;height:72px;">
                        <i class="bi bi-heart-pulse text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold ff-heading">Surgical Excellence</h5>
                    <p class="small text-on-surface-variant">Robotic-assisted and minimally invasive procedures by elite surgical teams.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card-premium card border p-4 h-100 text-center">
                    <div class="mx-auto bg-gradient d-flex align-items-center justify-content-center rounded-3 mb-3 gradient-bg-secondary" style="width:72px;height:72px;">
                        <i class="bi bi-chat-dots text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold ff-heading">Mental Wellness</h5>
                    <p class="small text-on-surface-variant">Holistic psychiatric care and therapeutic support in a confidential environment.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card-premium card border p-4 h-100 text-center">
                    <div class="mx-auto bg-gradient d-flex align-items-center justify-content-center rounded-3 mb-3 gradient-bg-secondary" style="width:72px;height:72px;">
                        <i class="bi bi-house-heart text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold ff-heading">Telehealth & Home Care</h5>
                    <p class="small text-on-surface-variant">Virtual consultations and nursing care delivered to your home.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Emergency Support Banner -->
<section class="gradient-bg py-4 reveal">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 d-flex align-items-center gap-3 text-white">
                <div class="bg-white bg-opacity-20 rounded-2xl d-flex align-items-center justify-content-center flex-shrink-0" style="width:72px;height:72px;">
                    <i class="bi bi-activity fs-1"></i>
                </div>
                <div>
                    <h3 class="fw-bold ff-heading mb-1">24/7 Emergency Support</h3>
                    <p class="mb-0 small opacity-75">Trauma center and emergency ambulances standing by. Immediate response for critical cases.</p>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <div class="text-white me-3">
                        <small class="opacity-75 text-uppercase fw-bold">Hotline</small>
                        <div class="fw-bold ff-heading fs-4">1-800-PRECISE</div>
                    </div>
                    <button class="btn btn-light text-primary fw-bold px-4 rounded-3">Call Now</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Appointment Process Timeline -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <small class="text-primary fw-bold text-uppercase">How It Works</small>
            <h2 class="fw-bold ff-heading mt-2">Seamless Care Journey</h2>
            <div class="section-divider"></div>
            <p class="text-on-surface-variant mx-auto" style="max-width:560px;">Three simple steps to world-class medical attention.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-connector"></div>
                    <h5 class="fw-bold ff-heading">Find Specialist</h5>
                    <p class="small text-on-surface-variant">Browse through our directory of globally recognized doctors across all specialties.</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-connector"></div>
                    <h5 class="fw-bold ff-heading">Instant Booking</h5>
                    <p class="small text-on-surface-variant">Schedule your visit or virtual consultation in seconds with instant confirmation.</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="process-step">
                    <div class="step-number">3</div>
                    <h5 class="fw-bold ff-heading">Visit & Recover</h5>
                    <p class="small text-on-surface-variant">Receive personalized care with dedicated post-treatment support and follow-up.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Articles -->
@if($recentBlogs->isNotEmpty())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 reveal">
            <div>
                <small class="text-primary fw-bold text-uppercase">Health Insights</small>
                <h2 class="fw-bold ff-heading mt-1">Latest Articles</h2>
            </div>
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-3 d-none d-sm-inline-flex">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($recentBlogs as $blog)
            <div class="col-md-4 reveal">
                <div class="card-premium card border h-100">
                    <img src="{{ $blog->post_image ? asset($blog->post_image) : asset('upload/no_image.jpg') }}" alt="{{ $blog->post_title }}" class="card-img-top" style="height:200px;object-fit:cover;">
                    <div class="card-body">
                        @if($blog->category)
                        <span class="badge bg-secondary bg-opacity-10 text-secondary mb-2">{{ $blog->category->category_name }}</span>
                        @endif
                        <h5 class="fw-bold ff-heading">{{ $blog->post_title }}</h5>
                        <p class="small text-on-surface-variant">{{ Str::limit(strip_tags($blog->short_descp), 80) }}</p>
                        <a href="{{ route('blogs.show', $blog->post_slug) }}" class="text-primary fw-semibold small text-decoration-none">Read More <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-3 d-sm-none reveal">
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-4">View All Articles <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>
@endif

<!-- Insurance Partners -->
<section class="py-4 bg-surface-low border-top border-bottom border-outline border-opacity-25 overflow-hidden">
    <div class="container">
        <p class="text-center small fw-bold text-uppercase text-on-surface-variant tracking-wider mb-3 reveal">Trusted By Leading Insurers</p>
        <div class="d-flex justify-content-center gap-5 flex-wrap">
            <span class="insurance-logo fs-3 fw-bold ff-heading">AetnaCare</span>
            <span class="insurance-logo fs-3 fw-bold ff-heading">GlobalBlue</span>
            <span class="insurance-logo fs-3 fw-bold ff-heading">ShieldMed</span>
            <span class="insurance-logo fs-3 fw-bold ff-heading">UnityHealth</span>
            <span class="insurance-logo fs-3 fw-bold ff-heading">MetraLife</span>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="gradient-bg py-5">
    <div class="container text-center text-white">
        <h2 class="mb-3 fw-bold ff-heading">Ready to Book Your Appointment?</h2>
        <p class="mb-4 opacity-75">Find the best doctors and book your appointment today.</p>
        <a href="{{ route('front.doctors.index') }}" class="btn btn-light btn-lg fw-semibold rounded-pill px-4">Find a Doctor <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection

@section('script')
<script>
    // Activate reveal animations on scroll
    function reveal() {
        var reveals = document.querySelectorAll('.reveal');
        for (var i = 0; i < reveals.length; i++) {
            var windowHeight = window.innerHeight;
            var elementTop = reveals[i].getBoundingClientRect().top;
            var elementVisible = 150;
            if (elementTop < windowHeight - elementVisible) {
                reveals[i].classList.add('active');
            }
        }
    }
    window.addEventListener('scroll', reveal);
    reveal();
</script>
@endsection