<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $festival['name'] . ' Festival')</title>
    <meta name="description" content="{{ $festival['tagline'] }}. A fictional festival concept site.">
    <link rel="icon" href="{{ asset('images/zt-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@500;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body-class')">
    <canvas id="bg" aria-hidden="true"></canvas>
    <div class="grain" aria-hidden="true"></div>
    <div class="cursor" id="cursor" aria-hidden="true"></div>

    @include('partials.header')

    <main id="top">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
