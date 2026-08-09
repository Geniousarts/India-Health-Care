<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @php
    $template = App\Models\SiteSetting::find(1);
    $menus=  App\Models\Menu::select('url', 'title', 'type')
    ->group(1)
    ->active(0)
    ->orderBy('position')
    ->get();

    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- Place favicon.ico in the root directory -->
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')" />
    <meta name="keywords" content="@yield('meta_keywords')" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset($template->favicon) }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- CSS here -->


	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/portal.css') }}" />
    @yield('style')
    <!-- End layout styles -->
</head>

<body>
    <div class="content-wrapper">

		<div class="top-strip">India Healthcare is a patient-awareness and hospital outreach platform supporting treatment planning with leading hospitals in India.</div>

		<!-- header-top area start -->
        <x-include.header-area :$template :$menus />
        <!-- header-top area end -->


        {{ $slot }}

    </div>
        <!-- footer area start -->
        <x-include.footer-area :$template></x-include.footer-area>
        <!-- footer area end -->

             <!-- Extra js for this page -->
        @yield('script')
</body>


</html>
