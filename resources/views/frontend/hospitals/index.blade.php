<x-front-layout>
     @section('title', $menu->meta->meta_title ?? 'Browse Hospitals — ' . $template->site_title ?? '')
    @section('meta_description', $menu->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template->meta_keywords)

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a>
                    </li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">Hospitals</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-building"></i> Our Network</div>
            <h1 class="hero-title fade-up">Browse Hospitals</h1>
            <p class="hero-subtitle fade-up">India's largest healthcare network with state-of-the-art facilities across
                100+ cities</p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="filter-sidebar sticky-lg-top" style="top:100px">
                        <h6 class="filter-label mb-3"><i class="bi bi-funnel me-1"></i>Filter Hospitals</h6>
                        <form method="GET" action="{{ route('front.hospitals.index') }}">
                            <div class="filter-section">
                                <h6 class="filter-label">Search</h6>
                                <input type="text" class="form-control" name="search"
                                    value="{{ request('search') }}" placeholder="Hospital name or city..." />
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label">Location</h6>
                                <select class="form-select" name="location">
                                    <option value="">All Locations</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" @selected(request('location') == $location->id)>
                                            {{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label">Specialty</h6>
                                <select class="form-select" name="specialty">
                                    <option value="">All Specialties</option>
                                    @foreach ($specialties as $specialty)
                                        <option value="{{ $specialty->id }}" @selected(request('specialty') == $specialty->id)>
                                            {{ $specialty->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label">Min Rating</h6>
                                <select class="form-select" name="min_rating">
                                    <option value="">Any Rating</option>
                                    <option value="4" @selected(request('min_rating') == 4)>4+ stars</option>
                                    <option value="3" @selected(request('min_rating') == 3)>3+ stars</option>
                                    <option value="2" @selected(request('min_rating') == 2)>2+ stars</option>
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label">Bed Capacity</h6>
                                <select class="form-select" name="min_beds">
                                    <option value="">Any Size</option>
                                    <option value="500" @selected(request('min_beds') == 500)>500+ Beds</option>
                                    <option value="200" @selected(request('min_beds') == 200)>200+ Beds</option>
                                    <option value="100" @selected(request('min_beds') == 100)>100+ Beds</option>
                                    <option value="50" @selected(request('min_beds') == 50)>50+ Beds</option>
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label">Sort By</h6>
                                <select class="form-select" name="sort">
                                    <option value="">Latest</option>
                                    <option value="rating" @selected(request('sort') === 'rating')>Rating</option>
                                    <option value="name" @selected(request('sort') === 'name')>Name (A-Z)</option>
                                    <option value="beds" @selected(request('sort') === 'beds')>Bed Capacity</option>
                                </select>
                            </div>
                            <div class="filter-section">
                                <h6 class="filter-label">Featured Only</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="featured" value="1"
                                        @checked(request('featured')) id="featuredOnly" />
                                    <label class="form-check-label" for="featuredOnly">Featured Hospitals</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 justify-content-center mt-3"><i
                                    class="bi bi-funnel"></i> Apply</button>
                            <a href="{{ route('front.hospitals.index') }}"
                                class="btn btn-outline-custom w-100 justify-content-center mt-2"><i
                                    class="bi bi-arrow-counterclockwise"></i> Reset</a>
                        </form>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="result-count pb-3">
                        Showing <strong>{{ $hospitals->total() }}</strong>
                        hospital{{ $hospitals->total() !== 1 ? 's' : '' }}
                    </div>
                    <div class="row g-4" id="hospitalGrid">
                        @forelse ($hospitals as $hospital)
                            <div class="col-md-6 col-lg-4">
                                <div class="hospital-card fade-up">
                                    <div class="hosp-cover">
                                        <a href="{{ route('front.hospitals.show', $hospital->slug) }}">
                                            <img src="{{ $hospital->image
                                                ? asset($hospital->image)
                                                : asset('upload/no_image_doctor.png') }}"
                                                alt="{{ $hospital->name }}" />
                                        </a>
                                    </div>
                                    <div class="hosp-body">
                                        <h5 class="hosp-name">{{ $hospital->name }}</h5>
                                        <p class="hosp-city">
                                            <i class="bi bi-geo-alt-fill"></i>
                                            {{ $hospital->address ?: $hospital->locations()->first()?->name ?? '' }}
                                        </p>
                                        <div class="hosp-stats">
                                            <span>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                {{ number_format($hospital->rating ?? 0, 1) }}
                                            </span>
                                            <span>
                                                <i class="bi bi-person-badge text-secondary-custom"></i>
                                                {{ $hospital->doctors->count() }}+ Doctors
                                            </span>
                                        </div>
                                        <div class="hosp-badges">
                                            @if ($hospital->year_established)
                                                <span class="badge bg-primary">Est.
                                                    {{ $hospital->year_established }}</span>
                                            @endif
                                            @if ($hospital->number_of_beds)
                                                <span class="badge bg-primary">{{ $hospital->number_of_beds }}
                                                    Beds</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('front.hospitals.show', $hospital->slug) }}"
                                            class="btn btn-outline-custom btn-sm w-100 mt-2">
                                            View Hospital <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-building fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">No hospitals found</h5>
                                <p class="small text-muted">Try adjusting your search criteria</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $hospitals->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-front-layout>
