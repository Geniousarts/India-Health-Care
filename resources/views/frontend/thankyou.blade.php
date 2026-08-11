<x-front-layout>
    @section('title', $menu->meta->meta_title ?? 'Thank You — ' . $template->meta_title ?? config('app.name') ?? '')
    @section('meta_description', $menu->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template->meta_keywords)
    @php
        $patientName = $patient_name ?? null;
        $message = $message ?? $template->message ?? 'Your enquiry has been received. A care coordinator will reach out on WhatsApp within 2 hours.';
    @endphp

    @section('style')
        <style>
            .ty-check {
                width: 88px;
                height: 88px;
                margin: 0 auto 26px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, var(--secondary), var(--primary));
                color: #fff;
                font-size: 44px;
                box-shadow: 0 12px 30px rgba(0, 135, 81, 0.35);
                position: relative;
            }

            .ty-check::before {
                content: '';
                position: absolute;
                inset: -10px;
                border-radius: 50%;
                border: 2px solid rgba(85, 230, 161, 0.55);
                animation: ty-pulse 2s ease-out infinite;
            }

            @keyframes ty-pulse {
                0% {
                    transform: scale(0.92);
                    opacity: 0.9;
                }

                100% {
                    transform: scale(1.25);
                    opacity: 0;
                }
            }

            .ty-step {
                text-align: center;
                padding: 30px 20px;
                background: #fff;
                border: 1px solid var(--gray-100);
                border-radius: var(--radius);
                height: 100%;
                position: relative;
                overflow: hidden;
                box-shadow: var(--shadow-sm);
            }

            .ty-step::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--primary), var(--accent));
                opacity: 0;
                transition: opacity var(--transition);
            }

            .ty-step:hover::before {
                opacity: 1;
            }

            .ty-step-num {
                font-family: var(--font-display);
                font-size: 2rem;
                font-weight: 500;
                color: var(--primary);
                line-height: 1;
                margin-bottom: 10px;
            }

            .ty-step-title {
                font-weight: 800;
                font-size: 1.05rem;
                color: var(--dark);
                margin-bottom: 6px;
            }

            .ty-step-text {
                font-size: 0.9rem;
                color: var(--gray-500);
                margin: 0;
                line-height: 1.6;
            }

            .ty-btn-outline {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 32px;
                border-radius: 50px;
                font-weight: 800;
                font-size: 14px;
                color: var(--primary);
                border: 2px solid var(--primary);
                background: #fff;
                text-decoration: none;
                transition: var(--transition);
            }

            .ty-btn-outline:hover {
                background: var(--primary);
                color: #fff;
                transform: translateY(-2px);
                box-shadow: 0 8px 24px rgba(0, 135, 81, 0.25);
            }

            @media (prefers-reduced-motion: reduce) {
                .ty-check::before {
                    animation: none;
                    opacity: 0.3;
                }

                .fade-up {
                    transition: none;
                    transform: none;
                }
            }
        </style>
    @endsection

    {{-- ===== CONFIRMATION HERO ===== --}}
    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content text-center">
            <div class="ty-check fade-up"><i class="bi bi-check-lg"></i></div>
            <span class="hero-badge fade-up" style="transition-delay: 80ms;"><i class="bi bi-patch-check-fill"></i>
                Enquiry received</span>
            <h1 class="hero-title fade-up" style="transition-delay: 160ms;">Thank You{{ $patientName ? ', ' . $patientName : '' }}!</h1>
            <p class="hero-subtitle mx-auto fade-up" style="transition-delay: 240ms;">{{ $message }}</p>
        </div>
    </section>

    {{-- ===== WHAT HAPPENS NEXT ===== --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5 fade-up">
                <span class="section-badge"><i class="bi bi-lightning-charge"></i> What happens next</span>
            </div>

            <ol class="ty-steps row g-4 list-unstyled mb-0">
                <li class="col-md-4 fade-up">
                    <div class="ty-step">
                        <div class="ty-step-num">01</div>
                        <h3 class="ty-step-title">Enquiry received</h3>
                        <p class="ty-step-text">Your details reached our care desk.</p>
                    </div>
                </li>
                <li class="col-md-4 fade-up" style="transition-delay: 100ms;">
                    <div class="ty-step">
                        <div class="ty-step-num">02</div>
                        <h3 class="ty-step-title">Coordinator reaches out</h3>
                        <p class="ty-step-text">Expect a call on WhatsApp within 2 hours.</p>
                    </div>
                </li>
                <li class="col-md-4 fade-up" style="transition-delay: 200ms;">
                    <div class="ty-step">
                        <div class="ty-step-num">03</div>
                        <h3 class="ty-step-title">Treatment plan shared</h3>
                        <p class="ty-step-text">Receive an expert opinion and next steps.</p>
                    </div>
                </li>
            </ol>

            <div class="text-center mt-5 fade-up">
                <a href="{{ route('front.hospitals.index') }}" class="btn btn-primary-custom me-2 mb-2"><i
                        class="bi bi-hospital me-1"></i> Explore hospitals</a>
                <a href="{{ route('home') }}" class="ty-btn-outline mb-2"><i class="bi bi-arrow-left me-1"></i> Back to
                    home</a>
            </div>
        </div>
    </section>
</x-front-layout>
