<section class="portal-hero">
    <div class="container hero-content">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge fade-up"><i class="bi bi-patch-check-fill"></i> JCI &middot; NABH &middot; NABL
                    Accredited</div>
                <h1 class="hero-title fade-up">Find the Best <span class="green">Doctors</span> &amp; Hospitals Near You
                </h1>
                <p class="hero-subtitle fade-up">Book appointments instantly with 15,000+ verified doctors across 1,200+
                    trusted hospitals. Your health, our priority.</p>
                <div class="hero-search fade-up">
                    <div class="search-tabs">
                        <button class="search-tab active"><i class="bi bi-person-badge me-1"></i>Doctor</button>
                        <button class="search-tab"><i class="bi bi-building me-1"></i>Hospital</button>
                        <button class="search-tab"><i class="bi bi-grid-3x3-gap me-1"></i>Specialty</button>
                    </div>
                    <div class="search-row">
                        <select class="form-select">
                            <option>Select City</option>
                            <option>Delhi</option>
                            <option>Mumbai</option>
                            <option>Bangalore</option>
                            <option>Hyderabad</option>
                            <option>Noida</option>
                        </select>
                        <input type="text" class="form-control"
                            placeholder="Search doctor, specialty or disease..." />
                        <a href="doctors.php" class="btn btn-primary-custom"><i class="bi bi-search"></i> Search</a>
                    </div>
                </div>
                <div class="hero-stats-row fade-up">
                    <div class="hero-stat-item">
                        <div class="stat-num">15,000+</div>
                        <div class="stat-label">Verified<br>Doctors</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-num">1,200+</div>
                        <div class="stat-label">Trusted<br>Hospitals</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-num">5M+</div>
                        <div class="stat-label">Happy<br>Patients</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-num">100+</div>
                        <div class="stat-label">Cities<br>Covered</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 fade-up">
                <div class="bg-white rounded-4 p-4 shadow-lg">
                    <div class="text-center mb-3">
                        <h5 class="fw-bold mb-1">Free Medical Consultation</h5>
                        <p class="text-muted small">Get Expert Opinion Within 24 Hours</p>
                    </div>
                    <form method="POST" action="{{ route('front.enquiry.send') }}">
                        @csrf
                        <div class="mb-3"><input type="text" name="patient_name" class="form-control rounded-3 py-2"
                                placeholder="Patient Name *" />
                            <x-form.input-error :messages="$errors->get('patient_name')" />
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6"><input type="tel" name="whatsapp_number" class="form-control rounded-3 py-2"
                                    placeholder="WhatsApp No. *" />
                                <x-form.input-error :messages="$errors->get('whatsapp_number')" />

                            </div>
                            <div class="col-md-6"><input type="text" name="country_name" class="form-control rounded-3 py-2"
                                    placeholder="Country *" />
                                <x-form.input-error :messages="$errors->get('country_name')" />

                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control rounded-3 py-2"  name="treatment_history" rows="2" placeholder="Describe your condition briefly..."></textarea>
                            <x-form.input-error :messages="$errors->get('treatment_history')" />
                        </div>
                        <button type="submit" class="btn btn-success w-100 justify-content-center py-2"><i
                                class="bi bi-whatsapp"></i> Consult Specialist Doctor</button>
                    </form>
                    <div class="d-flex justify-content-between mt-3 small text-muted fw-semibold">
                        <span><i class="bi bi-shield-lock text-success"></i> Secure</span>
                        <span><i class="bi bi-check-circle text-success"></i> No Fees</span>
                        <span><i class="bi bi-lightning-fill text-warning"></i> Fast Response</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
