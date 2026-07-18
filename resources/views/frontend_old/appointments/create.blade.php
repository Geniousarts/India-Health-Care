@extends('frontend.layouts.master')

@section('title', 'Book Appointment - ' . $doctor->full_name)

@section('style')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 3rem 0;
    }
    .display-hero {
        font-size: clamp(2rem,4vw,3rem);
        font-weight: 800;
    }
    .form-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
    }
    .doctor-card {
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        padding: 1rem;
    }
    .doctor-card img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    .summary-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
    }
    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--mp-surface-low);
    }
    .summary-item:last-child {
        border-bottom: none;
    }
    .info-box {
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        padding: 1rem;
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="text-white mb-0 display-hero">Book Appointment</h1>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.doctors.index') }}" class="text-white">Doctors</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.doctors.show', $doctor->slug) }}" class="text-white">{{ $doctor->full_name }}</a></li>
                        <li class="breadcrumb-item active text-white">Book</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Booking Form -->
            <div class="col-lg-8">
                <div class="form-card">
                    <div class="card-body p-4">
                        <h4 class="mb-4 fw-bold ff-heading">Patient Information</h4>

                        <form action="{{ route('appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" required placeholder="Enter your phone number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Select gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Appointment Date *</label>
                                    <input type="date" name="appointment_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Appointment Time *</label>
                                    <select name="appointment_time" class="form-select" required>
                                        <option value="">Select time slot</option>
                                        @foreach($availableSlots as $slot)
                                        <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Reason for Visit</label>
                                    <textarea name="reason" class="form-control" rows="3" placeholder="Describe your symptoms or reason for visit"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                    <i class="bi bi-check-circle me-2"></i>Confirm Booking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="col-lg-4">
                <!-- Doctor Info -->
                <div class="summary-card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Doctor Details</h5>
                        <div class="doctor-card">
                            <div class="d-flex align-items-center">
                                <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}">
                                <div class="ms-3">
                                    <h6 class="mb-1 fw-bold">{{ $doctor->full_name }}</h6>
                                    <small class="text-on-surface-variant">
                                        @if(!empty($specialtyNames))
                                        {{ implode(', ', array_slice($specialtyNames, 0, 2)) }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        @if($doctor->hospital)
                        <hr class="my-3">
                        <p class="mb-1"><i class="bi bi-building me-2 text-primary"></i>{{ $doctor->hospital->name }}</p>
                        @endif
                        @if($doctor->address)
                        <p class="mb-0"><i class="bi bi-geo-alt me-2 text-primary"></i>{{ $doctor->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Fee Summary -->
                <div class="summary-card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3 fw-bold ff-heading">Fee Summary</h5>
                        <div class="summary-item">
                            <span class="text-on-surface-variant">Consultation Fee</span>
                            <span class="fw-bold">${{ $doctor->consultation_price ?? '0' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="text-on-surface-variant">Platform Fee</span>
                            <span class="fw-bold">$0</span>
                        </div>
                        <hr class="my-2">
                        <div class="summary-item">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-success h5 mb-0">${{ $doctor->consultation_price ?? '0' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="info-box">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2 text-primary"></i>Important Notes</h6>
                    <ul class="mb-0 small text-on-surface-variant">
                        <li>Please arrive 15 minutes before your appointment</li>
                        <li>Cancellation allowed up to 24 hours before</li>
                        <li>Bring your ID and any medical records</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection