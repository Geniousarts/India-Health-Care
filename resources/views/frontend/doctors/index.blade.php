<x-front-layout>
    @section('title', $menu->meta->meta_title ?? 'Find Doctors —' . ($template->site_title ?? ''))
    @section('meta_description', $menu->meta->meta_description ?? $template?->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template?->meta_keywords)

    @php
        $currentSpecialty = request('specialty') ? $specialties->firstWhere('id', request('specialty')) : null;
        $meta_description = Cache::get('meta_description');
        $meta_keywords = Cache::get('meta_keywords');
    @endphp
    @section('title', $menu->meta->meta_title ?? ('Find Doctors — ' . $template?->meta_title ?? ($template->site_title
        ?? '')))
    @section('meta_description', $menu->meta->meta_description ?? $template?->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template?->meta_keywords)

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('front.doctors.index') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Find
                            Doctors</a></li>
                    @if ($currentSpecialty)
                        <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">
                            {{ $currentSpecialty->name }}</li>
                    @else
                        <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">All
                            Doctors</li>
                    @endif
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-person-badge"></i>
                {{ $currentSpecialty ? $currentSpecialty->name : 'Find a Specialist' }}</div>
            <h1 class="hero-title fade-up">
                {{ $currentSpecialty ? $currentSpecialty->name . ' Specialists' : 'Find a Doctor' }}</h1>
            <p class="hero-subtitle fade-up">
                {{ $currentSpecialty ? 'Browse our ' . $currentSpecialty->name . ' specialists and book appointments instantly' : 'Search from India\'s top specialists and book appointments instantly' }}
            </p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <button class="filter-toggle-btn" id="filterToggle" type="button"><i class="bi bi-funnel"></i>
                        Filters <i class="bi bi-chevron-down ms-auto"></i></button>
                    <div class="filter-sidebar sticky-lg-top collapsible" style="top:100px">
                        <form method="GET" action="{{ route('front.doctors.index') }}" id="filterForm">
                            <div class="filter-section">
                                <h6 class="filter-label"><i class="bi bi-search me-1"></i>Search</h6>
                                <input type="text" class="form-control" name="search"
                                    value="{{ request('search') }}" placeholder="Doctor name..." />
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label"><i class="bi bi-grid-3x3-gap me-1"></i>Specialty</h6>
                                <select class="form-select" name="specialty">
                                    <option value="">All Specialties</option>
                                    @foreach ($specialties as $specialty)
                                        <option value="{{ $specialty->id }}" @selected(request('specialty') == $specialty->id)>
                                            {{ $specialty->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label"><i class="bi bi-building me-1"></i>Hospital</h6>
                                <select class="form-select" name="hospital">
                                    <option value="">All Hospitals</option>
                                    @foreach ($hospitals as $hospital)
                                        <option value="{{ $hospital->id }}" @selected(request('hospital') == $hospital->id)>
                                            {{ $hospital->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label"><i class="bi bi-person me-1"></i>Gender</h6>
                                <div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="genAny"
                                            value="" @checked(!request('gender')) />
                                        <label class="form-check-label" for="genAny">Any</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="genMale"
                                            value="male" @checked(request('gender') === 'male') />
                                        <label class="form-check-label" for="genMale">Male</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="genFemale"
                                            value="female" @checked(request('gender') === 'female') />
                                        <label class="form-check-label" for="genFemale">Female</label>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label"><i class="bi bi-currency-dollar me-1"></i>Fee Range</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-muted">Up to {{ MONEY }}<span
                                            id="feeLabel">{{ request('max_price', 2000) }}</span></span>
                                </div>
                                <input type="range" class="fee-slider" name="max_price" id="filterFee" min="10"
                                    max="5000" step="15" value="{{ request('max_price', 2000) }}" />
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>{{ MONEY }}10</span>
                                    <span>{{ MONEY }}5,000+</span>
                                </div>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label"><i class="bi bi-star me-1"></i>Sort By</h6>
                                <select class="form-select" name="sort">
                                    <option value="">Latest</option>
                                    <option value="rating" @selected(request('sort') === 'rating')>Rating (High to Low)</option>
                                    <option value="price_low" @selected(request('sort') === 'price_low')>Fee (Low to High)</option>
                                    <option value="price_high" @selected(request('sort') === 'price_high')>Fee (High to Low)</option>
                                    <option value="name" @selected(request('sort') === 'name')>Name (A-Z)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 justify-content-center mt-3"><i
                                    class="bi bi-funnel"></i> Apply Filters</button>
                            <a href="{{ route('front.doctors.index') }}"
                                class="btn btn-outline-custom w-100 justify-content-center mt-2"><i
                                    class="bi bi-arrow-counterclockwise"></i> Reset</a>
                        </form>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div class="result-count">
                            Showing <strong>{{ $doctors->total() }}</strong>
                            doctor{{ $doctors->total() !== 1 ? 's' : '' }}
                        </div>
                    </div>
                    <div class="row g-4" id="doctorGrid">
                        @forelse ($doctors as $doctor)
                            <div class="col-6 col-md-6 col-lg-4 col-xl-4">
                                <div class="doctor-card fade-up">
                                    <div class="doc-img-wrap img-wrap">
                                        <a href="{{ route('front.doctors.show', $doctor->slug) }}">
                                            <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image_doctor.png') }}"
                                                alt="{{ $doctor->full_name }}" loading="lazy" class="doc-img" />
                                        </a>
                                        @if ($doctor->specialties->isNotEmpty())
                                            <div class="doc-specialty-label">
                                                {{ $doctor->specialties->first()->name }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="doc-body">
                                        <h5 class="doc-name">{{ $doctor->full_name }}</h5>
                                        <p class="doc-qual">
                                            {{ $doctor->educations()->first()?->degree ?? '' }}
                                            @if ($doctor->educations()->first()?->institution)
                                                &middot; {{ $doctor->educations()->first()?->institution ?? '' }}
                                            @endif
                                        </p>
                                        <div class="doc-meta">
                                            <span><i class="bi bi-building"></i>
                                                {{ $doctor->hospital->name ?? '' }}</span>
                                        </div>
                                        <div class="doc-rating">
                                            <span class="stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= floor($doctor->rating))
                                                        <i class="bi bi-star-fill text-warning"></i>
                                                    @elseif($i - $doctor->rating < 1)
                                                        <i class="bi bi-star-half text-warning"></i>
                                                    @else
                                                        <i class="bi bi-star text-warning"></i>
                                                    @endif
                                                @endfor
                                            </span>
                                            <span class="num">{{ number_format($doctor->rating, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="doc-footer">
                                        <div class="doc-fee">
                                            {{ MONEY }}{{ number_format($doctor->consultation_price ?? 0) }}
                                            <small>+</small>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('front.doctors.show', $doctor->slug) }}"
                                                class="btn btn-sm btn-outline-custom">Profile</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">No doctors match your criteria</h5>
                                <p class="small text-muted">Try adjusting your filters</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $doctors->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-front-layout>
