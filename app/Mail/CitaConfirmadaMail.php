<?php

namespace App\Mail;

use App\Models\Cita;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CitaConfirmadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $cita;

    // Recibimos la cita para poder usar el nombre de la mascota y la fecha en el correo
    public function __construct(Cita $cita)
    {
        $this->cita = $cita;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Tu Cita Médica ha sido Confirmada! 🐾',
        );
    }

    public function content(): Content
    {
        return new Content(
            // Aquí le indicamos que use la vista HTML que creamos
            view: 'emails.cita_confirmada', 
        );
    }
}