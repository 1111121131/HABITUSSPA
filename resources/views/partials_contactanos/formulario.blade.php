<section id="contactanos" class="contactanos">
	<div class="contactanos__card container js-animate-up" data-animate-force="1">
		<!-- Panel izquierdo: Información de contacto -->
		<aside class="contactanos__info" aria-label="Información de contacto">
			<h2 class="contactanos__info-title">Información de<br>contacto</h2>

			<ul class="contactanos__list" role="list">
				<li class="contactanos__item">
					<span>contacto@habitusinmobiliaria.cl</span>
				</li>
				<li class="contactanos__item">
					<span>(+56) 9 9957 7297</span>
				</li>
			</ul>

			<!-- Logo de la empresa en la parte inferior del panel de información -->
			<div class="contactanos__info-logo" style="margin-top:1.2rem;display:flex;justify-content:center;align-items:flex-end;">
				<img src="{{ asset('images/Logo_s.png') }}" alt="Habitus logo" style="max-width:280px;height:auto;display:block;" loading="lazy">
			</div>
		</aside>

		<!-- Panel derecho: Formulario -->
	@php
		$oldServices = collect(old('servicio', []))->filter()->unique();
		$serviceLookup = \App\Models\Service::query()
			->get()
			->mapWithKeys(fn($svc) => [$svc->category_slug.'::'.$svc->slug => $svc]);
		$selectedServices = $oldServices
			->map(fn($value) => $serviceLookup->get($value))
			->filter();
	@endphp

	<div class="contactanos__form" data-animate="up">
			<h2 class="contactanos__form-title">¡Complete el formulario!</h2>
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

			<form method="post" action="{{ route('contactanos.store') }}" novalidate>
				@csrf
				<div class="grid-2">
					<label class="field">
						<span class="label">Nombre</span>
						<input class="input" type="text" name="nombre" value="{{ old('nombre') }}" autocomplete="given-name" required>
					</label>
					<label class="field">
						<span class="label">Apellido</span>
						<input class="input" type="text" name="apellido" value="{{ old('apellido') }}" autocomplete="family-name" required>
					</label>
				</div>

				<div class="grid-3">
					<label class="field">
						<span class="label">Teléfono</span>
						<input class="input" type="tel" name="telefono" value="{{ old('telefono') }}" inputmode="numeric" pattern="\d+" placeholder="Ej: 56912345678" required title="Ingresa solo números">
					</label>
					<label class="field">
						<span class="label">Email</span>
						<input class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
					</label>
				</div>

				<div class="grid-2">
					<label class="field">
						<span class="label">Comuna</span>
						<input class="input" type="text" name="comuna" value="{{ old('comuna') }}">
					</label>
					<label class="field">
						<span class="label">Servicio</span>
						<div class="servicio-field" style="position:relative;">
							<button type="button" class="btn-servicio" id="servicio-toggle" aria-haspopup="dialog" aria-expanded="false">Seleccionar servicio</button>
							<div class="servicio-values" id="servicio-values" aria-hidden="true">
								@foreach ($selectedServices as $service)
									<input type="hidden" name="servicio[]"
										value="{{ $service->category_slug . '::' . $service->slug }}"
										data-label="{{ $service->short_name ?: $service->name }}"
										data-category="{{ $service->category_label }}"
										data-full-label="{{ $service->name . ' — ' . $service->category_label }}">
								@endforeach
							</div>
							<div class="servicio-modal" id="servicio-modal" role="dialog" aria-modal="false" hidden>
								<div class="servicio-modal__inner">
									<div class="servicio-option" data-value="arquitectonico" tabindex="0">Servicio arquitectónico</div>
									<div class="servicio-option" data-value="legal" tabindex="0">Servicio legal</div>
								</div>
							</div>
						</div>
					</label>
				</div>

				<label class="field">
					<span class="label">Mensaje</span>
					<textarea class="textarea" name="mensaje" rows="4" required>{{ old('mensaje') }}</textarea>
				</label>

				<div class="actions">
					<button type="submit" class="btn-primary">Enviar</button>
				</div>
			</form>
		</div>
	</div>
    
	</section>
