@extends('frontend.layouts.master')

@section('title', 'Doctors - Find Best Doctors Near You')

@section('content')
<!-- Page Header -->
<section class="bg-primary py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="text-white mb-0">Find a Doctor</h1>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white">Doctors</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="py-4 bg-light">
    <div class="container">
        <form action="{{ route('doctors.index') }}" method="GET" class="card p-4">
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
                <div class="col-md-1">
                    <select name="sort" class="form-select">
                        <option value="">Sort</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featured" {{ request('featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Top Doctors</label>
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
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary ms-2">Clear</a>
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
            <span class="text-muted">Active Filters:</span>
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
                <p class="text-muted">Showing {{ $doctors->count() }} of {{ $doctors->total() }} doctors</p>
            </div>
            <div class="col-auto">
                <span class="text-muted me-2">View:</span>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-secondary btn-sm active"><i class="bi bi-grid-3x3-gap"></i></button>
                    <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-list"></i></button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($doctors as $doctor)
            <div class="col-md-6 col-lg-4">
                <div class="card doctor-card h-100">
                    <div class="position-relative">
                        <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image.jpg') }}" class="doctor-img" alt="{{ $doctor->full_name }}">
                        @if($doctor->featured)
                        <span class="position-absolute top-0 end-0 bg-warning text-dark px-2 py-1 small fw-bold m-2 rounded">Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $doctor->full_name }}</h5>
                        <p class="text-primary small mb-2">
                            @if($doctor->specialty_ids)
                            @foreach(array_slice($doctor->specialty_ids, 0, 3) as $specialtyId)
                            @php $specialty = \App\Models\Specialty::find($specialtyId) @endphp
                            @if($specialty){{ $specialty->name }}@endif
                            @if(!$loop->last), @endif
                            @endforeach
                            @else
                            General Physician
                            @endif
                        </p>
                        @if($doctor->hospital)
                        <p class="text-muted small mb-2">
                            <i class="bi bi-building me-1"></i>{{ $doctor->hospital->name }}
                        </p>
                        @endif
                        @if($doctor->address)
                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $doctor->address }}
                        </p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $doctor->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                @endfor
                                <span class="text-muted small">({{ $doctor->rating }})</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-flex justify-content-between align-items-center">
                            @if($doctor->consultation_price)
                            <span class="text-success fw-bold">${{ $doctor->consultation_price }}</span>
                            @else
                            <span class="text-muted">Price on request</span>
                            @endif
                            <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-sm btn-primary">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-person display-1 text-muted"></i>
                <h4 class="mt-3">No doctors found</h4>
                <p class="text-muted">Try adjusting your search criteria</p>
                <a href="{{ route('doctors.index') }}" class="btn btn-primary">Clear Filters</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-5">
            {{ $doctors->appends(request()->query())->links('components.pagination.tailwind') }}
        </div>
    </div>
</section>
@endsection