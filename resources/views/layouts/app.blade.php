<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $desa->nama_desa ?? 'Desa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @if($faviconDesa = img_first('logo'))<link rel="icon" href="{{ $faviconDesa }}">@endif
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    @include('layouts.partials.navbar')
    <main>@yield('content')</main>
    @include('layouts.partials.footer')
    @include('layouts.partials.wa-float')
    <script src="{{ asset('js/core.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
