<!DOCTYPE html>
<html lang="en">

<head>
    <x-seo-head />
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
    <link rel="preload"
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=Jost:wght@300;400;500;600&family=Montserrat:wght@400;500;600;700&display=swap"
        as="style">
    @stack('head')
</head>

<body>

    <x-nav />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />
    <x-lightbox />

    <script src="{{ asset('main.js') }}" defer></script>
    @stack('scripts')

</body>

</html>
