<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','HABITUSSPA')</title>
  <!-- LINKS DE CSS Y SCRIPTS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" media="(max-width: 991.98px)">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/cartas_servicios_home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/cartas_servicios_servicios.css') }}">
  <link rel="stylesheet" href="{{ asset('css/banner_home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/contactanos_home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
  <link rel="stylesheet" href="{{ asset('css/quienes_somos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/contactanos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/view-transitions.css') }}">
  <!-- LINKS DE PREFETCH (ayuda para view.transitions.js)-->
  <link rel="prefetch" href="{{ url('/') }}" as="document">
  <link rel="prefetch" href="{{ route('servicios') }}" as="document">
  <link rel="prefetch" href="{{ route('quienes_somos') }}" as="document">
  <link rel="prefetch" href="{{ route('contactanos') }}" as="document">

  {{-- Stack for page-specific styles --}}
  @stack('styles')
  <link rel="stylesheet" href="{{ asset('css/cssm/mobile.css') }}" media="(max-width: 991.98px)">

  <script src="{{ asset('js/contactanos_home.js') }}" defer></script>
  <script src="{{ asset('js/efecto_aparicion.js') }}" defer></script>
  <script src="{{ asset('js/qs-stats-counter.js') }}" defer></script>
  <script src="{{ asset('js/footer_pill_simple.js') }}" defer></script>
  <script src="{{ asset('js/servicio-modal.js') }}" defer></script>
  <script src="{{ asset('js/services-selection.js') }}" defer></script>
  <script>
    (function(){
      var loadApp = function(){
        var s = document.createElement('script');
        s.src = "{{ asset('build/assets/app-BT_xUhiF.js') }}";
        s.defer = true;
        s.crossOrigin = 'anonymous';
      document.head.appendChild(s);
    };
      if ('requestIdleCallback' in window) requestIdleCallback(loadApp, {timeout:2000}); else window.addEventListener('load', loadApp);
    })();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="{{ asset('js/view-transitions.js') }}" defer></script>
</head>

<!-- Hola programador!, hoy es 20/11/25, el dia de hoy ya fue subido el proyecto al hostinger, de momento esta todo funcional, respondiendo un poco a lo que queria
    el cliente, una pagina de consultoria, el proyecto fue hecho con LARAVEL y blade (php + html), para explicarte rapido un poco lo que es el orden de este, en /public/css, tienes todo
    lo que es el css de las vistas, ademas de el css general que esta en la carpeta de cssm. Pasando ya a las vistas en si, todas se encuentran en resources/views-->
    
<!-- En esa seccion tenemos lo que son las bases de las vistas, y lo que son los partials de estas bases, los vas a ver como partials_xxx, dividi en diferentes secciones las paginas para un mayor
    orden a la hora de hacer cada una, tienes lo que es la base_solida que es la vista en la que nos encontramos ahora, si conoces de laravel ya sabras que es la hoja MADRE que extiende a todas las 
    otras VISTAS, aqui se encuentra principalmente lo que va a ir en todas las paginas, deje lo que es el [header - content(contenido de las otras vistas) - Footer],-->

<!-- La base de datos se encuentra subida al hostinger, esta se puede gestionar mediante el phpmyadmin, actualmente se encuentra completa con lo que son las solicitudes recibidas en paginas
    , esta pagina posee un /login, el cual es administrativo, le deje unas credenciales al cliente en las cuales tienes las tuyas que tienen el nombre de admin!-->

<!-- el proyecto te lo dejare subido a un github, el link sera publico para que puedas descargarlo: https://github.com/1111121131/HABITUSSPA-->

<!-- Suerte programador!!-->


<body class="bg-[#f7f7fb] text-stone-900">
  <div id="vt-root" class="vt-root" data-vt-root>
    <!-- HEADER SECTION -->
    @include('layouts.partials_base_solida.header')
    <!-- END HEADER SECTION -->





    
    <!-- HOME / CONTACTO / SERVICIOS / SOBRE NOSOTROS -->
    <main class="min-h-screen vt-main">@yield('content')</main>
  </div>


  

  <!-- FOOTER SECTION -->
  @include('layouts.partials_base_solida.footer_pill')
  @include('layouts.partials_base_solida.footer')
  <!-- END FOOTER SECTION -->

  {{-- Stack for page-specific scripts --}}
  @stack('scripts')
</body>
</html>
