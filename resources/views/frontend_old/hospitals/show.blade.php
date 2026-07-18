@extends('frontend.layouts.master')

@section('title', $hospital->name . ' - Hospital Details')

@section('style')
<style>
    .hospital-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .hospital-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hospital-logo {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    }
    .quick-info-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        padding: 1.25rem;
        text-align: center;
    }
    .quick-info-icon {
        width: 50px;
        height: 50px;
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        color: var(--mp-primary);
        font-size: 1.25rem;
    }
    .quick-info-value {
        font-weight: 600;
        color: var(--mp-on-surface);
        font-size: 1.1rem;
    }
    .quick-info-label {
        font-size: 0.8rem;
        color: var(--mp-on-surface-variant);
    }
    .card-premium {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        overflow: hidden;
    }
    .specialty-badge {
        background: linear-gradient(135deg, #e8f4fd, #d1e9fc);
        color: var(--mp-primary);
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-weight: 500;
        font-size: 0.9rem;
    }
    .facility-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        background: var(--mp-surface-low);
        border-radius: 0.5rem;
    }
    .doctor-card {
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .doctor-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,94,184,0.12);
    }
    .doctor-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .contact-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        padding: 1.5rem;
        position: sticky;
        top: 100px;
    }
    .contact-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--mp-surface-low);
    }
    .contact-item:last-child {
        border-bottom: none;
    }
    .contact-icon {
        width: 40px;
        height: 40px;
        background: var(--mp-surface-low);
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--mp-primary);
        margin-right: 1rem;
    }
    .featured-badge {
        background: linear-gradient(135deg, #ffc107, #ff9800);
        color: #000;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        text-align: center;
    }
    .map-container {
        height: 300px;
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media (max-width: 991px) {
        .sticky-mobile-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
            padding: 1rem;
            z-index: 1000;
        }
    }
</style>
@endsection

@section('content')
<!-- Hospital Header -->
<section class="hospital-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                @if($hospital->logo)
                <img src="{{ asset($hospital->logo) }}" alt="Logo" class="rounded-circle hospital-logo">
                @else
                <div class="rounded-circle hospital-logo bg-white d-flex align-items-center justify-content-center">
                    <i class="bi bi-hospital display-4 text-primary"></i>
                </div>
                @endif
            </div>
            <div class="col-md-6 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <h1 class="mb-0 fw-bold ff-heading">{{ $hospital->name }}</h1>
                    @if($hospital->featured)
                    <span class="badge bg-warning text-dark">Featured</span>
                    @endif
                </div>
                <p class="mb-2 opacity-75">
                    <i class="bi bi-geo-alt me-2"></i>{{ $hospital->address ?? 'Address not specified' }}
                </p>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded px-3 py-1">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $hospital->rating ? '-fill' : '' }} text-warning"></i>
                        @endfor
                        <span class="text-white ms-1">({{ $hospital->rating }} Rating)</span>
                    </div>
                    @if($hospital->number_of_beds)
                    <span class="text-white"><i class="bi bi-bed me-1"></i>{{ $hospital->number_of_beds }} Beds</span>
                    @endif
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                <a href="#doctors" class="btn btn-light btn-lg fw-bold">
                    <i class="bi bi-people me-2"></i>View Doctors
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Info -->
<section class="py-4 bg-surface-low">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="quick-info-card">
                    <div class="quick-info-icon"><i class="bi bi-telephone"></i></div>
                    <div class="quick-info-value">{{ $hospital->phone ?? 'N/A' }}</div>
                    <div class="quick-info-label">Phone</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="quick-info-card">
                    <div class="quick-info-icon"><i class="bi bi-envelope"></i></div>
                    <div class="quick-info-value">{{ $hospital->email ?? 'N/A' }}</div>
                    <div class="quick-info-label">Email</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="quick-info-card">
                    <div class="quick-info-icon"><i class="bi bi-hospital"></i></div>
                    <div class="quick-info-value">{{ $hospital->number_of_beds ?? 'N/A' }}</div>
                    <div class="quick-info-label">Beds</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="quick-info-card">
                    <div class="quick-info-icon"><i class="bi bi-calendar-check"></i></div>
                    <div class="quick-info-value">{{ $hospital->year_established ?? 'N/A' }}</div>
                    <div class="quick-info-label">Established</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sticky Mobile Bar -->
@if($doctors->isNotEmpty())
<div class="sticky-mobile-bar d-lg-none">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <strong>{{ $doctors->count() }} Doctors</strong>
            <small class="text-muted d-block">Available now</small>
        </div>
        <a href="#doctors" class="btn btn-primary">Find Doctor</a>
    </div>
</div>
@endif

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- About -->
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-info-circle me-2 text-primary"></i>About Hospital</h4>
                        <p class="text-on-surface-variant fs-5">{{ $hospital->text ?? $hospital->short_description ?? 'No description available.' }}</p>
                    </div>
                </div>

                <!-- Specialties -->
                @if($specialties->isNotEmpty())
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-heart-pulse me-2" style="color: #c94a4a;"></i>Specialties</h4>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($specialties as $specialty)
                            <span class="specialty-badge">{{ $specialty->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Facilities -->
                @if($facilities->isNotEmpty())
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-building me-2 text-success"></i>Facilities</h4>
                        <div class="row g-3">
                            @foreach($facilities as $facility)
                            <div class="col-6 col-md-4">
                                <div class="facility-item">
                                    <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                                    <span>{{ $facility->name }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Doctors -->
                @if($doctors->isNotEmpty())
                <div class="card-premium" id="doctors">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-people me-2 text-primary"></i>Our Doctors ({{ $doctors->count() }})</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            @foreach($doctors as $doctor)
                            <div class="col-md-6">
                                <div class="doctor-card">
                                    <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}" class="doctor-img">
                                    <div class="p-3">
                                        <h5 class="mb-1 fw-bold ff-heading">{{ $doctor->full_name }}</h5>
                                        <p class="text-primary small mb-2">
                                            @if($doctor->specialty_ids)
                                            @foreach(array_slice($doctor->specialty_ids, 0, 2) as $specialtyId)
                                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                                            @if($specialty){{ $specialty->name }}@endif
                                            @if(!$loop->last), @endif
                                            @endforeach
                                            @endif
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $doctor->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                                @endfor
                                            </div>
                                            @if($doctor->consultation_price)
                                            <span class="text-success fw-bold">${{ $doctor->consultation_price }}</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('front.doctors.show', $doctor->slug) }}" class="btn btn-outline-primary w-100 mt-3">View Profile</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Sidebar -->
            <div class="col-lg-4">
                <!-- Contact Card -->
                <div class="contact-card mb-4">
                    <h5 class="fw-bold ff-heading mb-3">Contact Information</h5>
                    @if($hospital->phone)
                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-telephone"></i></div>
                        <div>
                            <small class="text-muted d-block">Phone</small>
                            <span>{{ $hospital->phone }}</span>
                        </div>
                    </div>
                    @endif
                    @if($hospital->email)
                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-envelope"></i></div>
                        <div>
                            <small class="text-muted d-block">Email</small>
                            <span>{{ $hospital->email }}</span>
                        </div>
                    </div>
                    @endif
                    @if($hospital->address)
                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <small class="text-muted d-block">Address</small>
                            <span>{{ $hospital->address }}</span>
                        </div>
                    </div>
                    @endif
                    <button class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-chat-dots me-2"></i>Send Enquiry
                    </button>
                </div>

                <!-- Featured Badge -->
                @if($hospital->featured)
                <div class="featured-badge mb-4">
                    <i class="bi bi-star-fill display-5 d-block mb-2"></i>
                    <h5 class="mb-1">Featured Hospital</h5>
                    <p class="small mb-0">Verified and recommended</p>
                </div>
                @endif

                <!-- Quick Links -->
                <div class="card-premium">
                    <div class="card-body p-4">
                        <h5 class="fw-bold ff-heading mb-3">Quick Links</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('front.doctors.index', ['hospital' => $hospital->id]) }}" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-2"></i>All Doctors
                            </a>
                            @if($specialties->isNotEmpty())
                            <a href="{{ route('home') }}#specialties" class="btn btn-outline-secondary">
                                <i class="bi bi-search me-2"></i>Browse Specialties
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
@if($hospital->address)
<section class="py-5 bg-surface-low">
    <div class="container">
        <h4 class="mb-4 fw-bold ff-heading"><i class="bi bi-geo me-2 text-primary"></i>Location</h4>
        <div class="map-container">
            <div class="text-center">
                <i class="bi bi-geo-alt display-1 text-muted"></i>
                <p class="text-muted mt-2">Map would be displayed here</p>
            </div>
        </div>
    </div>
</section>
@endif
@endsection