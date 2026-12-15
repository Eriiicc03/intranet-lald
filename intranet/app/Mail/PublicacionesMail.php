<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * Correo que el administrador envía a los médicos con una o varias
 * publicaciones científicas. La plantilla está en resources/views/emails/publicaciones.blade.php
 */
class PublicacionesMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param Collection $publications Publicaciones elegidas en el listado
     * @param string $medicName Nombre del médico, para saludarle
     */
    public function __construct(
        public Collection $publications,
        public string $medicName,
    ) {
    }

    // Asunto del correo
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'LAL-D · Publicaciones científicas de interés',
        );
    }

    // Vista con el contenido del correo
    public function content(): Content
    {
        return new Content(
            view: 'emails.publicaciones',
        );
    }
}
