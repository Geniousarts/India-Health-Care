@extends('frontend.layouts.master')

@section('title', $hospital->name . ' - Hospital Details')

@section('content')
<!-- Hospital Header -->
<section class="position-relative" style="height: 300px; overflow: hidden;">
    <img src="{{ $hospital->image ? asset($hospital->image) : asset('upload/no_image.jpg') }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $hospital->name }}">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to right, rgba(0,0,0,0.7), transparent);"></div>
    <div class="container position-relative text-white d-flex align-items-center h-100">
        <div class="row w-100">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($hospital->logo)
                    <img src="{{ asset($hospital->logo) }}" alt="Logo" class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
                    @endif
                    <div>
                        <h1 class="mb-1">{{ $hospital->name }}</h1>
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $hospital->rating ? '-fill' : '' }}"></i>
                            @endfor
                            <span class="text-white">({{ $hospital->rating }} Rating)</span>
                        </div>
                    </div>
                </div>
                <p class="mb-0">
                    <i class="bi bi-geo-alt me-2"></i>{{ $hospital->address ?? 'Address not specified' }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Quick Info -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle p-3 me-3">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Phone</small>
                        <strong>{{ $hospital->phone ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle p-3 me-3">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ $hospital->email ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle p-3 me-3">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Beds</small>
                        <strong>{{ $hospital->number_of_beds ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle p-3 me-3">
                        <i class="bi bi-calendar"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Established</small>
                        <strong>{{ $hospital->year_established ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sticky Book Appointment Button -->
@if($doctors->isNotEmpty())
<div class="sticky-bottom bg-white py-3 shadow-lg border-top d-lg-none">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $doctors->count() }} Doctors Available</strong>
                <small class="text-muted d-block">Book appointment now</small>
            </div>
            <a href="{{ route('doctors.index', ['hospital' => $hospital->id]) }}" class="btn btn-primary">Find a Doctor</a>
        </div>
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
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="mb-3">About Hospital</h4>
                        <p class="text-muted">{{ $hospital->text ?? $hospital->short_description ?? 'No description available.' }}</p>
                    </div>
                </div>

                <!-- Specialties -->
                @if($specialties->isNotEmpty())
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="mb-3">Specialties</h4>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($specialties as $specialty)
                            <span class="badge-specialty">{{ $specialty->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Facilities -->
                @if($facilities->isNotEmpty())
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="mb-3">Facilities</h4>
                        <div class="row g-3">
                            @foreach($facilities as $facility)
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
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
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-3">Our Doctors ({{ $doctors->count() }})</h4>
                        <div class="row g-3">
                            @foreach($doctors as $doctor)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" alt="{{ $doctor->full_name }}" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $doctor->full_name }}</h6>
                                        <small class="text-muted">
                                            @if($doctor->specialty_ids)
                                            @foreach(array_slice($doctor->specialty_ids, 0, 2) as $specialtyId)
                                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                                            @if($specialty){{ $specialty->name }}@endif
                                            @if(!$loop->last), @endif
                                            @endforeach
                                            @endif
                                        </small>
                                    </div>
                                    <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-sm btn-outline-primary">View</a>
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
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-3">Contact Information</h5>
                        <ul class="list-unstyled">
                            @if($hospital->phone)
                            <li class="mb-2"><i class="bi bi-telephone me-2 text-primary"></i>{{ $hospital->phone }}</li>
                            @endif
                            @if($hospital->email)
                            <li class="mb-2"><i class="bi bi-envelope me-2 text-primary"></i>{{ $hospital->email }}</li>
                            @endif
                            @if($hospital->address)
                            <li class="mb-2"><i class="bi bi-geo-alt me-2 text-primary"></i>{{ $hospital->address }}</li>
                            @endif
                        </ul>
                        <button class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-chat-dots me-2"></i>Send Enquiry
                        </button>
                    </div>
                </div>

                <!-- Featured Badge -->
                @if($hospital->featured)
                <div class="card bg-warning text-dark">
                    <div class="card-body text-center">
                        <i class="bi bi-star-fill display-4 mb-2"></i>
                        <h5>Featured Hospital</h5>
                        <p class="small mb-0">This hospital is verified and recommended</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
@if($hospital->address)
<section class="py-5 bg-light">
    <div class="container">
        <h4 class="mb-4">Location</h4>
        <div class="card">
            <div class="card-body p-0">
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                    <div class="text-center">
                        <i class="bi bi-geo-alt display-1 text-muted"></i>
                        <p class="text-muted mt-2">Map would be displayed here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endsection