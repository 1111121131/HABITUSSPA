@php
	$architecturalServices = [
		[
			'name' => 'Visita Técnica',
			'icon' => '🔍',
			'summary' => 'Recorrido en terreno, toma de fotografías y registro de observaciones clave.',
			'description' => 'Recorrido en terreno, toma de fotografías y registro de observaciones clave.',
			'bullets' => [
				'Informe fotográfico organizado por ambientes.',
				'Lista de observaciones priorizadas con acciones sugeridas.',
			],
		],
		[
			'name' => 'Evaluación Normativa y Constructiva',
			'icon' => '📐',
			'summary' => 'Análisis del estado de la propiedad respecto a la normativa vigente y su calidad constructiva.',
			'description' => 'Análisis del estado de la propiedad respecto a la normativa vigente y su calidad constructiva.',
			'bullets' => [
				'Matriz de cumplimiento OGUC frente a la condición actual.',
				'Checklist de ajustes constructivos recomendados.',
			],
		],
		[
			'name' => 'Informe de Factibilidad o Recomendaciones Básicas',
			'icon' => '📄',
			'summary' => 'Documento con un primer dictamen sobre la viabilidad de regularización o listado de pasos a seguir.',
			'description' => 'Documento con un primer dictamen sobre la viabilidad de regularización o listado de pasos a seguir.',
			'bullets' => [
				'Dictamen claro sobre viabilidad y condicionantes detectados.',
				'Hoja de ruta con trámites iniciales y responsables sugeridos.',
			],
		],
		[
			'name' => 'Visita Técnica y Levantamiento',
			'icon' => '📏',
			'summary' => 'Medición exhaustiva en terreno, registro fotográfico, croquis y toma de medidas precisas (valor varía según los m2).',
			'description' => 'Medición exhaustiva en terreno, registro fotográfico, croquis y toma de medidas precisas (valor varía según los m2).',
			'bullets' => [
				'Croquis acotados por recinto y nivel.',
				'Planilla de medidas lista para modelado digital.',
			],
		],
		[
			'name' => 'Planos Arquitectónicos Inmueble Original',
			'icon' => '📐',
			'summary' => 'Desarrollo de planos que reflejan la propiedad según los antecedentes o su estado original (valor: $0,12 UF/m²).',
			'description' => 'Desarrollo de planos que reflejan la propiedad según los antecedentes o su estado original (valor: $0,12 UF/m²).',
			'bullets' => [
				'Plano digitalizado del estado original en DWG y PDF.',
				'Capas diferenciadas para elementos históricos o protegidos.',
			],
		],
		[
			'name' => 'Planos Arquitectónicos Inmueble Actual para Regularizar',
			'icon' => '📘',
			'summary' => 'Diseño y elaboración de planos de la situación actual, cumpliendo con los requisitos para la regularización (valor: $0,12 UF/m²).',
			'description' => 'Diseño y elaboración de planos de la situación actual, cumpliendo con los requisitos para la regularización (valor: $0,12 UF/m²).',
			'bullets' => [
				'Planimetría actualizada con ampliaciones y materiales declarados.',
				'Láminas listas para DOM con simbología y firmas exigidas.',
			],
		],
		[
			'name' => 'Informe Normativo Básico',
			'icon' => '📖',
			'summary' => 'Documento técnico que respalda el cumplimiento de las normativas vigentes para el proceso de regularización.',
			'description' => 'Documento técnico que respalda el cumplimiento de las normativas vigentes para el proceso de regularización.',
			'bullets' => [
				'Resumen de normas aplicables por zona y uso del inmueble.',
				'Tabla de cumplimiento con observaciones críticas y propuestas.',
			],
		],
		[
			'name' => 'Ingreso en DOM',
			'icon' => '🏛️',
			'summary' => 'Presentación de todos los antecedentes y formularios ante la Dirección de Obras Municipales.',
			'description' => 'Presentación de todos los antecedentes y formularios ante la Dirección de Obras Municipales.',
			'bullets' => [
				'Expediente foliado con formularios y anexos exigidos.',
				'Comprobantes de pago y número de ingreso municipal.',
			],
		],
		[
			'name' => 'Seguimiento y Observaciones',
			'icon' => '🔄',
			'summary' => 'Gestión y respuesta a los requerimientos o correcciones solicitadas por la DOM (valor referencial, puede variar).',
			'description' => 'Gestión y respuesta a los requerimientos o correcciones solicitadas por la DOM (valor referencial, puede variar).',
			'bullets' => [
				'Bitácora de oficios y plazos comprometidos por DOM.',
				'Respuestas redactadas y anexos listos para reingreso.',
			],
		],
		[
			'name' => 'Visita Técnica + Levantamiento',
			'icon' => '📏',
			'summary' => 'Medición completa y registro en terreno.',
			'description' => 'Medición completa y registro en terreno.',
			'bullets' => [
				'Diagnóstico técnico breve del estado del inmueble.',
				'Juego de medidas y fotografías vinculadas por ambiente.',
			],
		],
		[
			'name' => 'Revisión de Estado Legal y Normativo',
			'icon' => '⚖️',
			'summary' => 'Verificación de títulos, gravámenes, permisos y cumplimiento normativo.',
			'description' => 'Verificación de títulos, gravámenes, permisos y cumplimiento normativo.',
			'bullets' => [
				'Informe de dominio con gravámenes y permisos detectados.',
				'Recomendaciones para subsanar riesgos antes de escriturar.',
			],
		],
		[
			'name' => 'Informe Técnico del Inmueble',
			'icon' => '📝',
			'summary' => 'Documento detallado sobre el estado estructural, constructivo y de instalaciones de la propiedad.',
			'description' => 'Documento detallado sobre el estado estructural, constructivo y de instalaciones de la propiedad.',
			'bullets' => [
				'Evaluación de estructura, terminaciones e instalaciones clave.',
				'Plan de intervención priorizado con estimación referencial.',
			],
		],
		[
			'name' => 'Planos Tipo Inmobiliaria',
			'icon' => '🏙️',
			'summary' => 'Desarrollo de planos simplificados y estéticos, ideales para publicaciones de venta (valor: $0,12 UF/m²).',
			'description' => 'Desarrollo de planos simplificados y estéticos, ideales para publicaciones de venta (valor: $0,12 UF/m²).',
			'bullets' => [
				'Planimetrías limpias con mobiliario sugerido.',
				'Versiones optimizadas para brochure y portales web.',
			],
		],
		[
			'name' => 'Render o Visualización para Publicación',
			'icon' => '🖼️',
			'summary' => 'Creación de una imagen digital o visualización 3D para potenciar el anuncio de venta.',
			'description' => 'Creación de una imagen digital o visualización 3D para potenciar el anuncio de venta.',
			'bullets' => [
				'Render estático en alta resolución con ambientación acordada.',
				'Entrega en formatos listos para redes y portales inmobiliarios.',
			],
		],
		[
			'name' => 'Asesoría en Valorización o Estrategia de Venta',
			'icon' => '💼',
			'summary' => 'Orientación profesional para establecer un precio de mercado adecuado y definir la mejor estrategia.',
			'description' => 'Orientación profesional para establecer un precio de mercado adecuado y definir la mejor estrategia.',
			'bullets' => [
				'Informe comparativo con propiedades similares y rangos de precio.',
				'Plan de comunicación con mensajes clave y canales sugeridos.',
			],
		],
		[
			'name' => 'Planimetría Completa + Planimetría para Regularización',
			'icon' => '📐',
			'summary' => 'Desarrollo de todos los planos necesarios (original, actual y para regularizar) (valor: $0,12 UF/m²).',
			'description' => 'Desarrollo de todos los planos necesarios (original, actual y para regularizar) (valor: $0,12 UF/m²).',
			'bullets' => [
				'Set coordinado de planos original, actual y regularización.',
				'Archivos digitales con capas identificadas por etapa.',
			],
		],
		[
			'name' => 'Revisión Legal Final',
			'icon' => '✅',
			'summary' => 'Verificación de la documentación para asegurar la correcta inscripción y estado final de la propiedad.',
			'description' => 'Verificación de la documentación para asegurar la correcta inscripción y estado final de la propiedad.',
			'bullets' => [
				'Checklist de documentos previos a la firma con vigencias verificadas.',
				'Observaciones finales y acciones sugeridas para levantar reparos.',
			],
		],
		[
			'name' => 'Ingreso DOM + Seguimiento',
			'icon' => '🗂️',
			'summary' => 'Presentación de la solicitud ante la DOM, gestión de observaciones y seguimiento del proceso hasta su aprobación.',
			'description' => 'Presentación de la solicitud ante la DOM, gestión de observaciones y seguimiento del proceso hasta su aprobación.',
			'bullets' => [
				'Expediente ingresado con respaldo digital para el propietario.',
				'Reportes periódicos del estado DOM hasta obtener la aprobación.',
			],
		],
	];

	$architecturalSummaryOverrides = [
		'Visita Técnica' => 'Inspección inicial rápida.',
		'Evaluación Normativa y Constructiva' => 'Chequeo normativo clave.',
		'Informe de Factibilidad o Recomendaciones Básicas' => 'Dictamen preliminar.',
		'Visita Técnica y Levantamiento' => 'Medición detallada in situ.',
		'Planos Arquitectónicos Inmueble Original' => 'Planimetría del estado base.',
		'Planos Arquitectónicos Inmueble Actual para Regularizar' => 'Planimetría del estado real.',
		'Informe Normativo Básico' => 'Revisión reglamentaria esencial.',
		'Ingreso en DOM' => 'Trámite formal ante DOM.',
		'Seguimiento y Observaciones' => 'Acompañamiento post-ingreso.',
		'Visita Técnica + Levantamiento' => 'Visita integral única.',
		'Revisión de Estado Legal y Normativo' => 'Due diligence documental.',
		'Informe Técnico del Inmueble' => 'Radiografía constructiva.',
		'Planos Tipo Inmobiliaria' => 'Planimetría para vender.',
		'Render o Visualización para Publicación' => 'Imagen 3D para venta.',
		'Asesoría en Valorización o Estrategia de Venta' => 'Orientación comercial enfocada.',
		'Planimetría Completa + Planimetría para Regularización' => 'Pack completo de planos.',
		'Revisión Legal Final' => 'Chequeo previo a escritura.',
		'Ingreso DOM + Seguimiento' => 'Gestión completa ante DOM.',
	];

	$architecturalDetailOverrides = [
		'Visita Técnica' => 'Entrega un mini informe fotográfico con observaciones priorizadas para definir acciones inmediatas.',
		'Evaluación Normativa y Constructiva' => 'Contrastamos la condición actual con la Ordenanza General y proponemos ajustes puntuales para asegurar cumplimiento.',
		'Informe de Factibilidad o Recomendaciones Básicas' => 'Incluye conclusiones claras sobre la viabilidad de regularización y los pasos mínimos para avanzar sin riesgos.',
		'Visita Técnica y Levantamiento' => 'Documentamos cada recinto con medidas precisas y referencias fotográficas para acelerar el modelado digital.',
		'Planos Arquitectónicos Inmueble Original' => 'Reconstituimos la geometría original para compararla con las modificaciones detectadas durante el trámite DOM.',
		'Planos Arquitectónicos Inmueble Actual para Regularizar' => 'Modelamos el estado vigente incorporando ampliaciones y materiales para respaldar el expediente de regularización.',
		'Informe Normativo Básico' => 'Respalda el expediente ante la DOM detallando normas aplicables y su nivel actual de cumplimiento.',
		'Ingreso en DOM' => 'Revisamos formularios, reunimos antecedentes y gestionamos tasas para ingresar el expediente completo sin observaciones formales.',
		'Seguimiento y Observaciones' => 'Centralizamos las respuestas a oficios, emitimos minutas y hacemos seguimiento hasta cerrar cada observación del revisor.',
		'Visita Técnica + Levantamiento' => 'Combina diagnóstico técnico y levantamiento métrico en una sola salida para reducir tiempos y costos.',
		'Revisión de Estado Legal y Normativo' => 'Validamos títulos, cargas y permisos municipales para detectar riesgos legales antes de invertir.',
		'Informe Técnico del Inmueble' => 'Describe estructura, terminaciones e instalaciones con recomendaciones accionables por prioridad.',
		'Planos Tipo Inmobiliaria' => 'Diseñamos láminas limpias enfocadas en venta, listas para portales y brochures impresos.',
		'Render o Visualización para Publicación' => 'Generamos visualizaciones 3D personalizadas con iluminación y materialidades acordadas para destacar la propiedad.',
		'Asesoría en Valorización o Estrategia de Venta' => 'Analizamos comparables, definimos el precio objetivo y delineamos mensajes clave para la estrategia comercial.',
		'Planimetría Completa + Planimetría para Regularización' => 'Preparamos el set completo de planos coordinados (original, actual y regularización) listo para anexar al expediente.',
		'Revisión Legal Final' => 'Comprobamos que la documentación final esté vigente, sin observaciones y lista para su inscripción definitiva.',
		'Ingreso DOM + Seguimiento' => 'Nos encargamos del ingreso, respuesta de observaciones y reportes de estado hasta obtener la aprobación.',
	];

	foreach ($architecturalServices as &$service) {
		$serviceName = $service['name'];
		if (isset($architecturalSummaryOverrides[$serviceName])) {
			$service['summary'] = $architecturalSummaryOverrides[$serviceName];
		}
		if (isset($architecturalDetailOverrides[$serviceName])) {
			$service['details'] = $architecturalDetailOverrides[$serviceName];
		}
	}
	unset($service);
@endphp

@include('partials_servicios.service_category', [
	'title' => 'Servicios Arquitectónicos',
	'description' => 'Regularización, planos y acompañamiento técnico para su propiedad.',
	'services' => $architecturalServices,
	'anchor' => 'servicios-arquitectonicos',
])
