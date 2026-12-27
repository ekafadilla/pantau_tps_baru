<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sipantau-tps.png') }}?v=2">
    <title inertia>SI Pantau TPS | DLH Kabupaten Indramayu</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    <x-inertia::head />
</head>
<body>
    <x-inertia::app />
</body>
</html>