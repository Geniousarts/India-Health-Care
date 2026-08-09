<x-front-layout>
    @section('title', $menu->meta->meta_title ?? 'Thank You — ' . $template->meta_title ?? config('app.name') ?? '')
    @section('meta_description', $menu->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template->meta_keywords)
    @php
        $contactPhone = $template->phone ?? '+91-880-009-4414';
        $contactEmail = $template->email ?? 'info@indihealthcare.com';
        $message = $template->message ?? 'info@indihealthcare.com';
    @endphp


    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6">
                <div class="card shadow border-0 text-center">
                    <div class="card-body p-5">
                        <div class="display-1 text-success mb-3">✓</div>

                        <h2 class="fw-bold">Thank You!</h2>

                        <p class="text-muted mt-3">
                            Your enquiry has been submitted successfully.
                            Our team will contact you shortly.
                        </p>

                        <div class="ty-redirect">
                            Redirecting to home in <span id="countdown">15</span>s &nbsp;·&nbsp;
                            <a href="{{ route('home') }}">Go now →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    @section('script')

        <script>
            let secs = 15;
            const el = document.getElementById('countdown');
            const timer = setInterval(() => {
                secs--;
                el.textContent = secs;
                if (secs <= 0) {
                    clearInterval(timer);
                    window.location.href = {{ route('home') }};
                }
            }, 1000);

            (function spawnConfetti() {
                const colors = ['#0f6cba', '#1490d9', '#f5a623', '#25D366', '#1e3a5f'];
                const container = document.body;
                for (let i = 0; i < 60; i++) {
                    const d = document.createElement('div');
                    const size = Math.random() * 8 + 5;
                    Object.assign(d.style, {
                        position: 'fixed',
                        top: '-10px',
                        left: Math.random() * 100 + 'vw',
                        width: size + 'px',
                        height: size + 'px',
                        background: colors[Math.floor(Math.random() * colors.length)],
                        borderRadius: Math.random() > .5 ? '50%' : '2px',
                        opacity: Math.random() * .8 + .2,
                        zIndex: 9999,
                        animation: `fall ${Math.random() * 3 + 2}s linear ${Math.random() * 2}s forwards`,
                        transform: `rotate(${Math.random() * 360}deg)`,
                    });
                    container.appendChild(d);
                    setTimeout(() => d.remove(), 6000);
                }
            })();
        </script>
        <style>
            @keyframes fall {
                to {
                    transform: translateY(110vh) rotate(720deg);
                    opacity: 0;
                }
            }
        </style>
    @stop
</x-front-layout>
