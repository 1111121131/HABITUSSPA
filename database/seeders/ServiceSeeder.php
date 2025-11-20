<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['category' => 'judicial', 'name' => 'Estudio de título'],
            ['category' => 'judicial', 'name' => 'Tramitación de posesión efectiva'],
            ['category' => 'judicial', 'name' => 'Redacción y protocolización de escrituras'],
            ['category' => 'judicial', 'name' => 'Inscripción y trámites en Conservador de Bienes Raíces'],
            ['category' => 'judicial', 'name' => 'Regularización de servidumbres y derechos de paso'],
            ['category' => 'judicial', 'name' => 'Contratos inmobiliarios (arrendamiento, promesas, etc.)'],
            ['category' => 'judicial', 'name' => 'Demandas y procedimientos de saneamiento registral'],
            ['category' => 'judicial', 'name' => 'Gestión de particiones y acuerdos entre herederos'],

            ['category' => 'arquitectonico', 'name' => 'Visita Técnica'],
            ['category' => 'arquitectonico', 'name' => 'Evaluación Normativa y Constructiva'],
            ['category' => 'arquitectonico', 'name' => 'Informe de Factibilidad o Recomendaciones Básicas'],
            ['category' => 'arquitectonico', 'name' => 'Visita Técnica y Levantamiento'],
            ['category' => 'arquitectonico', 'name' => 'Planos Arquitectónicos Inmueble Original'],
            ['category' => 'arquitectonico', 'name' => 'Planos Arquitectónicos Inmueble Actual para Regularizar'],
            ['category' => 'arquitectonico', 'name' => 'Informe Normativo Básico'],
            ['category' => 'arquitectonico', 'name' => 'Ingreso en DOM'],
            ['category' => 'arquitectonico', 'name' => 'Seguimiento y Observaciones'],
            ['category' => 'arquitectonico', 'name' => 'Visita Técnica + Levantamiento'],
            ['category' => 'arquitectonico', 'name' => 'Revisión de Estado Legal y Normativo'],
            ['category' => 'arquitectonico', 'name' => 'Informe Técnico del Inmueble'],
            ['category' => 'arquitectonico', 'name' => 'Planos Tipo Inmobiliaria'],
            ['category' => 'arquitectonico', 'name' => 'Render o Visualización para Publicación'],
            ['category' => 'arquitectonico', 'name' => 'Asesoría en Valorización o Estrategia de Venta'],
            ['category' => 'arquitectonico', 'name' => 'Planimetría Completa + Planimetría para Regularización'],
            ['category' => 'arquitectonico', 'name' => 'Revisión Legal Final'],
            ['category' => 'arquitectonico', 'name' => 'Ingreso DOM + Seguimiento'],
        ];

        $categoryLabels = [
            'judicial' => 'Servicios Judiciales',
            'arquitectonico' => 'Servicios Arquitectónicos',
        ];

        $categorySlugs = [
            'judicial' => 'servicios-judiciales',
            'arquitectonico' => 'servicios-arquitectonicos',
        ];

        foreach ($services as $service) {
            $shortName = Str::of($service['name'])->before(':')->trim();
            $category = $service['category'];
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])],
                [
                    'name' => $service['name'],
                    'category' => $category,
                    'category_label' => $categoryLabels[$category] ?? Str::title($category),
                    'category_slug' => $categorySlugs[$category] ?? Str::slug('Servicios ' . $category),
                    'short_name' => $shortName->__toString(),
                ]
            );
        }
    }
}
