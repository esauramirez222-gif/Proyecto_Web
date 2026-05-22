<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\CitaConfirmadaEvent;
use App\Mail\CitaConfirmadaMail;
use Illuminate\Support\Facades\Mail;

class EnviarCorreoConfirmacion
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CitaConfirmadaEvent $event): void
    {
        // Extraemos el correo del dueño de la mascota vinculada a la cita
        $emailDueno = $event->cita->mascota->dueno->email;

        if ($emailDueno) {
            Mail::to($emailDueno)->send(new CitaConfirmadaMail($event->cita));
        }
    }
}
