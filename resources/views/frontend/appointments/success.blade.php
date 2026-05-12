@extends('frontend.layouts.master')

@section('title', 'Appointment Confirmed')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                <div class="text-center mb-5">
                    <div class="display-1 text-success mb-3">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h2 class="mb-2">Appointment Confirmed!</h2>
                    <p class="text-muted">Your appointment has been successfully booked.</p>
                </div>

                <!-- Appointment Details -->
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-4">Appointment Details</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Doctor</p>
                                <h6 class="mb-0">{{ $appointment->doctor->full_name ?? 'N/A' }}</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Hospital</p>
                                <h6 class="mb-0">{{ $appointment->doctor->hospital->name ?? 'N/A' }}</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Date & Time</p>
                                <h6 class="mb-0">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y - h:i A') }}</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Appointment ID</p>
                                <h6 class="mb-0">#{{ $appointment->id }}</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Status</p>
                                <span class="badge bg-success">{{ ucfirst($appointment->status) }}</span>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Fee Paid</p>
                                <h6 class="mb-0 text-success">${{ $appointment->doctor->consultation_price ?? '0' }}</h6>
                            </div>
                        </div>

                        @if($appointment->reason)
                        <hr class="my-4">
                        <p class="text-muted small mb-1">Reason for Visit</p>
                        <p class="mb-0">{{ $appointment->reason }}</p>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="{{ route('home') }}" class="btn btn-primary me-2">Back to Home</a>
                    <button class="btn btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print Details
                    </button>
                </div>

                <!-- Info Box -->
                <div class="card bg-light mt-4">
                    <div class="card-body">
                        <h6><i class="bi bi-envelope me-2 text-primary"></i>Confirmation sent!</h6>
                        <p class="text-muted small mb-0">A confirmation email has been sent to your registered email address. Please check your inbox.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@media print {
    .btn, .card.bg-light {
        display: none !important;
    }
    .card {
        border: 1px solid #ddd !important;
    }
}
</style>
@endsection