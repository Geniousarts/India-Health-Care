<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    
@php
    $template = App\Models\SiteSetting::find(1);

    $menus = App\Models\Menu::select('url', 'title', 'type')
        ->group(1)
        ->active(0)
        ->orderBy('position')
        ->get();

    // Dynamic SEO values
    $seoTitle = trim($__env->yieldContent('title')) ?: 'Medical Tourism in India | Treat India';

    $seoDescription = trim($__env->yieldContent('meta_description'))
        ?: 'Explore affordable medical treatment in India with Treat India. Connect with leading hospitals and experienced doctors.';

    $seoKeywords = trim($__env->yieldContent('meta_keywords'));

    $canonicalUrl = trim($__env->yieldContent('canonical_url'))
        ?: url()->current();

    $ogTitle = trim($__env->yieldContent('og_title')) ?: $seoTitle;

    $ogDescription = trim($__env->yieldContent('og_description'))
        ?: $seoDescription;

    $ogImage = trim($__env->yieldContent('og_image'))
        ?: asset($template?->favicon);

    $twitterTitle = trim($__env->yieldContent('twitter_title')) ?: $ogTitle;

    $twitterDescription = trim($__env->yieldContent('twitter_description'))
        ?: $ogDescription;

    $twitterImage = trim($__env->yieldContent('twitter_image'))
        ?: $ogImage;
@endphp

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<title>{{ $seoTitle }}</title>

<meta name="description" content="{{ $seoDescription }}">

@if($seoKeywords)
<meta name="keywords" content="{{ $seoKeywords }}">
@endif

<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="robots" content="index, follow, max-image-preview:large">

<link rel="icon" href="{{ asset($template?->favicon) }}">

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Canonical URL -->
<link rel="canonical" href="{{ $canonicalUrl }}">

<!-- Open Graph -->
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:site_name" content="Treat India">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:locale" content="en_IN">

<!-- Twitter Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $twitterTitle }}">
<meta name="twitter:description" content="{{ $twitterDescription }}">
<meta name="twitter:image" content="{{ $twitterImage }}">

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

        /* Keep original custom language switcher CSS */
        .goog-te-banner-frame,
        .skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        .goog-te-gadget {
            position: fixed !important;
            left: -9999px !important;
            top: -9999px !important;
            width: 1px !important;
            height: 1px !important;
            overflow: hidden !important;
            opacity: 0 !important;
            pointer-events: none !important;
            font-size: 0 !important;
        }

        .lang-wrap {
            position: relative;
            z-index: 1000;
        }

        .lang-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            height: 36px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #2d3748;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
        }

        .lang-menu {
            display: none;
            position: absolute;
            top: calc(100% + 7px);
            right: 0;
            width: 210px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            z-index: 9999;
        }

        .lang-wrap.open .lang-menu {
            display: block;
        }

        .lang-list {
            max-height: 250px;
            overflow-y: auto;
            padding: 5px 0;
        }

        .lang-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            font-size: 13px;
            color: #334155;
            cursor: pointer;
            transition: 0.2s;
        }

        .lang-item:hover {
            background: #f1f5f9;
        }

        .lang-item.active {
            background: #f1f5f9;
            color: var(--primary);
            font-weight: 700;
        }

        .lang-no-result {
            padding: 12px;
            font-size: 11px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
    <!-- End layout styles -->

    <!-- Google Translate -->
    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>

<body>
    {!! $template->body_script !!}
    <div class="content-wrapper">

        <div class="top-strip">
           {!! $template->disclaimer !!}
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

   <script src="{{ asset('frontend/assets/js/lang-switcher.js') }}"></script>
</body>


</html>
