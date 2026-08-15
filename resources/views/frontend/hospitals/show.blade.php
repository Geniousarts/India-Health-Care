<x-front-layout>

    @section('title', $hospital->meta->meta_title ?? $hospital->name . ' — ' . $template->site_title)
    @section('meta_description', $hospital->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $hospital->meta->meta_keywords ?? $template->meta_keywords)

    @section('style')
        <style>
            /* ── Hospital Profile Hero ── */
            .hp-hero {
                position: relative;
                overflow: hidden;
                background: #0b1120;
                color: #fff;
                padding: calc(130px + var(--top-strip-height)) 0 70px;
            }

            .hp-hero::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 18% 20%, rgba(0, 169, 80, 0.18), transparent 35%),
                    radial-gradient(circle at 88% 78%, rgba(0, 135, 81, 0.3), transparent 30%),
                    linear-gradient(135deg, rgba(8, 20, 30, 0.96) 5%, rgba(0, 60, 30, 0.84) 45%, rgba(0, 100, 50, 0.72) 100%);
                z-index: 0;
            }

            .hp-hero-pattern {
                position: absolute;
                inset: 0;
                opacity: 0.22;
                background-image: radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.14) 1px, transparent 0);
                background-size: 24px 24px;
                z-index: 0;
            }

            .hp-hero .container {
                position: relative;
                z-index: 1;
            }

            .hp-breadcrumb-shell {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 8px 16px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.14);
                margin-bottom: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .hp-breadcrumb-shell a {
                color: rgba(255, 255, 255, 0.82);
                text-decoration: none;
            }

            .hp-hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 7px 16px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.11);
                border: 1px solid rgba(255, 255, 255, 0.16);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                margin-bottom: 18px;
            }

            .hp-hero-badge i {
                color: #4ade80;
            }

            .hp-hero-sub-name {
                color: #86efac;
                text-transform: uppercase;
                letter-spacing: 0.28em;
                font-size: 12px;
                font-weight: 700;
                margin-bottom: 16px;
            }

            .hp-hero-title {
                font-family: var(--font-display);
                font-size: clamp(2.3rem, 4.8vw, 4rem);
                line-height: 1.1;
                margin: 0 0 18px;
                color: #fff;
            }

            .hp-hero-title em {
                color: #4ade80;
                font-style: normal;
            }

            .hp-hero-desc {
                color: rgba(255, 255, 255, 0.78);
                font-size: 1.02rem;
                line-height: 1.8;
                max-width: 640px;
                margin-bottom: 24px;
            }

            .hp-rating-row,
            .hp-hero-pill-row {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 18px;
            }

            .hp-glass-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 9px 14px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.14);
                font-size: 12px;
                color: #fff;
            }

            .hp-glass-pill i {
                color: #fbbf24;
            }

            .hp-hero-stats {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                margin-top: 30px;
            }

            .hp-hero-stat {
                min-width: 140px;
                padding-right: 18px;
                border-right: 1px solid rgba(255, 255, 255, 0.16);
            }

            .hp-hero-stat:last-child {
                border-right: 0;
                padding-right: 0;
            }

            .hp-hero-stat .value {
                display: block;
                font-size: 1.85rem;
                font-weight: 800;
                color: #fbbf24;
                line-height: 1;
            }

            .hp-hero-stat .label {
                display: block;
                margin-top: 6px;
                color: rgba(255, 255, 255, 0.7);
                font-size: 12px;
                line-height: 1.4;
            }

            .hp-hero-form {
                background: rgba(255, 255, 255, 0.97);
                border-radius: 26px;
                padding: 28px;
                box-shadow: 0 24px 70px rgba(15, 23, 42, 0.18);
                color: var(--dark);
                border: 1px solid rgba(255, 255, 255, 0.22);
            }

            .hp-hero-form h4 {
                font-size: 1.15rem;
                font-weight: 800;
                margin-bottom: 6px;
            }

            .hp-hero-form p {
                color: var(--gray-500);
                font-size: 13px;
                margin-bottom: 18px;
            }

            .hp-hero-form .quick-info {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #ecfdf5;
                color: #047857;
                padding: 8px 12px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 700;
                margin-bottom: 16px;
            }

            .hp-hero-form .form-label {
                font-size: 11px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                color: var(--gray-500);
            }

            .hp-hero-form .form-control {
                border-radius: 12px;
                padding: 12px 14px;
                border: 1.5px solid var(--gray-200);
                background: var(--gray-50);
                font-size: 14px;
            }

            .hp-hero-form .form-control:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 4px rgba(0, 135, 81, 0.12);
                background: #fff;
            }

            .hp-btn-submit {
                width: 100%;
                border: 0;
                border-radius: 14px;
                padding: 15px 16px;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                color: #fff;
                font-size: 14px;
                font-weight: 800;
                transition: 0.25s ease;
            }

            .hp-btn-submit:hover {
                transform: translateY(-1px);
                box-shadow: 0 12px 28px rgba(0, 135, 81, 0.22);
            }

            /* ── Stats Strip ── */
            .hp-stats-strip {
                margin-top: -30px;
                position: relative;
                z-index: 2;
            }

            .hp-stats-card {
                background: #fff;
                border-radius: 24px;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
                padding: 28px;
                border: 1px solid var(--gray-100);
            }

            .hp-stat-box {
                text-align: center;
                padding: 10px 8px;
            }

            .hp-stat-box .num {
                display: block;
                font-family: var(--font-display);
                font-size: 2.2rem;
                color: var(--primary);
                line-height: 1;
            }

            .hp-stat-box .lbl {
                display: block;
                margin-top: 8px;
                color: var(--gray-500);
                font-size: 13px;
                font-weight: 600;
            }

            /* ── Section Shared ── */
            .hp-section {
                padding: 78px 0;
            }

            .hp-section.soft {
                background: linear-gradient(180deg, var(--gray-50), var(--white));
            }

            .hp-section.dark {
                background: linear-gradient(135deg, #0f172a, #111827);
                color: #fff;
            }

            .hp-section-badge {
                display: inline-block;
                background: var(--primary-light);
                color: var(--primary);
                border-radius: 999px;
                padding: 7px 15px;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                margin-bottom: 14px;
            }

            .hp-section.dark .hp-section-badge {
                background: rgba(255, 255, 255, 0.08);
                color: #4ade80;
            }

            .hp-section-heading {
                font-family: var(--font-display);
                font-size: clamp(1.9rem, 4vw, 2.9rem);
                line-height: 1.15;
                margin-bottom: 14px;
                color: var(--dark);
            }

            .hp-section.dark .hp-section-heading {
                color: #fff;
            }

            .hp-section-heading em {
                color: var(--primary);
                font-style: normal;
            }

            .hp-section.dark .hp-section-heading em {
                color: #4ade80;
            }

            .hp-section-sub {
                max-width: 680px;
                color: var(--gray-500);
                line-height: 1.8;
                margin-bottom: 0;
            }

            .hp-section.dark .hp-section-sub {
                color: rgba(255, 255, 255, 0.72);
            }

            /* ── About ── */
            .hp-about-visual {
                position: relative;
                border-radius: 28px;
                overflow: hidden;
                min-height: 420px;
                box-shadow: 0 16px 40px rgba(0, 48, 135, 0.12);
                background: #ddd;
            }

            .hp-about-visual img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .hp-about-overlay {
                position: absolute;
                left: 18px;
                right: 18px;
                bottom: 18px;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .hp-about-pill {
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(10px);
                border-radius: 18px;
                padding: 14px;
                text-align: center;
            }

            .hp-about-pill strong {
                display: block;
                color: var(--dark);
                font-size: 1.05rem;
            }

            .hp-about-pill span {
                color: var(--gray-500);
                font-size: 12px;
            }

            .hp-about-card {
                background: #fff;
                border: 1px solid var(--gray-100);
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
                border-radius: 24px;
                padding: 28px;
                height: 100%;
            }

            .hp-feature-list {
                display: grid;
                gap: 14px;
                margin-top: 22px;
            }

            .hp-feature-item {
                display: flex;
                align-items: flex-start;
                gap: 12px;
            }

            .hp-feature-item i {
                width: 38px;
                height: 38px;
                border-radius: 12px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: var(--primary-light);
                color: var(--primary);
                flex-shrink: 0;
            }

            .hp-feature-item strong {
                display: block;
                font-size: 14px;
                color: var(--dark);
                margin-bottom: 3px;
            }

            .hp-feature-item span {
                color: var(--gray-500);
                font-size: 13px;
                line-height: 1.6;
            }

            /* ── Cards ── */
            .hp-spec-card,
            .hp-fac-card {
                height: 100%;
                background: #fff;
                border-radius: 22px;
                border: 1px solid var(--gray-100);
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
                transition: 0.28s ease;
                padding: 24px 20px;
                text-align: center;
            }

            .hp-spec-card:hover,
            .hp-fac-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            }

            .hp-spec-card h6,
            .hp-fac-card h6 {
                margin-bottom: 8px;
                font-size: 1rem;
                font-weight: 800;
                color: var(--dark);
            }

            .hp-spec-card p,
            .hp-fac-card p {
                margin-bottom: 0;
                color: var(--gray-500);
                font-size: 13px;
                line-height: 1.7;
            }

            .hp-icon-shell {
                width: 58px;
                height: 58px;
                border-radius: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 16px;
                font-size: 1.4rem;
            }

            /* ── Doctor Cards ── */
            .hp-doc-track {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
                gap: 20px;
            }

            .hp-doc-card {
                background: #fff;
                border-radius: 22px;
                overflow: hidden;
                border: 1px solid var(--gray-100);
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
                transition: 0.28s ease;
                height: 100%;
            }

            .hp-doc-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            }

            .hp-doc-cover {
                position: relative;
                height: 240px;
                overflow: hidden;
            }

            .hp-doc-cover img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: top center;
                transition: transform 0.35s ease;
            }

            .hp-doc-card:hover .hp-doc-cover img {
                transform: scale(1.05);
            }

            .hp-doc-tag {
                position: absolute;
                left: 12px;
                bottom: 12px;
                background: rgba(15, 23, 42, 0.8);
                color: #fff;
                padding: 6px 12px;
                border-radius: 999px;
                font-size: 10px;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .hp-doc-body {
                padding: 18px;
                text-align: center;
            }

            .hp-doc-name {
                font-weight: 800;
                font-size: 1rem;
                color: var(--dark);
                margin-bottom: 4px;
            }

            .hp-doc-meta {
                color: var(--gray-500);
                font-size: 12px;
                line-height: 1.6;
                margin-bottom: 14px;
            }

            .hp-doc-book {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 100%;
                border-radius: 999px;
                padding: 11px 14px;
                text-decoration: none;
                background: var(--primary);
                color: #fff;
                font-size: 12px;
                font-weight: 700;
                transition: 0.25s ease;
            }

            .hp-doc-book:hover {
                background: var(--secondary);
                color: #fff;
            }

            /* ── Map Card ── */
            .hp-map-card {
                overflow: hidden;
                border-radius: 24px;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .hp-map-card iframe {
                display: block;
                width: 100%;
                min-height: 360px;
                border: 0;
            }

            /* ── CTA ── */
            .hp-cta-shell {
                background: linear-gradient(135deg, #064e3b 0%, #008751 48%, #059669 100%);
                border-radius: 30px;
                padding: 54px 28px;
                text-align: center;
                position: relative;
                overflow: hidden;
            }

            .hp-cta-shell::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at top right, rgba(255, 255, 255, 0.12), transparent 26%),
                    radial-gradient(circle at bottom left, rgba(255, 255, 255, 0.08), transparent 26%);
            }

            .hp-cta-shell>* {
                position: relative;
                z-index: 1;
            }

            .hp-cta-shell h2 {
                color: #fff;
                font-family: var(--font-display);
                margin-bottom: 14px;
                font-size: clamp(1.8rem, 3vw, 2.7rem);
            }

            .hp-cta-shell p {
                color: rgba(255, 255, 255, 0.78);
                max-width: 640px;
                margin: 0 auto 24px;
                line-height: 1.8;
            }

            .hp-cta-actions {
                display: flex;
                justify-content: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .hp-cta-btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border-radius: 999px;
                padding: 14px 24px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 800;
                transition: 0.25s ease;
            }

            .hp-cta-btn.primary {
                background: #fff;
                color: var(--primary);
            }

            .hp-cta-btn.primary:hover {
                background: var(--gray-100);
            }

            .hp-cta-btn.outline {
                border: 2px solid rgba(255, 255, 255, 0.38);
                color: #fff;
            }

            .hp-cta-btn.outline:hover {
                border-color: #fff;
            }

            /* ── Full Text ── */
            .hp-text-content {
                font-size: 14px;
                color: var(--gray-600);
                line-height: 1.8;
            }

            .hp-text-content p {
                margin-bottom: 16px;
            }

            /* ── Videos ── */
            .hp-video-wrap {
                position: relative;
                border-radius: 20px;
                overflow: hidden;
                background: #0b1120;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
            }

            .hp-video-wrap iframe {
                display: block;
                width: 100%;
                aspect-ratio: 16 / 9;
                border: 0;
            }

            .hp-video-title {
                font-size: 13px;
                font-weight: 700;
                color: var(--dark);
                margin-top: 10px;
                line-height: 1.5;
            }

            /* ── Responsive ── */
            @media (max-width: 991.98px) {
                .hp-hero {
                    padding: calc(100px + var(--top-strip-height)) 0 54px;
                }

                .hp-hero-form {
                    margin-top: 24px;
                }

                .hp-about-overlay {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 767.98px) {
                .hp-hero-title {
                    font-size: 2rem;
                }

                .hp-hero-desc {
                    font-size: 0.95rem;
                }

                .hp-hero-stat {
                    min-width: 110px;
                    border-right: 0;
                    padding-right: 0;
                }

                .hp-section {
                    padding: 56px 0;
                }

                .hp-stats-card,
                .hp-about-card,
                .hp-hero-form {
                    padding: 22px;
                }

                .hp-doc-cover {
                    height: 210px;
                }
            }

            /* ── Fade Up Animation ── */
            .fade-up {
                opacity: 0;
                transform: translateY(24px);
                transition: opacity 0.6s ease, transform 0.6s ease;
            }

            .fade-up.visible {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    @endsection


    {{-- ===== HERO SECTION ===== --}}
    <section class="hp-hero">
        <div class="hp-hero-pattern"></div>
        <div class="container">
            {{-- Breadcrumb --}}
            <div class="hp-breadcrumb-shell fade-up">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('front.hospitals.index') }}">Hospitals</a>
                <span>/</span>
                <span>{{ $hospital->name }}</span>
            </div>

            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hp-hero-badge fade-up"><i class="bi bi-building"></i> Hospital Profile</div>
                    <div class="hp-hero-sub-name fade-up">
                        {{ $hospital->address ? Str::limit($hospital->address, 30) : 'Healthcare Excellence' }}</div>
                    <h1 class="hp-hero-title fade-up">{{ $hospital->name }}</h1>
                    <p class="hp-hero-desc fade-up">
                        {{ $hospital->short_description ? Str::limit(strip_tags($hospital->short_description), 200) : 'Advanced tertiary care, multidisciplinary treatment planning with experienced specialists.' }}
                    </p>

                    {{-- Rating --}}
                    @if ($hospital->rating)
                        <div class="hp-rating-row fade-up">
                            <div class="hp-glass-pill">
                                <i class="bi bi-star-fill"></i>
                                <span>{{ number_format($hospital->rating, 1) }} / 5 Rating</span>
                            </div>
                            <div class="hp-glass-pill"><i class="bi bi-patch-check-fill"></i> Verified Hospital</div>
                        </div>
                    @endif

                    {{-- Info Pills --}}
                    <div class="hp-hero-pill-row fade-up">
                        @if ($hospital->address)
                            <div class="hp-glass-pill"><i class="bi bi-geo-alt-fill"></i>
                                {{ Str::limit($hospital->address, 35) }}</div>
                        @endif
                        <div class="hp-glass-pill"><i class="bi bi-shield-check"></i> Patient Support</div>
                        @if ($hospital->phone)
                            <div class="hp-glass-pill"><i class="bi bi-telephone-fill"></i> 24/7 Helpline</div>
                        @endif
                    </div>

                    {{-- Stats --}}
                    <div class="hp-hero-stats fade-up">
                        @if ($hospital->number_of_beds)
                            <div class="hp-hero-stat">
                                <span class="value">{{ $hospital->number_of_beds }}+</span>
                                <span class="label">Beds and critical care</span>
                            </div>
                        @endif
                        <div class="hp-hero-stat">
                            <span class="value">{{ $doctors->count() }}+</span>
                            <span class="label">Senior doctors &amp; specialists</span>
                        </div>
                        @if ($hospital->year_established)
                            <div class="hp-hero-stat">
                                <span class="value">{{ now()->year - $hospital->year_established }}+</span>
                                <span class="label">Years of clinical trust</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Enquiry Form --}}
                <div class="col-lg-5">
                    <div class="hp-hero-form fade-up" id="enquiryForm">
                        <h4>Free Medical Consultation</h4>
                        <p>Get Expert Opinion Within 24 Hours.</p>
                        <div class="quick-info justify-content-center d-flex"><i
                                class="bi bi-lightning-charge-fill"></i> Our coordinator contacts you in 2 hrs</div>
                        <form method="POST" action="{{ route('front.enquiry.send') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Patient Name<span class="text-danger">*</span></label>
                                <input type="hidden" name="hospital_id" class="form-control"
                                    value="{{ $hospital->id }}" />

                                <input type="text" name="patient_name" class="form-control"
                                    placeholder="Patient Name*" />
                                <x-form.input-error :messages="$errors->get('patient_name')" />
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">WhatsApp Number<span
                                                class="text-danger">*</span></label>
                                        <input type="tel" name="whatsapp_number" class="form-control"
                                            placeholder="Enter WhatsApp Number*" />
                                        <x-form.input-error :messages="$errors->get('whatsapp_number')" />
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">Country Name <span
                                                class="text-danger">*</span></label>
                                        <input type="tel" name="country_name" class="form-control"
                                            placeholder="Enter phone number" value="India" />
                                        <x-form.input-error :messages="$errors->get('country_name')" />
                                    </div>
                                </div>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Treatment History</label>
                                <textarea class="form-control" name="treatment_history" rows="3" placeholder="Describe your condition briefly..."></textarea>
                                <x-form.input-error :messages="$errors->get('treatment_history')" />
                            </div>

                            <button type="submit" class="hp-btn-submit d-block text-center text-decoration-none"> <i
                                    class="bi bi-send me-2"></i> Submit Enquiry</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS STRIP ===== --}}
    <div class="hp-stats-strip">
        <div class="container">
            <div class="hp-stats-card fade-up">
                <div class="row g-3">
                    @if ($hospital->number_of_beds)
                        <div class="col-6 col-lg-3">
                            <div class="hp-stat-box">
                                <span class="num">{{ $hospital->number_of_beds }}+</span>
                                <span class="lbl">Beds</span>
                            </div>
                        </div>
                    @endif
                    <div class="col-6 col-lg-3">
                        <div class="hp-stat-box">
                            <span class="num">{{ $doctors->count() }}+</span>
                            <span class="lbl">Doctors</span>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="hp-stat-box">
                            <span class="num">{{ $specialties->count() }}+</span>
                            <span class="lbl">Departments</span>
                        </div>
                    </div>
                    @if ($hospital->year_established)
                        <div class="col-6 col-lg-3">
                            <div class="hp-stat-box">
                                <span class="num">{{ $hospital->year_established }}</span>
                                <span class="lbl">Established</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== ABOUT SECTION ===== --}}
    <section class="hp-section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="hp-about-visual fade-up">
                        <img src="{{ $hospital->image
                            ? asset($hospital->image)
                            : ($hospital->small_image
                                ? asset($hospital->small_image)
                                : asset('upload/no_image_doctor.jpg')) }}"
                            alt="{{ $hospital->name }}">
                        <div class="hp-about-overlay">
                            @if ($hospital->number_of_beds)
                                <div class="hp-about-pill">
                                    <strong>{{ $hospital->number_of_beds }}+</strong>
                                    <span>Bed Capacity</span>
                                </div>
                            @endif
                            <div class="hp-about-pill">
                                <strong>{{ $doctors->count() }}+</strong>
                                <span>Experienced Specialists</span>
                            </div>
                            <div class="hp-about-pill">
                                <strong>{{ $specialties->count() }}+</strong>
                                <span>Clinical Departments</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hp-about-card fade-up">
                        <div class="hp-section-badge">Hospital Overview</div>
                        <h2 class="hp-section-heading">{{ $hospital->name }}</h2>
                        <p class="hp-section-sub">
                            {{ $hospital->short_description ? strip_tags($hospital->short_description) : 'Comprehensive healthcare services with multidisciplinary teams.' }}
                        </p>
                        <div class="hp-feature-list">
                            <div class="hp-feature-item">
                                <i class="bi bi-hospital"></i>
                                <div>
                                    <strong>Integrated Tertiary Care</strong>
                                    <span>Complex medical and surgical services delivered through coordinated specialty
                                        teams.</span>
                                </div>
                            </div>
                            <div class="hp-feature-item">
                                <i class="bi bi-globe-central-south-asia"></i>
                                <div>
                                    <strong>International Patient Support</strong>
                                    <span>Dedicated guidance for travel, appointments, documentation, and virtual
                                        follow-up.</span>
                                </div>
                            </div>
                            <div class="hp-feature-item">
                                <i class="bi bi-cpu"></i>
                                <div>
                                    <strong>Clinical Excellence</strong>
                                    <span>Advanced medical technology and evidence-driven treatment protocols.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== SPECIALTIES SECTION ===== --}}
    @if ($specialties->isNotEmpty())
        <section class="hp-section soft">
            <div class="container">
                <div class="mb-5 fade-up">
                    <div class="hp-section-badge">Specialties</div>
                    <h2 class="hp-section-heading">Centers of excellence and <em>specialist teams</em></h2>
                    <p class="hp-section-sub">Focused programs across surgical, medical, and critical care disciplines.
                    </p>
                </div>
                <div class="row g-4">
                    @foreach ($specialties as $specialty)
                        <div class="col-6 col-md-4 col-lg-3 fade-up">
                            <div class="hp-spec-card">
                                <div class="hp-icon-shell"
                                    style="background:{{ $specialty->bg_color ?? 'var(--primary-light)' }}; color:{{ $specialty->color ?? 'var(--primary)' }}">
                                    <i class="bi {{ $specialty->icon ?? 'bi-grid-3x3-gap' }}"></i>
                                </div>
                                <h6>{{ $specialty->name }}</h6>
                                <p>{{ $specialty->description ?? Str::limit(strip_tags($specialty->text ?? ''), 80) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== DOCTORS SECTION ===== --}}
    @if ($doctors->isNotEmpty())
        <section class="hp-section">
            <div class="container">
                <div class="mb-5 fade-up">
                    <div class="hp-section-badge">Doctors</div>
                    <h2 class="hp-section-heading">Meet leading <em>consultants</em> at this hospital</h2>
                    <p class="hp-section-sub">Experienced specialists providing comprehensive care across departments.
                    </p>
                </div>
                <div class="hp-doc-track">
                    @foreach ($doctors as $doctor)
                        <div class="hp-doc-card fade-up">
                            <div class="hp-doc-cover">
                                <img class="w-100"
                                    src="{{ $doctor->profile_image ? asset($doctor->profile_image) : 'upload/no_image_doctor.png' }}"
                                    alt="{{ $doctor->full_name }}">
                                <div class="hp-doc-tag">{{ $doctor->specialties()->first()?->name ?? 'Specialist' }}
                                </div>
                            </div>
                            <div class="hp-doc-body">
                                <div class="hp-doc-name">{{ $doctor->full_name }}</div>
                                <div class="hp-doc-meta">
                                    {{ $doctor->short_description ? Str::limit(strip_tags($doctor->short_description), 60) : 'Experienced Consultant' }}
                                </div>
                                <a href="{{ route('front.doctors.show', $doctor->slug) }}" class="hp-doc-book">
                                    <i class="bi bi-calendar-check"></i> View Profile
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== FACILITIES SECTION ===== --}}
    @if ($facilities->isNotEmpty())
        <section class="hp-section soft">
            <div class="container">
                <div class="mb-5 fade-up">
                    <div class="hp-section-badge">Facilities</div>
                    <h2 class="hp-section-heading">Patient services, comfort, and <em>critical support</em></h2>
                    <p class="hp-section-sub">Comprehensive care environment covering emergency response, diagnostics,
                        and patient services.</p>
                </div>
                <div class="row g-4">
                    @foreach ($facilities as $facility)
                        <div class="col-6 col-lg-4 fade-up">
                            <div class="hp-fac-card">
                                <div class="hp-icon-shell"
                                    style="background:var(--primary-light); color:var(--primary)">
                                    <i class="bi {{ $facility->icon ?? 'bi-building-gear' }}"></i>
                                </div>
                                <h6>{{ $facility->name }}</h6>
                                <p>{{ $facility->description ?? 'State-of-the-art facility for comprehensive patient care.' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== FULL DETAILS ===== --}}
    @if ($hospital->text)
        <section class="hp-section">
            <div class="container">
                <div class="mb-4 fade-up">
                    <div class="hp-section-badge">Full Details</div>
                    <h2 class="hp-section-heading">Complete information about <em>{{ $hospital->name }}</em></h2>
                </div>
                <div class="hp-about-card fade-up hp-text-content">
                    {!! $hospital->text !!}
                </div>
            </div>
        </section>
    @endif

    {{-- ===== VIDEOS SECTION ===== --}}
    @php
        $videos = $hospital->videos()->where('status', 1)->get();
    @endphp
    @if ($videos->isNotEmpty())
        <section class="hp-section soft">
            <div class="container">
                <div class="mb-5 fade-up">
                    <div class="hp-section-badge">Videos</div>
                    <h2 class="hp-section-heading">Inside <em>{{ $hospital->name }}</em></h2>
                    <p class="hp-section-sub">Take a closer look at the hospital infrastructure, departments, and care
                        facilities.</p>
                </div>
                <div class="row g-4">
                    @foreach ($videos as $video)
                        @php
                            preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w-]{11})/', $video->url, $matches);
                            $videoId = $matches[1] ?? null;
                        @endphp
                        @if ($videoId)
                            <div class="col-md-6 fade-up">
                                <div class="hp-video-wrap">
                                    <iframe loading="lazy" allowfullscreen
                                        src="https://www.youtube.com/embed/{{ $videoId }}"
                                        title="{{ $video->title }}"></iframe>
                                </div>
                                @if ($video->title)
                                    <div class="hp-video-title">{{ $video->title }}</div>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== MAP SECTION ===== --}}
    <section class="hp-section dark">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5 fade-up">
                    <div class="hp-section-badge">Location</div>
                    <h2 class="hp-section-heading">Visit the hospital or plan your route with <em>our care desk</em>
                    </h2>
                    <p class="hp-section-sub mb-4">{{ $hospital->address ?: $hospital->name . ', India' }}</p>
                    <div class="hp-hero-pill-row">
                        <div class="hp-glass-pill"><i class="bi bi-geo-alt-fill"></i> Hospital location</div>
                        <div class="hp-glass-pill"><i class="bi bi-car-front-fill"></i> Direction support available
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 fade-up">
                    <div class="hp-map-card">
                        <iframe loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q={{ urlencode($hospital->address ?: $hospital->name) }}&output=embed">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA SECTION ===== --}}
    <section class="hp-section">
        <div class="container">
            <div class="hp-cta-shell fade-up">
                <h2>Ready to discuss treatment, appointments, or hospital selection?</h2>
                <p>Our coordination team can help shortlist specialists, arrange consultations, and guide the next step
                    based on your condition.</p>
                <div class="hp-cta-actions">
                    <a class="hp-cta-btn primary" href="#enquiryForm"><i class="bi bi-calendar-check"></i> Request
                        Callback</a>
                    <a class="hp-cta-btn outline" href="tel:{{ $template->phone ?? '#' }}"><i
                            class="bi bi-telephone"></i> Call Now</a>
                </div>
            </div>
        </div>
    </section>

    @section('script')
        <script>
            (function() {
                var fadeItems = document.querySelectorAll('.fade-up');
                if ('IntersectionObserver' in window) {
                    var observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.12
                    });
                    fadeItems.forEach(function(el) {
                        observer.observe(el);
                    });
                } else {
                    fadeItems.forEach(function(el) {
                        el.classList.add('visible');
                    });
                }
            })();
        </script>
    @endsection
</x-front-layout>
