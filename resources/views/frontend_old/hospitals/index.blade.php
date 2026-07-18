@extends('frontend.layouts.master')

@section('title', 'Hospitals - Find Best Hospitals Near You')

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
    .hospital-card .hospital-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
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
                <h1 class="text-white mb-2 display-hero"><i class="bi bi-building me-3"></i>Hospitals</h1>
                <p class="text-white opacity-75 mb-0">Find the best hospitals near you</p>
            </div>
            <div class="col-md-4 text-md-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white"><i class="bi bi-house me-1"></i>Home</a></li>
                        <li class="breadcrumb-item active text-white"><i class="bi bi-building me-1"></i>Hospitals</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="py-4 bg-surface-low">
    <div class="container">
        <form action="{{ route('front.hospitals.index') }}" method="GET" class="filter-card">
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
                <a href="{{ route('front.hospitals.index') }}" class="btn btn-sm btn-outline-secondary">Clear All Filters</a>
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
            <span class="text-on-surface-variant">Active Filters:</span>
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
                <p class="text-on-surface-variant">Showing {{ $hospitals->count() }} of {{ $hospitals->total() }} hospitals</p>
            </div>
            <div class="col-auto view-toggle">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm active"><i class="bi bi-grid-3x3-gap"></i></button>
                    <button class="btn btn-sm"><i class="bi bi-list"></i></button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($hospitals as $hospital)
            <div class="col-md-6 col-lg-4">
                <div class="card-premium card h-100">
                    <div class="position-relative">
                        <img src="{{ $hospital->image ? asset($hospital->image) : asset('upload/no_image.jpg') }}" class="hospital-img" alt="{{ $hospital->name }}">
                        @if($hospital->featured)
                        <span class="position-absolute top-0 start-0 badge bg-danger m-2"><i class="bi bi-star-fill me-1"></i>Featured</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold ff-heading mb-2">{{ $hospital->name }}</h5>
                        <p class="text-on-surface-variant small mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $hospital->address ?? 'Address not specified' }}
                        </p>
                        @if($hospital->short_description)
                        <p class="card-text small text-on-surface-variant">{{ Str::limit($hospital->short_description, 100) }}</p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $hospital->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                @endfor
                                <span class="text-on-surface-variant small">({{ $hospital->rating }})</span>
                            </div>
                            @if($hospital->number_of_beds)
                            <small class="text-on-surface-variant"><i class="bi bi-hospital me-1"></i>{{ $hospital->number_of_beds }} Beds</small>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('front.hospitals.show', $hospital->slug) }}" class="btn btn-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-building display-1 text-muted"></i>
                <h4 class="mt-3">No hospitals found</h4>
                <p class="text-on-surface-variant">Try adjusting your search criteria</p>
                <a href="{{ route('front.hospitals.index') }}" class="btn btn-primary">Clear Filters</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-5">
            {{ $hospitals->appends(request()->query())->links('components.pagination.bootstrap-5') }}
        </div>
    </div>
</section>
@endsection