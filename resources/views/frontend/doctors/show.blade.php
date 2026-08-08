<x-front-layout>

    @section('title', $doctor->meta->meta_title ?? $doctor->full_name . ' — ' . config('app.name'))
    @section('meta_description', $doctor->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $doctor->meta->meta_keywords ?? $template->meta_keywords)

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('front.doctors.index') }}"
                            style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Doctors</a>
                    </li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">
                        {{ $doctor->full_name }}</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-person-badge"></i> Doctor Profile</div>
            <h1 class="hero-title fade-up">{{ $doctor->full_name }}</h1>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="profile-sidebar">
                        <img src="{{ $doctor->profile_image ? asset($doctor->profile_image) : 'https://via.placeholder.com/200?text=Doctor' }}"
                            alt="{{ $doctor->full_name }}" class="profile-img" />
                        <div class="sidebar-name">{{ $doctor->full_name }}</div>
                        <div class="sidebar-qual">
                            {{ $doctor->educations()->first()?->degree ?? '' }}
                            @if ($specialtyNames)
                                &middot; {{ $specialtyNames[0] ?? '' }}
                            @endif
                        </div>
                        <div class="sidebar-rating">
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
                        <div class="sidebar-fee">
                            {{ MONEY }}{{ number_format($doctor->consultation_price ?? 0) }}
                            <small>+ Consultation Fee</small>
                        </div>
                        {{-- <a href="{{ route('appointments.create', $doctor->slug) }}"
                            class="btn btn-primary-custom w-100 justify-content-center mb-3">
                            <i class="bi bi-calendar-check"></i> Book Appointment
                        </a> --}}
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-label"><i class="bi bi-info-circle me-1 text-primary-custom"></i>Specialties
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($specialtyNames as $name)
                                <span class="spec-tag">{!! $name !!}</span>
                            @endforeach
                        </div>
                        @if ($doctor->hospital)
                            <div class="sidebar-divider"></div>
                            <div class="sidebar-label">Hospital</div>
                            <a href="{{ route('front.hospitals.show', $doctor->hospital->slug) }}"
                                class="text-decoration-none">
                                <div class="hospital-mini-card">
                                    <img class="img-fluid"src="{{ $doctor->hospital->logo ? asset($doctor->hospital->logo) : 'upload/no_image_doctor' }}"
                                        alt="{{ $doctor->hospital->name }}" />
                                    <div>
                                        <p class="h-name">{{ $doctor->hospital->name }}</p>
                                        <p class="h-city"><i class="bi bi-geo-alt"></i>
                                            {{ $doctor->hospital->address }}</p>
                                    </div>
                                </div>
                            </a>
                        @endif
                        @if ($doctor->phone || $doctor->email)
                            <div class="sidebar-divider"></div>
                            <div class="sidebar-label">Contact</div>
                            @if ($doctor->phone)
                                <div class="sidebar-text"><i class="bi bi-telephone me-1 text-primary-custom"></i>
                                    {{ $doctor->phone }}</div>
                            @endif
                            @if ($doctor->email)
                                <div class="sidebar-text"><i class="bi bi-envelope me-1 text-primary-custom"></i>
                                    {{ $doctor->email }}</div>
                            @endif
                        @endif
                        @if ($doctor->address)
                            <div class="sidebar-divider"></div>
                            <div class="sidebar-label">Location</div>
                            <div class="sidebar-text"><i class="bi bi-geo-alt me-1 text-primary-custom"></i>
                                {{ $doctor->address }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-8">
                    @if ($doctor->short_description || $doctor->bio)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-person-badge me-2 text-primary-custom"></i>About
                                {{ $doctor->full_name }}</h4>
                            <p class="mb-0" style="font-size:14px;color:var(--gray-600);line-height:1.8">
                                {{ $doctor->short_description ?: Str::limit(strip_tags($doctor->bio), 500) }}
                            </p>
                        </div>
                    @endif

                    @php
                        $educations = $doctor->educations()->get();
                    @endphp
                    @if ($educations->isNotEmpty())
                        <div class="profile-main-card">
                            <h4><i class="bi bi-mortarboard me-2 text-primary-custom"></i>Education &amp; Training</h4>
                            @foreach ($educations as $edu)
                                <div class="timeline-item">
                                    @if ($edu->year_completed)
                                        <div class="year">{{ $edu->year_completed }}</div>
                                    @endif
                                    <div class="title">{{ $edu->degree }}</div>
                                    @if ($edu->institution)
                                        <div class="desc">{{ $edu->institution }}</div>
                                    @endif
                                    @if ($edu->text)
                                        <div class="desc">{{ $edu->text }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($specialtyNames)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-grid-3x3-gap me-2 text-primary-custom"></i>Specializations</h4>
                            <div class="d-flex flex-wrap">
                                @foreach ($specialtyNames as $name)
                                    <span class="spec-tag">{!! $name !!}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($serviceNames)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-heart-pulse me-2 text-primary-custom"></i>Services &amp; Treatments</h4>
                            <div class="row g-2">
                                @foreach ($serviceNames as $name)
                                    <div class="col-6 col-md-4">
                                        <div class="p-2 px-3 rounded-3"
                                            style="background:var(--gray-100);font-size:13px;font-weight:500">
                                            <i class="bi bi-check2 text-success me-1"></i>{{ $name }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($doctor->text)
                        <div class="profile-main-card">
                            <h4><i class="bi bi-file-text me-2 text-primary-custom"></i>Full Profile</h4>
                            <div style="font-size:14px;color:var(--gray-600);line-height:1.8">
                                {!! $doctor->text !!}
                            </div>
                        </div>
                    @endif

                    @if ($relatedDoctors->isNotEmpty())
                        <div class="profile-main-card">
                            <h4><i class="bi bi-people me-2 text-primary-custom"></i>Related Doctors</h4>
                            <div class="row g-3">
                                @foreach ($relatedDoctors as $related)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="doctor-card">
                                            <div class="doc-img-wrap">
                                                <img class="w-100"
                                                    src="{{ $related->profile_image
                                                        ? asset($related->profile_image)
                                                        : asset('upload/no_image_doctor.png') }}"
                                                    alt="{{ $related->full_name }}" />
                                            </div>
                                            <div class="doc-body">
                                                <h5 class="doc-name">{{ $related->full_name }}</h5>
                                                <div class="doc-rating">
                                                    <span class="stars">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= floor($related->rating))
                                                                <i class="bi bi-star-fill text-warning"></i>
                                                            @elseif($i - $related->rating < 1)
                                                                <i class="bi bi-star-half text-warning"></i>
                                                            @else
                                                                <i class="bi bi-star text-warning"></i>
                                                            @endif
                                                        @endfor
                                                    </span>
                                                    <span
                                                        class="num">{{ number_format($related->rating, 1) }}</span>
                                                </div>
                                            </div>
                                            <div class="doc-footer">
                                                <a href="{{ route('front.doctors.show', $related->slug) }}"
                                                    class="btn btn-outline-custom btn-sm w-100">View Profile</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-front-layout>
