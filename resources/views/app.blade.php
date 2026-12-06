<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title inertia>SI Pantau TPS | DLH Kabupaten Indramayu</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    <x-inertia::head />
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=1">
<style id="logo-contrast-override">
    .react-uptd .uptd-brand-logo {
        background: #f7f8ed;
        border: 1px solid #dce8cf;
        border-radius: 12px;
        padding: 4px;
        box-sizing: border-box;
        object-fit: contain;
    }
</style>
</head>
<body>
    <x-inertia::app />
</body>
</html>