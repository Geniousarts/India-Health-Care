@extends('frontend.layouts.master')

@section('title', 'Doctors - Find Best Doctors Near You')

@section('style')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .display-hero {
        font-size: clamp(2rem,4vw,3rem);
        font-weight: 800;
    }
    .filter-card {
        background: var(--mp-surface);
        border: 1px solid rgba(194,198,212,0.3);
        border-radius: 0.75rem;
        padding: 1.5rem;
    }
    .filter-card .form-control,
    .filter-card .form-select {
        border-color: var(--mp-outline);
        padding: 0.625rem 0.875rem;
        border-radius: 0.5rem;
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: var(--mp-primary);
        box-shadow: 0 0 0 3px rgba(0,71,141,0.1);
    }
    .active-filter {
        background: var(--mp-surface-low);
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
    }
    .doctor-card .doctor-img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }
    .badge-specialty {
        background-color: var(--mp-surface-low);
        color: var(--mp-primary);
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .view-toggle .btn {
        border-color: var(--mp-outline);
        color: var(--mp-on-surface-variant);
    }
    .view-toggle .btn.active {
        background: var(--mp-primary);
        color: white;
        border-color: var(--mp-primary);
    }
    .breadcrumb-item a {
        color: rgba(255,255,255,0.85);
    }
    .breadcrumb-item.active {
        color: white;
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="text-white mb-2 display-hero"><i class="bi bi-person-check me-3"></i>Find a Doctor</h1>
                <p class="text-white opacity-75 mb-0">Connect with world-class specialists</p>
            </div>
            <div class="col-md-4 text-md-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white"><i class="bi bi-house me-1"></i>Home</a></li>
                        <li class="breadcrumb-item active text-white"><i class="bi bi-person-check me-1"></i>Doctors</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="py-4 bg-surface-low">
    <div class="container">
        <form action="{{ route('front.doctors.index') }}" method="GET" class="filter-card">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search by name..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="specialty" class="form-select">
                        <option value="">All Specialties</option>
                        @foreach($specialties as $specialty)
                        <option value="{{ $specialty->id }}" {{ request('specialty') == $specialty->id ? 'selected' : '' }}>{{ $specialty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="hospital" class="form-select">
                        <option value="">All Hospitals</option>
                        @foreach($hospitals as $hospital)
                        <option value="{{ $hospital->id }}" {{ request('hospital') == $hospital->id ? 'selected' : '' }}>{{ $hospital->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-select">
                        <option value="">Any Gender</option>
                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="">Sort By</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featured" {{ request('featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Top</label>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-2">
                <div class="col-md-2">
                    <input type="number" name="min_price" class="form-control" placeholder="Min Price" value="{{ request('min_price') }}">
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" class="form-control" placeholder="Max Price" value="{{ request('max_price') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary fw-semibold">Apply Filters</button>
                    <a href="{{ route('front.doctors.index') }}" class="btn btn-outline-secondary ms-2">Clear</a>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Active Filters -->
@if(request()->anyFilled(['search', 'specialty', 'hospital', 'gender', 'featured', 'min_price', 'max_price', 'sort']))
<section class="py-3">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-on-surface-variant">Active Filters:</span>
            @if(request('search'))
            <span class="badge bg-primary">Search: {{ request('search') }}</span>
            @endif
            @if(request('specialty'))
            <span class="badge bg-primary">Specialty: {{ $specialties->find(request('specialty'))?->name }}</span>
            @endif
            @if(request('hospital'))
            <span class="badge bg-primary">Hospital: {{ $hospitals->find(request('hospital'))?->name }}</span>
            @endif
            @if(request('gender'))
            <span class="badge bg-primary">Gender: {{ ucfirst(request('gender')) }}</span>
            @endif
            @if(request('min_price') || request('max_price'))
            <span class="badge bg-primary">Price: ${{ request('min_price') ?: '0' }} - ${{ request('max_price') ?: 'any' }}</span>
            @endif
            @if(request('featured'))
            <span class="badge bg-primary">Top Doctors</span>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Doctors Grid -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <p class="text-on-surface-variant">Showing {{ $doctors->count() }} of {{ $doctors->total() }} doctors</p>
            </div>
            <div class="col-auto view-toggle">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm active"><i class="bi bi-grid-3x3-gap"></i></button>
                    <button class="btn btn-sm"><i class="bi bi-list"></i></button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($doctors as $doctor)
            <div class="col-md-6 col-lg-4">
                <div class="card-premium card h-100">
                    <div class="position-relative">
                        <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" class="doctor-img" alt="{{ $doctor->full_name }}">
                        @if($doctor->featured)
                        <span class="position-absolute top-0 start-0 badge-available m-2"><i class="bi bi-check-circle me-1"></i>Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold ff-heading mb-1">{{ $doctor->full_name }}</h5>
                        @if($doctor->specialty_ids)
                        <p class="text-primary small mb-2">
                            @foreach(array_slice($doctor->specialty_ids, 0, 3) as $specialtyId)
                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                            @if($specialty){{ $specialty->name }}@endif
                            @if(!$loop->last), @endif
                            @endforeach
                        </p>
                        @endif
                        @if($doctor->hospital)
                        <p class="text-on-surface-variant small mb-2">
                            <i class="bi bi-building me-1"></i>{{ $doctor->hospital->name }}
                        </p>
                        @endif
                        @if($doctor->address)
                        <p class="text-on-surface-variant small mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $doctor->address }}
                        </p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $doctor->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                @endfor
                                <span class="text-on-surface-variant small">({{ $doctor->rating }})</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-flex justify-content-between align-items-center">
                            @if($doctor->consultation_price)
                            <span class="text-success fw-bold">${{ $doctor->consultation_price }}</span>
                            @else
                            <span class="text-on-surface-variant">Price on request</span>
                            @endif
                            <a href="{{ route('front.doctors.show', $doctor->slug) }}" class="btn btn-sm btn-primary">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-person display-1 text-muted"></i>
                <h4 class="mt-3">No doctors found</h4>
                <p class="text-on-surface-variant">Try adjusting your search criteria</p>
                <a href="{{ route('front.doctors.index') }}" class="btn btn-primary">Clear Filters</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-5">
            {{ $doctors->appends(request()->query())->links('components.pagination.bootstrap-5') }}
        </div>
    </div>
</section>
@endsection