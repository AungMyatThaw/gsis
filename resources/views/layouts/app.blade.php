<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | GSIS</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('css/alert.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>

    <x-alert />

    @yield('content')

    <script src="{{ asset('js/alert.js') }}" defer></script>
    @yield('scripts')
</body>
</html>