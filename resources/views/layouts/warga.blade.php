<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'DigiSurat')</title>

    @vite(['resources/css/warga.css', 'resources/js/warga.js'])
</head>
<body class="min-h-screen bg-stone-50 text-lg text-stone-900">
    @yield('content')
</body>
</html>
