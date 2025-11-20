@extends('layouts.base_solida')
@section('title','Quiénes somos | HABITUSSPA')

@section('content')

<br> <br> <br> <br> <br> <br>
<h1 class="services-title">Conócenos</h1>
<br>
<h1 class="h1-subtitulo-qs">Llevamos años construyendo confianza, ofreciendo soluciones inmobiliarias que combinan calidad, compromiso y cercanía.
                            Cada proyecto refleja nuestra pasión por crear espacios que inspiren bienestar y mejoren la vida de las personas.</h1>
@include('partials_quienes_somos.primera_persona')

@include('partials_quienes_somos.segunda_persona')
<p class="qs-person__quote-qs"><span>Entendemos que comprar o vender una propiedad es una de las decisiones más importantes de tu vida, por eso nos aseguramos de acompañarte en cada paso del camino.</span></p>
<br> <br> <br> <br> <br> <br> <br> <br> 

@endsection

