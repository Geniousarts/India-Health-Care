@extends('frontend.layouts.master')

@section('title', $doctor->full_name . ' - Doctor Profile')

@section('style')
<style>
    .doctor-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .doctor-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .profile-img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .quick-info-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        padding: 1.5rem;
        position: sticky;
        top: 100px;
    }
    .info-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--mp-surface-low);
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-icon {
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
    .booking-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 8px 32px rgba(0,94,184,0.08);
    }
    .doctor-card .doctor-img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }
    .badge-available {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: white;
    }
    .service-item {
        background: var(--mp-surface-low);
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
    }
</style>
@endsection

@section('content')
<!-- Doctor Header -->
<section class="doctor-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}" class="rounded-circle profile-img">
            </div>
            <div class="col-md-6 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <h1 class="mb-0 fw-bold ff-heading">{{ $doctor->full_name }}</h1>
                    @if($doctor->featured)
                    <span class="badge bg-warning text-dark">Featured</span>
                    @endif
                </div>
                <p class="mb-2 fs-5">
                    @if(!empty($specialtyNames))
                    {{ implode(', ', $specialtyNames) }}
                    @else
                    General Physician
                    @endif
                </p>
                @if($doctor->hospital)
                <p class="mb-2 opacity-75">
                    <i class="bi bi-hospital me-2"></i>{{ $doctor->hospital->name }}
                </p>
                @endif
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded px-3 py-1">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $doctor->rating ? '-fill' : '' }} text-warning"></i>
                        @endfor
                        <span class="text-white ms-1">({{ $doctor->rating }})</span>
                    </div>
                    <span class="text-white"><i class="bi bi-geo-alt me-1"></i>{{ $doctor->address }}</span>
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                @if($doctor->consultation_price)
                <div class="bg-white rounded p-3 shadow mb-3">
                    <span class="text-on-surface-variant d-block small">Consultation Fee</span>
                    <span class="h3 text-success fw-bold mb-0">${{ $doctor->consultation_price }}</span>
                </div>
                @endif
                <a href="#booking" class="btn btn-light btn-lg fw-bold">
                    <i class="bi bi-calendar-check me-2"></i>Book Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Quick Book Form -->
                <div class="card-premium mb-4" id="booking">
                    <div class="card-header gradient-bg text-white py-3">
                        <h5 class="mb-0 fw-bold ff-heading"><i class="bi bi-calendar-check me-2"></i>Quick Book Appointment</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Patient Name *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" required placeholder="+1 234 567 890">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required placeholder="your@email.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Appointment Date *</label>
                                    <input type="date" name="appointment_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Reason for Visit</label>
                                    <textarea name="reason" class="form-control" rows="3" placeholder="Describe your symptoms or reason for visit"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                            <i class="bi bi-check-circle me-2"></i>Confirm Booking - <span class="fw-bold">${{ $doctor->consultation_price ?? '0' }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- About -->
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-person-badge me-2 text-primary"></i>About Doctor</h4>
                        <p class="text-on-surface-variant fs-5">{{ $doctor->bio ?? $doctor->text ?? $doctor->short_description ?? 'No biography available.' }}</p>
                        @if($doctor->short_description)
                        <p class="text-on-surface-variant">{{ $doctor->text }}</p>
                        @endif
                    </div>
                </div>

                <!-- Specialties -->
                @if(!empty($specialtyNames))
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-heart-pulse me-2" style="color: #c94a4a;"></i>Specializations</h4>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($specialtyNames as $specialty)
                            <span class="badge-specialty">{{ $specialty }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Services -->
                @if(!empty($serviceNames))
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-list-check me-2 text-success"></i>Services Offered</h4>
                        <div class="row g-3">
                            @foreach($serviceNames as $service)
                            <div class="col-6 col-md-4">
                                <div class="service-item">
                                    <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                                    <span>{{ $service }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Hospital Info -->
                @if($doctor->hospital)
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-building me-2 text-primary"></i>Hospital Information</h4>
                        <div class="d-flex align-items-center p-3 bg-surface-low rounded">
                            <div class="flex-shrink-0">
                                <img src="{{ $doctor->hospital->image ? asset($doctor->hospital->image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->hospital->name }}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1 fw-bold ff-heading">{{ $doctor->hospital->name }}</h5>
                                <p class="text-on-surface-variant small mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $doctor->hospital->address }}</p>
                                <div class="d-flex align-items-center">
                                    <span class="text-warning me-2">
                                        @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $doctor->hospital->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </span>
                                    <span class="text-on-surface-variant small">{{ $doctor->hospital->rating }} Rating</span>
                                </div>
                                <a href="{{ route('front.hospitals.show', $doctor->hospital->slug) }}" class="btn btn-sm btn-outline-primary mt-2">View Hospital</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Contact Info -->
                <div class="card-premium">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold ff-heading"><i class="bi bi-telephone me-2" style="color: #00bcd4;"></i>Contact Information</h4>
                        <div class="row g-3">
                            @if($doctor->email)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-surface-low rounded">
                                    <div class="info-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <div>
                                        <small class="text-on-surface-variant d-block">Email</small>
                                        <span>{{ $doctor->email }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($doctor->phone)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-surface-low rounded">
                                    <div class="info-icon">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <div>
                                        <small class="text-on-surface-variant d-block">Phone</small>
                                        <span>{{ $doctor->phone }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($doctor->address)
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 bg-surface-low rounded">
                                    <div class="info-icon">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div>
                                        <small class="text-on-surface-variant d-block">Address</small>
                                        <span>{{ $doctor->address }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="col-lg-4">
                <!-- Booking Card -->
                <div class="quick-info-card mb-4">
                    <h5 class="fw-bold ff-heading mb-3">Book Appointment</h5>
                    @if($doctor->consultation_price)
                    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-surface-low rounded">
                        <span class="text-on-surface-variant">Consultation Fee</span>
                        <span class="h4 text-success mb-0 fw-bold">${{ $doctor->consultation_price }}</span>
                    </div>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="#booking" class="btn btn-primary btn-lg fw-semibold">
                            <i class="bi bi-calendar-check me-2"></i>Book Now
                        </a>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-shield-check text-success fs-4 me-2"></i>
                            <span class="text-on-surface-variant">100% Secure Booking</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-clock text-primary fs-4 me-2"></i>
                            <span class="text-on-surface-variant">Instant Confirmation</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-x-circle text-danger fs-4 me-2"></i>
                            <span class="text-on-surface-variant">Free Cancellation</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold ff-heading mb-3">Quick Info</h5>
                        <ul class="list-unstyled">
                            @if($doctor->gender)
                            <li class="info-item">
                                <div class="info-icon"><i class="bi bi-person"></i></div>
                                <span>{{ ucfirst($doctor->gender) }} Doctor</span>
                            </li>
                            @endif
                            @if($doctor->hospital)
                            <li class="info-item">
                                <div class="info-icon"><i class="bi bi-building"></i></div>
                                <span>{{ $doctor->hospital->name }}</span>
                            </li>
                            @endif
                            <li class="info-item">
                                <div class="info-icon"><i class="bi bi-star text-warning"></i></div>
                                <span>{{ $doctor->rating }} Rating</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Share -->
                <div class="card-premium">
                    <div class="card-body p-4">
                        <h5 class="fw-bold ff-heading mb-3">Share Profile</h5>
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-outline-primary btn-lg"><i class="bi bi-facebook"></i></button>
                            <button class="btn btn-outline-info btn-lg"><i class="bi bi-twitter-x"></i></button>
                            <button class="btn btn-outline-success btn-lg"><i class="bi bi-whatsapp"></i></button>
                            <button class="btn btn-outline-secondary btn-lg" onclick="navigator.clipboard.writeText(window.location.href)"><i class="bi bi-link-45deg"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Doctors -->
@if($relatedDoctors->isNotEmpty())
<section class="py-5 bg-surface-low">
    <div class="container">
        <h3 class="mb-4 fw-bold ff-heading">Other Doctors at {{ $doctor->hospital->name ?? 'This Hospital' }}</h3>
        <div class="row g-4">
            @foreach($relatedDoctors as $related)
            <div class="col-md-6 col-lg-3">
                <div class="card-premium card h-100">
                    <div class="position-relative">
                        <img src="{{ $related->profile_image ? asset($related->profile_image) : asset('upload/no_image.jpg') }}" class="doctor-img" alt="{{ $related->full_name }}">
                        @if($related->featured)
                        <span class="position-absolute top-0 start-0 badge-available m-2"><i class="bi bi-check-circle me-1"></i>Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold ff-heading mb-1">{{ $related->full_name }}</h5>
                        @if($related->specialty_ids)
                        <p class="text-primary small mb-2">
                            @foreach(array_slice($related->specialty_ids, 0, 2) as $specialtyId)
                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                            @if($specialty){{ $specialty->name }}@endif
                            @if(!$loop->last), @endif
                            @endforeach
                        </p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $related->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                @endfor
                            </div>
                            @if($related->consultation_price)
                            <span class="text-success fw-bold">${{ $related->consultation_price }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('front.doctors.show', $related->slug) }}" class="btn btn-outline-primary w-100">View Profile</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection