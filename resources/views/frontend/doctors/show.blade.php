@extends('frontend.layouts.master')

@section('title', $doctor->full_name . ' - Doctor Profile')

@section('content')
<!-- Doctor Header -->
<section class="doctor-header py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}" class="rounded-circle shadow" style="width: 180px; height: 180px; object-fit: cover; border: 5px solid white;">
            </div>
            <div class="col-md-6 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <h1 class="mb-0 fw-bold">{{ $doctor->full_name }}</h1>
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
                    <div class="rating-stars bg-white rounded px-3 py-1">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $doctor->rating ? '-fill' : '' }} text-warning"></i>
                        @endfor
                        <span class="text-dark ms-1">({{ $doctor->rating }})</span>
                    </div>
                    <span class="text-white"><i class="bi bi-geo-alt me-1"></i>{{ $doctor->address }}</span>
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                @if($doctor->consultation_price)
                <div class="bg-white rounded p-3 shadow mb-3">
                    <span class="text-muted d-block small">Consultation Fee</span>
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
                <div class="card mb-4 border-0 shadow-sm" id="booking">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Quick Book Appointment</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Patient Name *</label>
                                    <input type="text" name="name" class="form-control form-control-lg" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control form-control-lg" required placeholder="+91 98765 43210">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address *</label>
                                    <input type="email" name="email" class="form-control form-control-lg" required placeholder="your@email.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Appointment Date *</label>
                                    <input type="date" name="appointment_date" class="form-control form-control-lg" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Reason for Visit</label>
                                    <textarea name="reason" class="form-control" rows="3" placeholder="Describe your symptoms or reason for visit"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-check-circle me-2"></i>Confirm Booking - <span class="fw-bold">${{ $doctor->consultation_price ?? '0' }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- About -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold"><i class="bi bi-person-badge me-2 text-primary"></i>About Doctor</h4>
                        <p class="text-muted fs-5">{{ $doctor->bio ?? $doctor->text ?? $doctor->short_description ?? 'No biography available.' }}</p>
                        @if($doctor->short_description)
                        <p class="text-muted">{{ $doctor->text }}</p>
                        @endif
                    </div>
                </div>

                <!-- Specialties -->
                @if(!empty($specialtyNames))
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold"><i class="bi bi-heart-pulse me-2 text-danger"></i>Specializations</h4>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($specialtyNames as $specialty)
                            <span class="badge bg-light text-dark fs-6 px-3 py-2 border">{{ $specialty }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Services -->
                @if(!empty($serviceNames))
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold"><i class="bi bi-list-check me-2 text-success"></i>Services Offered</h4>
                        <div class="row g-3">
                            @foreach($serviceNames as $service)
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center p-2 bg-light rounded">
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
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold"><i class="bi bi-building me-2 text-primary"></i>Hospital Information</h4>
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <div class="flex-shrink-0">
                                <img src="{{ $doctor->hospital->image ? asset($doctor->hospital->image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->hospital->name }}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1">{{ $doctor->hospital->name }}</h5>
                                <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $doctor->hospital->address }}</p>
                                <div class="d-flex align-items-center">
                                    <span class="text-warning me-2">
                                        @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $doctor->hospital->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </span>
                                    <span class="text-muted small">{{ $doctor->hospital->rating }} Rating</span>
                                </div>
                                <a href="{{ route('hospitals.show', $doctor->hospital->slug) }}" class="btn btn-sm btn-outline-primary mt-2">View Hospital</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Contact Info -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3 fw-bold"><i class="bi bi-telephone me-2 text-info"></i>Contact Information</h4>
                        <div class="row g-3">
                            @if($doctor->email)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <i class="bi bi-envelope text-primary fs-4 me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Email</small>
                                        <span>{{ $doctor->email }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($doctor->phone)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <i class="bi bi-telephone text-success fs-4 me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Phone</small>
                                        <span>{{ $doctor->phone }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($doctor->address)
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <i class="bi bi-geo-alt text-danger fs-4 me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Address</small>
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
                <div class="card border-0 shadow sticky-top" style="top: 100px; z-index: 1;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Book Appointment</h5>
                        @if($doctor->consultation_price)
                        <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-success bg-opacity-10 rounded">
                            <span class="text-muted">Consultation Fee</span>
                            <span class="h4 text-success mb-0 fw-bold">${{ $doctor->consultation_price }}</span>
                        </div>
                        @endif

                        <div class="d-grid gap-2">
                            <a href="#booking" class="btn btn-primary btn-lg">
                                <i class="bi bi-calendar-check me-2"></i>Book Now
                            </a>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-shield-check text-success fs-4 me-2"></i>
                                <span class="text-muted">100% Secure Booking</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-clock text-primary fs-4 me-2"></i>
                                <span class="text-muted">Instant Confirmation</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-x-circle text-danger fs-4 me-2"></i>
                                <span class="text-muted">Free Cancellation</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Quick Info</h5>
                        <ul class="list-unstyled">
                            @if($doctor->gender)
                            <li class="mb-3"><i class="bi bi-person text-primary me-2 fs-5"></i>{{ ucfirst($doctor->gender) }} Doctor</li>
                            @endif
                            @if($doctor->hospital)
                            <li class="mb-3"><i class="bi bi-building text-primary me-2 fs-5"></i>{{ $doctor->hospital->name }}</li>
                            @endif
                            <li class="mb-0"><i class="bi bi-star text-warning me-2 fs-5"></i>{{ $doctor->rating }} Rating</li>
                        </ul>
                    </div>
                </div>

                <!-- Share -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Share Profile</h5>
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
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="mb-4 fw-bold">Other Doctors at {{ $doctor->hospital->name ?? 'This Hospital' }}</h3>
        <div class="row g-4">
            @foreach($relatedDoctors as $related)
            <div class="col-md-6 col-lg-3">
                <div class="card doctor-card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="{{ $related->profile_image ? asset($related->profile_image) : asset('upload/no_image.jpg') }}" class="doctor-img" alt="{{ $related->full_name }}">
                        @if($related->featured)
                        <span class="position-absolute top-0 end-0 bg-warning text-dark px-2 py-1 small fw-bold m-2 rounded">Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $related->full_name }}</h5>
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
                        <a href="{{ route('doctors.show', $related->slug) }}" class="btn btn-outline-primary w-100">View Profile</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection