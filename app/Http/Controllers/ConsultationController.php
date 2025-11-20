<?php

namespace App\Http\Controllers;

use App\Mail\NewConsultationNotification;
use App\Models\Consultation;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ConsultationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'apellido' => ['required', 'string', 'max:120'],
            'telefono' => ['required', 'regex:/^[0-9]+$/', 'max:30'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:160'],
            'comuna' => ['nullable', 'string', 'max:120'],
            'mensaje' => ['required', 'string', 'max:3000'],
            'servicio' => ['required', 'array', 'min:1'],
            'servicio.*' => ['string', 'max:160'],
        ], [
            'servicio.required' => 'Selecciona al menos un servicio para continuar.',
            'servicio.min' => 'Selecciona al menos un servicio para continuar.',
        ]);

        $serviceSelections = collect($validated['servicio'])
            ->map(function (string $raw) {
                $pieces = explode('::', $raw);
                $categorySlug = $pieces[0] ?? null;
                $serviceSlug = Str::slug($pieces[1] ?? $pieces[0] ?? '');

                return [
                    'raw' => $raw,
                    'category_slug' => $categorySlug,
                    'slug' => $serviceSlug,
                ];
            })
            ->filter(fn ($entry) => $entry['slug'] !== '')
            ->unique('slug')
            ->values();

        $services = Service::whereIn('slug', $serviceSelections->pluck('slug'))
            ->get()
            ->keyBy('slug');

        $serviceIds = $serviceSelections
            ->map(function (array $selection) use ($services) {
                $service = $services->get($selection['slug']);
                if (! $service) {
                    return null;
                }

                if ($selection['category_slug'] && $service->category_slug !== $selection['category_slug']) {
                    return null;
                }

                return $service->id;
            })
            ->filter()
            ->unique()
            ->values();

        $selectedServices = $serviceSelections
            ->map(fn (array $selection) => $services->get($selection['slug']))
            ->filter()
            ->unique('id')
            ->values();

        if ($serviceIds->isEmpty()) {
            return back()
                ->withErrors(['servicio' => 'No se pudo validar la selección de servicios. Intenta nuevamente.'])
                ->withInput();
        }

        $fullName = trim($validated['nombre'] . ' ' . ($validated['apellido'] ?? ''));

        $consultation = Consultation::create([
            'name' => $fullName !== '' ? $fullName : $validated['nombre'],
            'email' => $validated['email'],
            'phone' => $validated['telefono'] ?? null,
            'comuna' => $validated['comuna'] ?? null,
            'message' => $validated['mensaje'],
        ]);

        $consultation->services()->attach($serviceIds);

        $recipients = $this->notificationRecipients();

        if (! empty($recipients)) {
            try {
                Mail::to($recipients)->send(
                    new NewConsultationNotification($consultation, $selectedServices)
                );
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->to($this->previousUrlWithoutServiceSelection($request))
            ->with('status', '¡Gracias! Hemos recibido tu solicitud.');
    }

    private function previousUrlWithoutServiceSelection(Request $request): string
    {
        $previous = url()->previous() ?: $request->headers->get('referer') ?: url()->current();
        $parsed = parse_url($previous);

        if ($parsed === false) {
            return $previous ?: url('/');
        }

        $queryParams = [];
        if (! empty($parsed['query'])) {
            parse_str($parsed['query'], $queryParams);
            unset($queryParams['servicios'], $queryParams['servicios_id']);
        }

        $queryString = http_build_query($queryParams);
        $path = $parsed['path'] ?? '/';
        $fragment = isset($parsed['fragment']) ? '#'.$parsed['fragment'] : '';

        $sanitized = $path !== '' ? $path : '/';
        if ($queryString !== '') {
            $sanitized .= '?' . $queryString;
        }

        return $sanitized . $fragment;
    }

    /**
     * @return array<int, string>
     */
    private function notificationRecipients(): array
    {
        $configured = config('mail.notifications.contact_admin');

        if (blank($configured)) {
            return [];
        }

        if (is_array($configured)) {
            return collect($configured)
                ->map(fn ($email) => trim((string) $email))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        return collect(explode(',', (string) $configured))
            ->map(fn ($email) => trim($email))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
