@props(['template'])
@php
    $site = App\Models\SiteSetting::select(
        'site_title',
        'logo',
        'email',
        'phone',
        'address',
        'about',
        'facebook',
        'twitter',
        'pinterest',
        'instagram',
        'youtube',
        'copywrite'
    )->find(1);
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
                <a href="index.html">Home</a>
                <a href="doctors.html">Find Doctors</a>
                <a href="hospitals.html">Hospitals</a>
                <a href="specialties.html">Specialties</a>
                <a href="health-packages.html">Health Packages</a>
                <a href="blog.html">Blog</a>
                <a href="about.html">About Us</a>
                <a href="contact.html">Contact</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Doctors</h5>
                <a href="doctors.html?specialty=cardiology">Cardiology</a>
                <a href="doctors.html?specialty=neurology">Neurology</a>
                <a href="doctors.html?specialty=orthopedics">Orthopedics</a>
                <a href="doctors.html?specialty=oncology">Oncology</a>
                <a href="doctors.html?specialty=pediatrics">Pediatrics</a>
                <a href="doctors.html">View All</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Hospitals</h5>
                <a href="hospital-profile.html?id=1">Apollo Delhi</a>
                <a href="hospital-profile.html?id=2">Apollo Mumbai</a>
                <a href="hospital-profile.html?id=3">Apollo Bangalore</a>
                <a href="hospital-profile.html?id=4">Apollo Hyderabad</a>
                <a href="hospital-profile.html?id=5">Apollo Noida</a>
                <a href="hospitals.html">View All</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Support</h5>
                <a href="contact.html">Contact Us</a>
                <a href="faq.html">FAQ</a>
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms of Use</a>
                <a href="login.html">Login</a>
                <a href="register.html">Register</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="mb-0">Copyrights &copy;  {{ date('Y')  . ' ' .$site->copywrite }}. All Rights Reserved. </p>
        </div>
    </div>
</footer>


<div class="mobile-bottom-nav">
    <a href="index.html" class="active"><i class="bi bi-house-door"></i>Home</a>
    <a href="doctors.html"><i class="bi bi-search"></i>Search</a>
    <a href="booking.html" class="nav-book-btn"><i class="bi bi-calendar-check"></i>Book</a>
    <a href="login.html"><i class="bi bi-person"></i>Login</a>
    <a href="tel:+919990366199"><i class="bi bi-telephone"></i>Call</a>
</div>

<button id="backToTop" class="btn btn-primary-custom rounded-circle position-fixed"
    style="bottom:80px;right:20px;width:44px;height:44px;padding:0;display:none;z-index:999" aria-label="Back to top"><i
        class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('frontend/assets/js/data.js') }}"></script>
<script src="{{ asset('frontend/assets/js/main.js') }}"></script>
