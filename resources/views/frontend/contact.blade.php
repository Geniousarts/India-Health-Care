<x-front-layout>
    @section('title',$menu->meta->meta_title ?? 'Contact Us — ' . ($template->site_title ?? ''))
    @section('meta_description', $menu->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template->meta_keywords)



    @php
        $contactPhone = $template->phone ?? '+91-9990366199';
        $contactEmail = $template->email ?? 'info@indihealthcare.com';
        $whatsappUrl = 'https://wa.me/919990366199';
    @endphp

    <section class="portal-hero">
        <div class="hero-orb"></div>
        <div class="container hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">Contact Us</li>
                </ol>
            </nav>
            <div class="hero-badge fade-up"><i class="bi bi-headset"></i> Get In Touch</div>
            <h1 class="hero-title fade-up">Contact Us</h1>
            <p class="hero-subtitle fade-up">We're here to help you with any questions about our healthcare services</p>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card fade-up">
                        <div class="contact-icon" style="background:#e8f5ee;color:var(--primary)"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <h6>Phone</h6>
                            <p><a href="tel:{{ $contactPhone }}" style="color:var(--gray-500);text-decoration:none">{{ $contactPhone }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card fade-up">
                        <div class="contact-icon" style="background:#e8f5ee;color:var(--primary)"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <h6>Email</h6>
                            <p><a href="mailto:{{ $contactEmail }}" style="color:var(--gray-500);text-decoration:none">{{ $contactEmail }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card fade-up">
                        <div class="contact-icon" style="background:#e8f5ee;color:var(--primary)"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h6>Address</h6>
                            <p>{{ $template->address }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card fade-up">
                        <div class="contact-icon" style="background:#e8f5ee;color:var(--primary)"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <h6>WhatsApp</h6>
                            <p><a href="{{ $whatsappUrl }}" target="_blank" style="color:var(--gray-500);text-decoration:none">Chat with us</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="profile-main-card fade-up">
                        <h4><i class="bi bi-send me-2 text-primary-custom"></i>Send Us a Message</h4>
                        <form method="POST" action="{{ route('front.contact.send') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Your name" />
                                    <x-form.input-error :messages="$errors->get('name')" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" name="email" placeholder="Your email" />
                                    <x-form.input-error :messages="$errors->get('email')" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" name="subject" placeholder="Subject" />
                                    <x-form.input-error :messages="$errors->get('subject')" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea class="form-control" name="message" rows="5" placeholder="Write your message here..."></textarea>
                                     <x-form.input-error :messages="$errors->get('message')" />
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-send me-2"></i>Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="profile-main-card fade-up">
                        <h4><i class="bi bi-clock me-2 text-primary-custom"></i>Working Hours</h4>
                        <div class="d-flex justify-content-between py-2"><span class="text-muted">Monday - Saturday</span><span class="fw-semibold">9:00 AM - 6:00 PM</span></div>
                        <hr class="my-1" />
                        <div class="d-flex justify-content-between py-2"><span class="text-muted">Sunday</span><span class="fw-semibold">Emergency Only</span></div>
                        <hr class="my-1" />
                        <div class="d-flex justify-content-between py-2"><span class="text-muted">Emergency</span><span class="fw-semibold text-danger">24/7</span></div>
                        <div class="mt-3 p-3 rounded-3" style="background:var(--gray-100)">
                            <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1"></i> For medical emergencies, please call our 24/7 helpline or visit the nearest Apollo Hospital emergency department.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-front-layout>
