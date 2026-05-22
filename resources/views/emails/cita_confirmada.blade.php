<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 30px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header { background-color: #2563eb; padding: 30px text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 22px; font-weight: bold; }
        .content { padding: 30px; line-height: 1.6; }
        .badge { background-color: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 15px; }
        .details-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; margin: 20px 0; }
        .details-row { margin-bottom: 10px; font-size: 14px; }
        .details-row strong { color: #1e3a8a; width: 120px; display: inline-block; }
        .footer { background-color: #f1f5f9; text-align: center; padding: 15px; font-size: 11px; color: #64748b; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>

    <div class="email-container">
        <div class="header">
            <h1>Clínica Veterinaria</h1>
        </div>

        <div class="content">
            <span class="badge">Cita Verificada</span>
            <p>Hola, <strong>{{ $cita->mascota->dueno->name }}</strong>,</p>
            <p>Te escribimos para confirmarte que el estado de la programación médica de tu mascota ha cambiado. Los detalles de tu visita se encuentran listos en nuestro sistema:</p>

            <div class="details-box">
                <div class="details-row">
                    <strong>Paciente:</strong> {{ $cita->mascota->nombre }}
                </div>
                <div class="details-row">
                    <strong>Médico:</strong> Dr. {{ $cita->veterinario->name }}
                </div>
                <div class="details-row">
                    <strong>Fecha y Hora:</strong> {{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y — h:i A') }}
                </div>
                <div class="details-row">
                    <strong>Motivo:</strong> {{ $cita->motivo }}
                </div>
            </div>

            <p>Agradecemos tu puntualidad para brindar la mejor atención posible a tu paciente. Si necesitas realizar alguna modificación, recuerda que puedes gestionarla desde tu panel de usuario de la plataforma.</p>
            <p>Atentamente,<br><span style="color: #2563eb; font-weight: bold;">El Equipo Médico de la Clínica</span></p>
        </div>

        <div class="footer">
            Este es un correo automático generado por el Sistema de Gestión Veterinaria. Por favor no respondas a esta dirección.
        </div>
    </div>

</body>
</html>