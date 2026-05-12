@extends('frontend.layouts.master')

@section('title', 'Hospitals - Find Best Hospitals Near You')

@section('content')
<!-- Page Header -->
<section class="bg-primary py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="text-white mb-0">Hospitals</h1>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white">Hospitals</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="py-4 bg-light">
    <div class="container">
        <form action="{{ route('hospitals.index') }}" method="GET" class="card p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search hospitals..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="location" class="form-select">
                        <option value="">All Locations</option>
                        @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ request('location') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                        @endforeach
                    </select>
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
                    <select name="sort" class="form-select">
                        <option value="">Sort By</option>
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                        <option value="beds" {{ request('sort') == 'beds' ? 'selected' : '' }}>Most Beds</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featured" {{ request('featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Featured Only</label>
                    </div>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'location', 'specialty', 'featured']))
            <div class="mt-3">
                <a href="{{ route('hospitals.index') }}" class="btn btn-sm btn-outline-secondary">Clear All Filters</a>
            </div>
            @endif
        </form>
    </div>
</section>

<!-- Active Filters -->
@if(request()->anyFilled(['search', 'location', 'specialty', 'featured']))
<section class="py-3">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted">Active Filters:</span>
            @if(request('search'))
            <span class="badge bg-primary">Search: {{ request('search') }}</span>
            @endif
            @if(request('location'))
            <span class="badge bg-primary">Location: {{ $locations->find(request('location'))?->name }}</span>
            @endif
            @if(request('specialty'))
            <span class="badge bg-primary">Specialty: {{ $specialties->find(request('specialty'))?->name }}</span>
            @endif
            @if(request('featured'))
            <span class="badge bg-primary">Featured Only</span>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Hospitals Grid -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <p class="text-muted">Showing {{ $hospitals->count() }} of {{ $hospitals->total() }} hospitals</p>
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
            @forelse($hospitals as $hospital)
            <div class="col-md-6 col-lg-4">
                <div class="card hospital-card h-100">
                    <div class="position-relative">
                        <img src="{{ $hospital->image ? asset($hospital->image) : asset('upload/no_image.jpg') }}" class="hospital-img" alt="{{ $hospital->name }}">
                        @if($hospital->featured)
                        <span class="position-absolute top-0 end-0 bg-warning text-dark px-2 py-1 small fw-bold m-2 rounded">Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-2">{{ $hospital->name }}</h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $hospital->address ?? 'Address not specified' }}
                        </p>
                        @if($hospital->short_description)
                        <p class="card-text small text-muted">{{ Str::limit($hospital->short_description, 100) }}</p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $hospital->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                @endfor
                                <span class="text-muted small">({{ $hospital->rating }})</span>
                            </div>
                            @if($hospital->number_of_beds)
                            <small class="text-muted"><i class="bi bi-hospital me-1"></i>{{ $hospital->number_of_beds }} Beds</small>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('hospitals.show', $hospital->slug) }}" class="btn btn-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-building display-1 text-muted"></i>
                <h4 class="mt-3">No hospitals found</h4>
                <p class="text-muted">Try adjusting your search criteria</p>
                <a href="{{ route('hospitals.index') }}" class="btn btn-primary">Clear Filters</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-5">
            {{ $hospitals->appends(request()->query())->links('components.pagination.tailwind') }}
        </div>
    </div>
</section>
@endsection