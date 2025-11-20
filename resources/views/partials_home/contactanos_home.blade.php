 <br> <br> <br> 
<section class="contactanos-home js-animate-up" data-animate-force="1" style="--animate-duration:600ms">
  <div class="contactanos-home__inner">
    <div class="contactanos-home__media">
      <img src="{{ asset('images/contacto_home.png') }}" alt="Contacto" class="contactanos-home__img">
    </div>
    <div class="contactanos-home__form">
      <h2>Contáctanos ahora</h2>
      <br>
      @php
        $oldServicesHome = collect(old('servicio', []))->filter()->unique();
        $serviceLookupHome = \App\Models\Service::query()
          ->get()
          ->mapWithKeys(fn($svc) => [$svc->category_slug.'::'.$svc->slug => $svc]);
        $selectedHomeServices = $oldServicesHome
          ->map(fn($value) => $serviceLookupHome->get($value))
          ->filter();
      @endphp

      <form action="{{ route('contactanos.store') }}" method="post" class="contact-form" novalidate>
        @csrf
        @if (session('status'))
          <div class="alert alert--success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
          <div class="alert alert--error" role="alert">
            <ul class="alert__list">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <div class="contact-row">
          <div class="field"><label>Nombre</label><input type="text" name="nombre" value="{{ old('nombre') }}" required></div>
          <div class="field"><label>Apellido</label><input type="text" name="apellido" value="{{ old('apellido') }}" required></div>
        </div>
        <div class="contact-row">
          <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
          <div class="field">
            <div class="servicio-field" style="position:relative;">
              <button type="button" class="btn-servicio" id="servicio-toggle" aria-haspopup="dialog" aria-expanded="false">Seleccionar servicio</button>
              <!-- container for hidden servicio[] inputs (managed by JS) -->
              <div class="servicio-values" id="servicio-values" aria-hidden="true">
                @foreach ($selectedHomeServices as $service)
                  <input type="hidden" name="servicio[]"
                    value="{{ $service->category_slug . '::' . $service->slug }}"
                    data-label="{{ $service->short_name ?: $service->name }}"
                    data-category="{{ $service->category_label }}"
                    data-full-label="{{ $service->name . ' — ' . $service->category_label }}">
                @endforeach
              </div>
            </div>
          </div>
        </div>
        <div class="contact-row">
          <div class="field"><label>Comuna</label><input type="text" name="comuna" value="{{ old('comuna') }}"></div>
          <div class="field"><label>Teléfono</label><input type="text" name="telefono" value="{{ old('telefono') }}" required pattern="\d+" inputmode="numeric" title="Ingresa solo números"></div>
        </div>
        
        <div class="contact-row"><div class="field full"><label>Mensaje</label><textarea name="mensaje" rows="4" required>{{ old('mensaje') }}</textarea></div></div>
        <div class="contact-row contact-row--actions"><button class="btn btn--primary" type="submit">Enviar</button></div>
      </form>
    </div>
  </div>
  <br> <br> <br> <br> 

  <script src="{{ asset('js/grip-contactanos.js') }}" defer></script>
</section>
