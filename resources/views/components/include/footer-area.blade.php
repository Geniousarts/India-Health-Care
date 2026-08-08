@props(['template'])
@php
    $site = $template;
    $quickLinks = App\Models\Menu::where('group_id', 2)->where('status', 0)->orderBy('position')->get();
    $legalLinks = App\Models\Menu::where('group_id', 4)->where('status', 0)->orderBy('position')->get();
    $footerSpecialties = App\Models\Specialty::where('status', 0)->orderBy('name')->take(6)->get();
    $footerHospitals = App\Models\Hospital::where('status', 0)->orderBy('name')->take(5)->get();
@endphp

<footer class="portal-footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <img src="{{ asset($site->logo) }}" style="height:40px;" alt="{{ $site->site_title }}" />
                @if ($site->about)
                    <p class="mt-3 small pe-lg-4">{{ $site->about }}</p>
                @endif
                @if ($site->address)
                    <p class="small mt-3"><i class="bi bi-geo-alt-fill text-primary-custom me-2"></i>{{ $site->address }}
                    </p>
                @endif
                @if ($site->phone)
                    <p class="small"><a href="tel:+{{ $site->phone }}"><i
                                class="bi bi-telephone-fill text-primary-custom me-2"></i> +91-{{ $site->phone }}</a>
                    </p>
                @endif
                @if ($site->email)
                    <p class="small"><a href="mailto:{{ $site->email }}"><i
                                class="bi bi-envelope-fill text-primary-custom me-2"></i>{{ $site->email }}</a>
                @endif
                </p>
                <div class="social-links">
                    @if ($site->facebook)
                        <a href="{{ $site->facebook }}" target="_blank" rel="noopener">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif

                    @if ($site->twitter)
                        <a href="{{ $site->twitter }}" target="_blank" rel="noopener">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    @endif

                    @if ($site->instagram)
                        <a href="{{ $site->instagram }}" target="_blank" rel="noopener">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif

                    @if (!empty($site->linkedin))
                        <a href="{{ $site->linkedin }}" target="_blank" rel="noopener">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif

                    @if ($site->youtube)
                        <a href="{{ $site->youtube }}" target="_blank" rel="noopener">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif

                    @if ($site->pinterest)
                        <a href="{{ $site->pinterest }}" target="_blank" rel="noopener">
                            <i class="bi bi-pinterest"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Quick Links</h5>
                <a href="{{ route('home') }}">Home</a>
                @foreach ($quickLinks as $menu)
                    <a href="{{ $menu->type === 0 ? '/page/'.$menu->url : url($menu->url) }}">{{ $menu->title }}</a>
                @endforeach
            </div>
            <div class="col-6 col-lg-2">
                <h5>Doctors</h5>
                @foreach ($footerSpecialties as $specialty)
                    <a href="{{ route('front.doctors.specialty', $specialty->slug) }}">{{ $specialty->name }}</a>
                @endforeach
                <a href="{{ route('front.doctors.index') }}">View All</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Hospitals</h5>
                @foreach ($footerHospitals as $hospital)
                    <a href="{{ route('front.hospitals.show', $hospital->slug) }}">{{ $hospital->name }}</a>
                @endforeach
                <a href="{{ route('front.hospitals.index') }}">View All</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Support</h5>
                <a href="{{ route('front.contact') }}">Contact Us</a>
                @foreach ($legalLinks as $menu)
                    <a href="{{ $menu->type === 1 ? $menu->url : url($menu->url) }}">{{ $menu->title }}</a>
                @endforeach
            </div>
        </div>
        <div class="footer-bottom">
                <div class="container">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

                        <!-- Copyright -->
                        <div class="mb-2 mb-md-0">
                            &copy; {{ date('Y') . ' ' . $site->copywrite }}. All Rights Reserved.
                        </div>

                        <!-- Footer Links -->
                        <div class="footer-links d-flex gap-2">
                            <a href="{{ url('page/terms-and-conditions') }}">Terms &amp; Conditions</a> <span class="mt-1">|</span>
                            <a href="{{ url('page/privacy-policy') }}">Privacy Policy</a>
                        </div>

                    </div>
                </div>

        </div>
    </div>
</footer>


<div class="mobile-bottom-nav">
    <a href="{{ route('home') }}" class="active"><i class="bi bi-house-door"></i>Home</a>
    <a href="{{ route('front.doctors.index') }}"><i class="bi bi-search"></i>Search</a>
    <a href="{{ route('front.doctors.index') }}" class="nav-book-btn"><i class="bi bi-calendar-check"></i>Book</a>
    <a href="{{ route('front.contact') }}"><i class="bi bi-person"></i>Contact</a>
    <a href="tel:+919990366199"><i class="bi bi-telephone"></i>Call</a>
</div>

<button id="backToTop" class="btn btn-primary-custom rounded-circle position-fixed"
    style="right:20px;display:none;z-index:999" aria-label="Back to top"><i class="bi bi-arrow-up px-3"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('frontend/assets/js/data.js') }}"></script>
<script src="{{ asset('frontend/assets/js/main.js') }}"></script>
