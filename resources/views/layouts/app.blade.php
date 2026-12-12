<!DOCTYPE html>
<html lang="{{ $currentLang ?? app()->getLocale() }}" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','ZarGames') - ZarGames</title>
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="bg-ink text-bone antialiased">
<div class="grain"></div>
@include('partials.flash')
@include('partials.header')
@yield('content')
@include('partials.footer')
<script src="{{ asset('assets/js/vendor/gsap.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/ScrollTrigger.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/lenis.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
