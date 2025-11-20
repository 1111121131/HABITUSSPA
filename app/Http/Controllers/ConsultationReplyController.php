<?php

namespace App\Http\Controllers;

use App\Mail\ConsultationReplyMail;
use App\Models\Consultation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ConsultationReplyController extends Controller
{
    public function create(Consultation $consultation): View
    {
        $consultation->loadMissing('services');
        $previousReplies = $consultation->replies()
            ->latest()
            ->get();

        $firstName = trim(Str::before($consultation->name, ' '));
        if ($firstName === '') {
            $firstName = $consultation->name;
        }

        $defaultSubject = 'Respuesta a tu solicitud en HABITUS SPA';
        $defaultBody = trim(<<<TEXT
Hola {$firstName},

Gracias por contactarnos y confiar en HABITUS SPA. Revisamos la información que nos compartiste y queremos ayudarte a coordinar el servicio que necesitas.

¿Tienes algún día y horario que te acomode para conversar y confirmar los detalles? Con eso dejamos tu reserva lista y podemos enviarte la confirmación.

Quedamos atentos.

Saludos cordiales,
Equipo HABITUS SPA
TEXT);

        return view('dashboard.reply', [
            'consultation' => $consultation,
            'defaultSubject' => $defaultSubject,
            'defaultBody' => $defaultBody,
            'previousReplies' => $previousReplies,
        ]);
    }

    public function store(Request $request, Consultation $consultation): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        $subject = trim($data['subject']);
        $body = trim($data['message']);

        $consultation->loadMissing('services');

        try {
            Mail::to($consultation->email)->send(
                new ConsultationReplyMail($consultation, $subject, $body)
            );

            $consultation->replies()->create([
                'subject' => $subject,
                'message' => $body,
                'recipient_email' => $consultation->email,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors(['send' => 'No pudimos enviar el correo. Intenta nuevamente en unos minutos.']);
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'Respuesta enviada correctamente a ' . $consultation->email . '.');
    }
}
