@extends('frontend.layouts.master')

@section('title', 'Find Best Doctors & Hospitals Near You')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-4">Find Your Perfect Doctor</h1>
                <p class="lead mb-4">Connect with top-rated doctors and hospitals. Book appointments instantly and get quality healthcare.</p>

                <!-- Search Box -->
                <div class="search-box">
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
                        <!-- Doctor Search -->
                        <div class="tab-pane fade show active" id="doctor-search" role="tabpanel">
                            <form action="{{ route('doctors.index') }}" method="GET" class="row g-3">
                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Search doctor name, specialty...">
                                </div>
                                <div class="col-md-4">
                                    <select name="specialty" class="form-select form-select-lg">
                                        <option value="">All Specialties</option>
                                        @foreach($specialties as $specialty)
                                        <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-search"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                        <!-- Hospital Search -->
                        <div class="tab-pane fade" id="hospital-search" role="tabpanel">
                            <form action="{{ route('hospitals.index') }}" method="GET" class="row g-3">
                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Search hospital name, location...">
                                </div>
                                <div class="col-md-4">
                                    <select name="location" class="form-select form-select-lg">
                                        <option value="">Select Location</option>
                                        @foreach($locations as $location)
                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        <i class="bi bi-search"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" alt="Doctor" class="img-fluid" style="max-width: 300px;">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-6 col-md-3 mb-3">
                <div class="stat-number">{{ $hospitalsCount }}</div>
                <p class="text-muted mb-0">Hospitals</p>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="stat-number">{{ $doctorsCount }}</div>
                <p class="text-muted mb-0">Verified Doctors</p>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="stat-number">{{ $specialtiesCount }}</div>
                <p class="text-muted mb-0">Specialties</p>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="stat-number">50K+</div>
                <p class="text-muted mb-0">Happy Patients</p>
            </div>
        </div>
    </div>
</section>

<!-- Specialties Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Browse by Specialty</h2>
            <p class="section-subtitle">Find the right specialist for your health needs</p>
        </div>

        <div class="row g-4">
            @foreach($specialties as $specialty)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('doctors.index', ['specialty' => $specialty->id]) }}" class="text-decoration-none">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="{{ $specialty->icon ?? 'bi bi-heart-pulse' }}"></i>
                        </div>
                        <h5 class="mb-1">{{ $specialty->name }}</h5>
                        <small class="text-muted">View Doctors</small>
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
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="section-title mb-0">Featured Hospitals</h2>
                <p class="text-muted mb-0">Top rated healthcare facilities</p>
            </div>
            <a href="{{ route('hospitals.index') }}" class="btn btn-outline-primary">View All <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @foreach($featuredHospitals as $hospital)
            <div class="col-md-6 col-lg-4">
                <div class="card hospital-card h-100">
                    <img src="{{ $hospital->image ? asset($hospital->image) : asset('upload/no_image.jpg') }}" class="hospital-img" alt="{{ $hospital->name }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $hospital->name }}</h5>
                            @if($hospital->featured)
                            <span class="badge bg-warning">Featured</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $hospital->address ?? 'Address not specified' }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $hospital->rating ? '-fill' : '' }}"></i>
                                @endfor
                                <span class="text-muted small">({{ $hospital->rating }})</span>
                            </div>
                            @if($hospital->number_of_beds)
                            <small class="text-muted"><i class="bi bi-hospital me-1"></i>{{ $hospital->number_of_beds }} Beds</small>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('hospitals.show', $hospital->slug) }}" class="btn btn-outline-primary w-100">View Details</a>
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
    </div>
</section>

<!-- Featured Doctors Section -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="section-title mb-0">Top Doctors</h2>
                <p class="text-muted mb-0">Experienced healthcare professionals</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-primary">View All <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @foreach($featuredDoctors as $doctor)
            <div class="col-md-6 col-lg-3">
                <div class="card doctor-card h-100">
                    <div class="position-relative">
                        <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" class="doctor-img" alt="{{ $doctor->full_name }}">
                        @if($doctor->featured)
                        <span class="position-absolute top-0 start-0 bg-warning text-dark px-2 py-1 small fw-bold m-2 rounded">Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $doctor->full_name }}</h5>
                        @if($doctor->specialty_ids)
                        <p class="text-primary small mb-2">
                            @foreach(array_slice($doctor->specialty_ids, 0, 2) as $specialtyId)
                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                            @if($specialty){{ $specialty->name }}@endif
                            @if(!$loop->last), @endif
                            @endforeach
                        </p>
                        @endif
                        @if($doctor->hospital)
                        <p class="text-muted small mb-2">
                            <i class="bi bi-building me-1"></i>{{ $doctor->hospital->name }}
                        </p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $doctor->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                @endfor
                                <span class="text-muted small">({{ $doctor->rating }})</span>
                            </div>
                            @if($doctor->consultation_price)
                            <span class="text-success fw-bold">${{ $doctor->consultation_price }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-primary w-100">Book Appointment</a>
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
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Choose Us</h2>
            <p class="section-subtitle">We provide the best healthcare experience</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Verified Doctors</h4>
                    <p class="text-muted">All doctors are verified and credentialed for your safety and peace of mind.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h4>Quick Appointment</h4>
                    <p class="text-muted">Book appointments instantly with real-time availability updates.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h4>24/7 Support</h4>
                    <p class="text-muted">Our support team is available round the clock to assist you.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Articles Section -->
@if($recentBlogs->isNotEmpty())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="section-title mb-0">Latest Health Articles</h2>
                <p class="text-muted mb-0">Stay informed with our expert health tips</p>
            </div>
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary">View All <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @foreach($recentBlogs as $blog)
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="{{ $blog->post_image ? asset($blog->post_image) : asset('upload/no_image.jpg') }}" class="card-img-top" alt="{{ $blog->post_title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        @if($blog->category)
                        <span class="badge bg-primary mb-2">{{ $blog->category->category_name }}</span>
                        @endif
                        <h5 class="card-title">{{ $blog->post_title }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit(strip_tags($blog->short_descp), 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('blogs.show', $blog->post_slug) }}" class="btn btn-outline-primary w-100">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container text-center text-white">
        <h2 class="mb-3">Ready to Book Your Appointment?</h2>
        <p class="mb-4">Find the best doctors and book your appointment today.</p>
        <a href="{{ route('doctors.index') }}" class="btn btn-light btn-lg">Find a Doctor</a>
    </div>
</section>
@endsection
