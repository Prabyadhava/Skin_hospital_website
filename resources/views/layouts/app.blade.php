<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Srii Clinic | Dermatology & Cosmetology')</title>
    <meta name="description" content="@yield('description', config('clinic.summary'))">
    <meta name="theme-color" content="#F7F5F0">
    <meta property="og:title" content="@yield('title', 'Srii Clinic | Dermatology & Cosmetology')">
    <meta property="og:description" content="@yield('description', config('clinic.summary'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/photos/hero.webp') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg">
    <script>document.documentElement.classList.add('js')</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.structured-data')
</head>
<body class="@yield('body-class')">
    <a class="skip-link" href="#main">Skip to content</a>
    @include('partials.header')
    <main id="main" tabindex="-1">
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('dialogs')
</body>
</html>
