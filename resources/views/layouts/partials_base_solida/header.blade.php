<header class="absolute top-0 left-0 w-full z-50">
  <div class="bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="relative h-20 flex items-center">
      </div>
    </div>
  </div>

  @push('scripts')
  @endpush
</header>




<section class="hero">
  {{--LOGO--}}
  <a href="{{ url('/') }}" class="site-logo" aria-label="Habitus inicio">
    <img src="{{ asset('images/Logo_header.png') }}" alt="Habitus" class="site-logo__img" />
  </a>
  <a href="{{ route('contactanos') }}" class="contact-btn contact-btn--hero" aria-label="Contáctanos">Contáctanos</a>
  {{--BOTONES DE NAVEGACION--}}
    <nav class="site-nav" aria-label="Main navigation">
    <a href="{{ url('/') }}" class="site-nav__link">Inicio</a>
    <a href="{{ route('servicios') }}" class="site-nav__link">Servicios</a>
    <a href="{{ route('quienes_somos') }}" class="site-nav__link">Sobre nosotros</a>
  </nav>
  <div class="hero__bg-wrap">
    @php
      $heroJpegPath = public_path('images/hero.jpeg');
      $heroBlurPath = public_path('images/hero-blur.jpg');
      $usePreblur = file_exists($heroBlurPath);
      $heroSrc = $usePreblur
        ? asset('images/hero-blur.jpg').'?v='.filemtime($heroBlurPath)
        : asset('images/hero.jpeg').'?v='.filemtime($heroJpegPath);
    @endphp
    <img src="{{ $heroSrc }}" alt="Fachada moderna"
      class="hero__bg{{ $usePreblur ? ' is-preblur' : '' }}"
      @unless($usePreblur)
        style="-webkit-filter: blur(8px) !important; filter: blur(3px) !important; transform: scale(1.01) !important;"
      @endunless
      loading="eager" decoding="async">
  </div> <!-- ZOOM DE LA IMAGEN WRAPPER -->

  <div class="hero__overlay"></div>

  <!-- TEXTO PRINCIPAL -->
  <div class="hero__content">
  <h1 class="js-animate-up" data-animate-force="1" style="--animate-duration:600ms; --animate-delay:120ms;">En Habitus Cambiamos Vidas</h1>
  <p class="js-animate-up" data-animate-force="1" style="--animate-duration:600ms; --animate-delay:300ms;">
        Asesoría inmobiliaria que marca la diferencia en cada decisión.
Te acompañamos con experiencia, compromiso y una visión integral para que cada elección sea una oportunidad de crecimiento y bienestar.
    </p>
  </div>

  <!-- PÍLDORAS 1 -->
  <div class="hero__pills {{ Route::currentRouteNamed('contactanos') ? 'is-contact' : '' }} {{ (Route::currentRouteNamed('quienes_somos') || Route::currentRouteNamed('servicios')) ? 'is-whoare' : '' }}">
    @if (Route::currentRouteNamed('contactanos'))
      {{-- Versión para /contactanos: pill centrada con texto e ícono --}}
      <div class="pill pill--left is-center" aria-hidden="true">
        <div>
          <p class="pill__title js-animate-up" data-animate-delay="120ms" data-animate-force="1" style="margin:0; text-align:center;">Contáctanos</p>
        </div>
      </div>
      <div class="pill pill--right is-center" aria-hidden="true">
        <div style="display:flex;align-items:center;justify-content:center;height:100%; ">
          <img src="{{ asset('images/Contactanos_icon.png') }}" alt="Contacto" class="pill__icon pill_icon js-animate-up" data-animate-delay="160ms" data-animate-force="1" style="--animate-duration:600ms; --animate-delay:180ms; --animate-icon-offset-y:42px;" />
        </div>
      </div>
    @elseif (Route::currentRouteNamed('quienes_somos'))
      {{-- Versión para /quienes_somos: pill centrada con texto e ícono --}}
      <div class="pill pill--left is-center" aria-hidden="true">
        <div>
          <p class="pill__title js-animate-up" data-animate-delay="120ms" data-animate-force="1" style="margin:0; text-align:center;">Quiénes somos</p>
        </div>
      </div>
      <div class="pill pill--right is-center" aria-hidden="true">
        <div style="display:flex;align-items:center;justify-content:center;height:100%; ">
          <img src="{{ asset('images/quienes-somos_icon.png') }}" alt="Quiénes somos" class="pill__icon pill_icon js-animate-up" data-animate-delay="160ms" data-animate-force="1" style="--animate-duration:600ms; --animate-delay:180ms; --animate-icon-offset-y:42px;" />
        </div>
      </div>
@elseif (Route::currentRouteNamed('servicios'))
      {{-- Versión para /servicios: pill centrada con texto e ícono --}}
      <div class="pill pill--left is-center" aria-hidden="true">
        <div>
          <p class="pill__title js-animate-up" data-animate-delay="120ms" data-animate-force="1" style="margin:0; text-align:center;">Servicios</p>
        </div>
      </div>
      <div class="pill pill--right is-center" aria-hidden="true">
        <div style="display:flex;align-items:center;justify-content:center;height:100%; ">
          <img src="{{ asset('images/servicios_icon.png') }}" alt="Servicios" class="pill__icon pill_icon js-animate-up" data-animate-delay="160ms" data-animate-force="1" style="--animate-duration:600ms; --animate-delay:180ms; --animate-icon-offset-y:42px;" />
        </div>
      </div>      
    @else
      <div class="pill pill--left">
        <div>
          <p class="pill__title js-animate-up" data-animate-delay="120ms" data-animate-force="1">Confianza, experiencia y resultados</p>
          <p class="pill__subtitle js-animate-up" data-animate-delay="200ms" data-animate-force="1">Somos un equipo de profesionales con años de experiencia en el mercado inmobiliario.</p>
        </div>
      </div>

      <!-- PÍLDORAS 2-->
      <div class="pill pill--right">
        <div>
          <p class="pill_title2 js-animate-up" data-animate-delay="160ms" data-animate-force="1">Propiedades que<br><span class="pill_title2__line2">marcan la diferencia</span></p>
        </div>
      </div>
    @endif
  </div>
</section>

