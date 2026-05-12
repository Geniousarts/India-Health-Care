@extends('frontend.layouts.master')

@section('title', 'Book Appointment - ' . $doctor->full_name)

@section('content')
<!-- Page Header -->
<section class="bg-primary py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="text-white mb-0">Book Appointment</h1>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('doctors.index') }}" class="text-white">Doctors</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('doctors.show', $doctor->slug) }}" class="text-white">{{ $doctor->full_name }}</a></li>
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
                <div class="card">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Patient Information</h4>

                        <form action="{{ route('appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" required placeholder="Enter your phone number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Select gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Appointment Date *</label>
                                    <input type="date" name="appointment_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Appointment Time *</label>
                                    <select name="appointment_time" class="form-select" required>
                                        <option value="">Select time slot</option>
                                        @foreach($availableSlots as $slot)
                                        <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Reason for Visit</label>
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
                                <button type="submit" class="btn btn-primary btn-lg">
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
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3">Doctor Details</h5>
                        <div class="d-flex align-items-center">
                            <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <h6 class="mb-1">{{ $doctor->full_name }}</h6>
                                <small class="text-muted">
                                    @if(!empty($specialtyNames))
                                    {{ implode(', ', array_slice($specialtyNames, 0, 2)) }}
                                    @endif
                                </small>
                            </div>
                        </div>
                        @if($doctor->hospital)
                        <hr>
                        <p class="mb-1"><i class="bi bi-building me-2 text-primary"></i>{{ $doctor->hospital->name }}</p>
                        @endif
                        @if($doctor->address)
                        <p class="mb-0"><i class="bi bi-geo-alt me-2 text-primary"></i>{{ $doctor->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Fee Summary -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3">Fee Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Consultation Fee</span>
                            <span class="fw-bold">${{ $doctor->consultation_price ?? '0' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Platform Fee</span>
                            <span class="fw-bold">$0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-success h5 mb-0">${{ $doctor->consultation_price ?? '0' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="card bg-light">
                    <div class="card-body">
                        <h5><i class="bi bi-info-circle me-2 text-primary"></i>Important Notes</h5>
                        <ul class="mb-0 small text-muted">
                            <li>Please arrive 15 minutes before your appointment</li>
                            <li>Cancellation allowed up to 24 hours before</li>
                            <li>Bring your ID and any medical records</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection