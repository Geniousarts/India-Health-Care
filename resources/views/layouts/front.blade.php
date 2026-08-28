<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @php
        $template = App\Models\SiteSetting::find(1);
        $menus = App\Models\Menu::select('url', 'title', 'type')->group(1)->active(0)->orderBy('position')->get();

    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- Place favicon.ico in the root directory -->
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')" />
    <meta name="keywords" content="@yield('meta_keywords')" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset($template?->favicon) }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- CSS here -->


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/portal.css') }}" />
    {!! $template->script !!}
    @yield('style')

    <style>
        .float-whatsapp-wrap {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .float-whatsapp-wrap::before {
            content: "";
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 2px solid #25d366;
            opacity: 0;
            animation: fw-pulse 2.4s ease-out 3;
            pointer-events: none;
        }

        .float-whatsapp {
            display: inline-flex;
            align-items: center;
            height: 60px;
            max-width: 60px;
            border-radius: 30px;
            overflow: hidden;
            background: linear-gradient(135deg, #25d366, #128c7e);
            color: #fff;
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(18, 140, 126, 0.35);
            transition: max-width 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.35s ease, transform 0.2s ease;
        }

        .float-whatsapp .fw-icon {
            flex: 0 0 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            line-height: 1;
        }

        .float-whatsapp .fw-label {
            white-space: nowrap;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.01em;
            padding-right: 22px;
            opacity: 0;
            transform: translateX(-6px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .float-whatsapp:hover,
        .float-whatsapp:focus-visible {
            max-width: 220px;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(18, 140, 126, 0.45);
        }

        .float-whatsapp:hover .fw-label,
        .float-whatsapp:focus-visible .fw-label {
            opacity: 1;
            transform: translateX(0);
        }

        .float-whatsapp:focus-visible {
            outline: 3px solid #128c7e;
            outline-offset: 3px;
        }

        @keyframes fw-pulse {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            50% {
                opacity: 0.6;
            }
            100% {
                opacity: 0;
                transform: scale(1.25);
            }
        }

        @media (hover: none) {
            .float-whatsapp {
                max-width: 220px;
            }

            .float-whatsapp .fw-label {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .float-whatsapp-wrap::before {
                display: none;
            }

            .float-whatsapp {
                transition: none;
            }
        }
    </style>
    <!-- End layout styles -->
</head>

<body>
      {!! $template->body_script !!}
    <div class="content-wrapper">

        <div class="top-strip">
            <marquee>{{ $template->disclaimer }}</marquee>
        </div>

        <!-- header-top area start -->
        <x-include.header-area :$template :$menus />
        <!-- header-top area end -->
        {{ $slot }}

    </div>
    <!-- footer area start -->
    <x-include.footer-area :$template></x-include.footer-area>
    <!-- footer area end -->
    <div class="float-whatsapp-wrap">
        <a href="https://api.whatsapp.com/send?phone=91{{ $template?->phone }}&text=Hello%2C%20I%20need%20healthcare%20assistance"
            class="float-whatsapp" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
            <span class="fw-icon"><i class="bi bi-whatsapp"></i></span>
            <span class="fw-label">Chat with us</span>
        </a>
    </div>
    <!-- Extra js for this page -->
    @yield('script')
</body>


</html>
