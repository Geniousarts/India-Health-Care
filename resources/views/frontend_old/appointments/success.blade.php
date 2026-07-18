@extends('frontend.layouts.master')

@section('title', 'Appointment Confirmed')

@section('style')
<style>
    .success-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    .success-icon i {
        font-size: 3rem;
        color: white;
    }
    .detail-item {
        padding: 1rem 0;
        border-bottom: 1px solid var(--mp-surface-low);
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .info-box {
        background: var(--mp-surface-low);
        border-radius: 0.75rem;
        padding: 1.5rem;
    }
    @media print {
        .btn, .info-box {
            display: none !important;
        }
        .card {
            border: 1px solid #ddd !important;
        }
    }
</style>
@endsection

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                <div class="text-center mb-5">
                    <div class="success-icon mb-3">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <h2 class="mb-2 fw-bold ff-heading">Appointment Confirmed!</h2>
                    <p class="text-on-surface-variant">Your appointment has been successfully booked.</p>
                </div>

                <!-- Appointment Details -->
                <div class="card-premium mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-4 fw-bold ff-heading">Appointment Details</h5>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-on-surface-variant small mb-1">Doctor</p>
                                    <h6 class="mb-0 fw-bold">{{ $appointment->doctor->full_name ?? 'N/A' }}</h6>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-on-surface-variant small mb-1">Hospital</p>
                                    <h6 class="mb-0">{{ $appointment->doctor->hospital->name ?? 'N/A' }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-on-surface-variant small mb-1">Date & Time</p>
                                    <h6 class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y - h:i A') }}</h6>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-on-surface-variant small mb-1">Appointment ID</p>
                                    <h6 class="mb-0">#{{ $appointment->id }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-on-surface-variant small mb-1">Status</p>
                                    <span class="badge bg-success">{{ ucfirst($appointment->status) }}</span>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-on-surface-variant small mb-1">Fee Paid</p>
                                    <h6 class="mb-0 text-success fw-bold">${{ $appointment->doctor->consultation_price ?? '0' }}</h6>
                                </div>
                            </div>
                        </div>

                        @if($appointment->reason)
                        <div class="detail-item">
                            <p class="text-on-surface-variant small mb-1">Reason for Visit</p>
                            <p class="mb-0">{{ $appointment->reason }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="{{ route('home') }}" class="btn btn-primary me-2 fw-semibold">Back to Home</a>
                    <button class="btn btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print Details
                    </button>
                </div>

                <!-- Info Box -->
                <div class="info-box mt-4">
                    <h6 class="fw-bold"><i class="bi bi-envelope me-2 text-primary"></i>Confirmation sent!</h6>
                    <p class="text-on-surface-variant small mb-0">A confirmation email has been sent to your registered email address. Please check your inbox.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection