<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Admin | HABITUSSPA')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" media="(max-width: 991.98px)">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/contactanos.css') }}">
  @stack('styles')
  <link rel="stylesheet" href="{{ asset('css/cssm/mobile.css') }}" media="(max-width: 991.98px)">
</head>
<body class="bg-[#f7f7fb] text-stone-900">
  <main>@yield('content')</main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  @stack('scripts')
</body>
</html>
