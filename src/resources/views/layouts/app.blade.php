<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MWHS')</title>

    {{-- BOOTSTRAP & PLUGINS CSS --}}
    @if (file_exists(public_path('plugins/bootstrap/css/bootstrap.min.css')))
        <link rel="stylesheet" href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('plugins/icofont/icofont.min.css') }}">
        <link rel="stylesheet" href="{{ asset('plugins/slick-carousel/slick/slick.css') }}">
        <link rel="stylesheet" href="{{ asset('plugins/slick-carousel/slick/slick-theme.css') }}">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- TAILWIND (app.css via Vite) --}}
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @endif

    {{-- THEME CSS utama (SELALU sebagai <link rel="stylesheet"> biasa) --}}
    @if (file_exists(public_path('css/style.css')))
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endif

    {{-- Sedikit base style saja, jangan override warna link di sini --}}
    <style>
        html, body {height:100%;}
        body {
            margin:0;
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            color:#6F8BA4;
            -webkit-font-smoothing:antialiased;
        }

        .banner {
            min-height:480px;
            display:flex;
            align-items:center;
            background-size:cover;
            background-position:center;
        }

        .btn {
            display:inline-block;
            transition:transform .12s ease, background .12s ease;
        }

        .page-offset{height:90px;}
        @media(max-width:991px){
            .page-offset{height:70px}
            .banner{min-height:420px}
        }
    </style>

    {{-- Khusus halaman beranda --}}
    @if (request()->is('/') || request()->is('beranda'))
        @if (file_exists(public_path('css/beranda.css')))
            <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
        @endif
        <style>
            .banner .block h1{font-size:60px; line-height:1.15; color:#185a9d; margin:0 0 18px;}
            .banner .block p{color:#2e2e2e;}
            .btn-main-2, .btn-main-2:focus{background:linear-gradient(135deg,#43cea2,#185a9d); color:#fff;}
            @media(max-width:480px){ .banner .block h1{font-size:38px;} }
        </style>
    @endif

    @stack('styles')
</head>

<body id="top">
    <header>
        @include('partials.navbar')
    </header>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- JS plugins --}}
    @if (file_exists(public_path('plugins/jquery/jquery.js')))
        <script src="{{ asset('plugins/jquery/jquery.js') }}"></script>
        <script src="{{ asset('plugins/bootstrap/js/popper.js') }}"></script>
        <script src="{{ asset('plugins/bootstrap/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('plugins/counterup/jquery.easing.js') }}"></script>
        <script src="{{ asset('plugins/slick-carousel/slick/slick.min.js') }}"></script>
        <script src="{{ asset('plugins/counterup/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('plugins/shuffle/shuffle.min.js') }}"></script'>
        <script src="{{ asset('plugins/counterup/jquery.counterup.min.js') }}"></script>
        <script src="{{ asset('plugins/google-map/map.js') }}"></script>
    @else
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    @endif

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA&callback=initMap"></script>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/app.js'])
    @endif

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/contact.js') }}"></script>

    @stack('scripts')
</body>
</html>
