<?php

namespace App\Mail;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Symfony\Component\Mime\Email;

class NewConsultationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Consultation $consultation,
        public Collection $services
    ) {
        $this->withSymfonyMessage(function (Email $message) {
            $logoPath = public_path('images/Logo_header.png');

            if (is_readable($logoPath)) {
                $message->embedFromPath($logoPath, 'logo_header');
            }
        });
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nueva solicitud de contacto',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.consultations.new',
            with: [
                'consultation' => $this->consultation,
                'services' => $this->services,
                'logoCid' => 'cid:logo_header',
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
