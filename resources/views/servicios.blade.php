@extends('layouts.base_solida')
@section('title','Servicios | HABITUSSPA')

@section('content')
<br> <br> <br> 
<section class="services-hero">
	<div class="services-hero__inner">
		<p class="services-hero__eyebrow">Nuestro portafolio</p>
		<h1 class="services-hero__title">Servicios especializados para cada etapa de tu proyecto</h1>
		<p class="services-hero__subtitle">
			Explora nuestras líneas judiciales y arquitectónicas. Pasa el cursor o enfoca cada tarjeta para ver detalles,
			alcances y casos típicos donde podemos ayudarte.
		</p>
	</div>
</section>
<aside class="services-selection" id="services-selection" aria-labelledby="services-selection-title" aria-live="polite" aria-hidden="true">
	<div class="services-selection__inner">
		<header class="services-selection__header">
			<div class="services-selection__titles">
				<h2 class="services-selection__title" id="services-selection-title">Tu selección</h2>
				<p class="services-selection__subtitle" data-selection-count>Elige varias tarjetas y envíanos tu consulta.</p>
			</div>
			<button type="button" class="services-selection__clear" data-selection-clear>Limpiar</button>
		</header>
		<div class="services-selection__content">
			<p class="services-selection__empty" data-selection-empty>Selecciona un servicio para agregarlo aquí.</p>
			<ul class="services-selection__list" data-selection-list></ul>
		</div>
		<div class="services-selection__footer">
			<a href="{{ url('/contactanos') }}" class="services-selection__cta" data-selection-cta>Realizar consulta</a>
		</div>
	</div>
</aside>
<br> <br> <br> <br> 
<div class="services-categories">
	@include('partials_servicios.cartas_servicios_judiciales')
	@include('partials_servicios.cartas_servicios_arquitectonicos')
</div>
<h1 class="services-end-subtitle-service">"El mejor momento para invertir fue ayer.
									El segundo mejor momento es hoy."</h1>
<br> <br> <br> <br> <br> <br> <br> <br> <br> <br> 
@endsection

