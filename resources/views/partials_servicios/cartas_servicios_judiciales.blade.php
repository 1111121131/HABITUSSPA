@php
	$judicialServices = [
		[
			'name' => 'Estudio de título',
			'icon' => '📜',
			'summary' => 'Auditamos la cadena de dominio para garantizar compras seguras.',
			'description' => 'Revisamos antecedentes registrales, gravámenes y limitaciones del inmueble para entregar un informe claro sobre riesgos.',
			'bullets' => [
				'Informe legal con riesgos detectados y recomendaciones.',
				'Copias certificadas de inscripciones e hipotecas relevantes.',
			],
		],
		[
			'name' => 'Tramitación de posesión efectiva',
			'icon' => '🧾',
			'summary' => 'Acompañamos cada etapa para obtener la posesión efectiva sin retrasos.',
			'description' => 'Recolectamos antecedentes, preparamos escritos y gestionamos resoluciones ante el Servicio de Registro Civil e instituciones relacionadas.',
			'bullets' => [
				'Checklist de antecedentes y acompañamiento en la presentación.',
				'Resolución inscrita y certificados actualizados para los herederos.',
			],
		],
		[
			'name' => 'Redacción y protocolización de escrituras',
			'icon' => '✍️',
			'summary' => 'Transformamos acuerdos en escrituras claras y válidas.',
			'description' => 'Redactamos escrituras públicas adaptadas a tus necesidades y coordinamos su firma y protocolización con notaría de confianza.',
			'bullets' => [
				'Borrador editable con cláusulas sugeridas y ajustes legales.',
				'Escritura protocolizada y copias con timbres notariales.',
			],
		],
		[
			'name' => 'Inscripción y trámites en Conservador de Bienes Raíces',
			'icon' => '🏛️',
			'summary' => 'Diligenciamos tus inscripciones para asegurar la publicidad registral.',
			'description' => 'Gestionamos presentación, seguimiento y retiro de inscripciones, rectificaciones y certificados en el Conservador correspondiente.',
			'bullets' => [
				'Ingreso y seguimiento de títulos, hipotecas o rectificaciones.',
				'Entrega de certificados de inscripción y comprobantes de pago.',
			],
		],
		[
			'name' => 'Regularización de servidumbres y derechos de paso',
			'icon' => '🛣️',
			'summary' => 'Ordenamos servidumbres para que tus predios operen sin conflictos.',
			'description' => 'Negociamos, documentamos y registramos servidumbres legales o voluntarias, resguardando el uso y la compensación justa.',
			'bullets' => [
				'Acta de acuerdo con trazado, compensación y obligaciones.',
				'Escritura e inscripción de la servidumbre vigente.',
			],
		],
		[
			'name' => 'Contratos inmobiliarios (arrendamiento, promesas, etc.)',
			'icon' => '📄',
			'summary' => 'Diseñamos contratos inmobiliarios equilibrados y ejecutables.',
			'description' => 'Preparamos contratos de arrendamiento, promesa, leasing y otros, cuidando cláusulas clave, garantías y mecanismos de resolución.',
			'bullets' => [
				'Matriz contractual adaptable (arrendamiento, promesa, leasing).',
				'Checklist de garantías, multas y anexos obligatorios.',
			],
		],
		[
			'name' => 'Demandas y procedimientos de saneamiento registral',
			'icon' => '⚖️',
			'summary' => 'Defendemos tus derechos cuando el registro necesita corregirse.',
			'description' => 'Interponemos demandas de saneamiento, rectificaciones judiciales y recursos para corregir inscripciones defectuosas o duplicadas.',
			'bullets' => [
				'Escrito de demanda con fundamentación y anexos probatorios.',
				'Gestión de oficios, audiencias y representaciones procesales.',
			],
		],
		[
			'name' => 'Gestión de particiones y acuerdos entre herederos',
			'icon' => '🤝',
			'summary' => 'Facilitamos particiones equitativas para mantener la armonía familiar.',
			'description' => 'Elaboramos propuestas de partición, formalizamos acuerdos y representamos a los herederos en juntas y trámites notariales.',
			'bullets' => [
				'Propuesta de distribución sustentada en avalúos actualizados.',
				'Escrituras de partición y actas firmadas por los herederos.',
			],
		],
	];

	$judicialSummaryOverrides = [
		'Estudio de título' => 'Diagnóstico legal preventivo.',
		'Tramitación de posesión efectiva' => 'Sucesión gestionada sin filas.',
		'Redacción y protocolización de escrituras' => 'Escrituras listas para firmar.',
		'Inscripción y trámites en Conservador de Bienes Raíces' => 'Gestión completa en CBR.',
		'Regularización de servidumbres y derechos de paso' => 'Servidumbres claras y registradas.',
		'Contratos inmobiliarios (arrendamiento, promesas, etc.)' => 'Contratos hechos a medida.',
		'Demandas y procedimientos de saneamiento registral' => 'Acciones para corregir registros.',
		'Gestión de particiones y acuerdos entre herederos' => 'Particiones sin conflictos.',
	];

	$judicialDetailOverrides = [
		'Estudio de título' => 'Analizamos la cadena de dominio, hipotecas y litigios pendientes para alertarte de cualquier riesgo antes de firmar.',
		'Tramitación de posesión efectiva' => 'Coordinamos antecedentes, elaboramos formularios y seguimos la resolución hasta obtener la inscripción en el Registro Civil.',
		'Redacción y protocolización de escrituras' => 'Convertimos tus acuerdos en escrituras precisas, revisando cláusulas sensibles y agendando la firma en notaría.',
		'Inscripción y trámites en Conservador de Bienes Raíces' => 'Preparamos minutas, ingresamos documentos y monitoreamos el estado en el Conservador hasta entregarte copias inscritas.',
		'Regularización de servidumbres y derechos de paso' => 'Asesoramos la negociación, fijamos compensaciones y dejamos inscritas las servidumbres para dar certeza a todas las partes.',
		'Contratos inmobiliarios (arrendamiento, promesas, etc.)' => 'Redactamos contratos equilibrados cuidando garantías, multas y planes de salida para prevenir contingencias futuras.',
		'Demandas y procedimientos de saneamiento registral' => 'Definimos la estrategia judicial, presentamos la demanda y gestionamos oficios hasta regularizar la información registral.',
		'Gestión de particiones y acuerdos entre herederos' => 'Guiamos a los herederos, proponemos divisiones y formalizamos los acuerdos ante notaría o tribunal cuando corresponde.',
	];

	foreach ($judicialServices as &$service) {
		$serviceName = $service['name'];
		if (isset($judicialSummaryOverrides[$serviceName])) {
			$service['summary'] = $judicialSummaryOverrides[$serviceName];
		}
		if (isset($judicialDetailOverrides[$serviceName])) {
			$service['details'] = $judicialDetailOverrides[$serviceName];
		}
	}
	unset($service);
@endphp

@include('partials_servicios.service_category', [
	'title' => 'Servicios Judiciales',
	'description' => 'Una oferta integral para personas, empresas y entidades que buscan respaldo jurídico ágil, estratégico y humano.',
	'services' => $judicialServices,
	'anchor' => 'servicios-judiciales',
])
