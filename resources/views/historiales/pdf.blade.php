<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Receta Médica — {{ $historiale->mascota->nombre }}</title>
    <style>
        /* Traducción de la paleta Tailwind "Modern Vet" a CSS puro para DomPDF */
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            color: #1e293b; /* text-slate-800 */
            font-size: 13px; 
            line-height: 1.5; 
            margin: 0;
            padding: 15px;
        }
        
        /* Encabezado */
        .header-table { width: 100%; border-bottom: 3px solid #0d9488; /* teal-600 */ padding-bottom: 15px; margin-bottom: 25px; }
        .clinic-name { font-size: 28px; font-weight: bold; color: #1e293b; letter-spacing: 0.5px; }
        .clinic-name span { color: #0d9488; /* teal-600 */ }
        .clinic-sub { font-size: 11px; color: #64748b; /* text-slate-500 */ margin-top: 4px; }
        .doc-title { font-size: 18px; font-weight: bold; text-align: right; color: #0f766e; /* text-teal-700 */ text-transform: uppercase; letter-spacing: 1px; }
        
        /* Tabla de Información */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .info-table th { 
            background-color: #f0fdfa; /* bg-teal-50 */
            text-align: left; 
            padding: 10px 12px; 
            font-weight: bold; 
            color: #0f766e; /* text-teal-700 */
            border-top: 2px solid #0d9488; 
            border-bottom: 1px solid #ccfbf1; 
        }
        .info-table td { 
            padding: 10px 12px; 
            background-color: #f8fafc; /* bg-slate-50 */
            border-bottom: 1px solid #e2e8f0; /* border-slate-200 */
            vertical-align: top;
            color: #334155;
        }

        /* Secciones de Contenido */
        .section-title { 
            font-size: 14px; 
            font-weight: bold; 
            color: #0f766e; 
            border-bottom: 2px solid #e2e8f0; 
            padding-bottom: 5px; 
            margin-top: 25px; 
            margin-bottom: 12px; 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
        }
        .content-box { 
            padding: 12px 15px; 
            background-color: #ffffff; 
            border: 1px solid #e2e8f0; 
            border-radius: 4px; 
            min-height: 60px; 
            color: #334155; 
        }
        
        /* Caja Especial para Tratamiento (Color Ambar) */
        .treatment-box { 
            padding: 12px 15px; 
            background-color: #fffbeb; /* bg-amber-50 */
            border: 1px solid #fde047; /* border-amber-300 */
            border-left: 4px solid #f59e0b; /* border-amber-500 */
            border-radius: 4px; 
            min-height: 80px; 
            color: #451a03; 
        }

        /* Firmas y Footer */
        .signature-area { margin-top: 80px; text-align: center; width: 100%; page-break-inside: avoid; }
        .signature-line { width: 250px; border-bottom: 1px solid #1e293b; margin: 0 auto 8px auto; }
        .footer { 
            position: absolute; 
            bottom: -10px; 
            left: 0; 
            right: 0; 
            text-align: center; 
            font-size: 10px; 
            color: #94a3b8; 
            border-top: 1px solid #e2e8f0; 
            padding-top: 10px; 
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="clinic-name">Vet<span>Care</span></div>
                <div class="clinic-sub">Centro Médico Veterinario de Especialidades — San Luis Potosí</div>
            </td>
            <td class="doc-title">
                Receta Médica<br>
                <span style="font-size: 11px; color: #64748b; font-weight: normal; letter-spacing: 0;">Fecha de emisión: {{ \Carbon\Carbon::parse($historiale->fecha_consulta)->format('d/m/Y') }}</span>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <th width="50%">Datos del Paciente</th>
            <th width="50%">Médico Tratante</th>
        </tr>
        <tr>
            <td>
                <strong>Nombre:</strong> {{ $historiale->mascota->nombre }}<br>
                <strong>Especie / Raza:</strong> {{ $historiale->mascota->especie }} — {{ $historiale->mascota->raza ?? 'Mestizo' }}<br>
                <strong>Propietario:</strong> {{ $historiale->mascota->dueno->name ?? 'N/A' }}
            </td>
            <td>
                <strong>Doctor:</strong> Dr(a). {{ $historiale->veterinario->name }}<br>
                <strong>Cédula Profesional:</strong> V-{{ 10000 + $historiale->veterinario_id }}<br>
                <strong>Contacto:</strong> {{ $historiale->veterinario->email }}
            </td>
        </tr>
    </table>

    <div class="section-title">Evaluación Inicial</div>
    <table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
        <tr>
            <td style="background-color: #f8fafc; padding: 10px 15px; border-left: 3px solid #0ea5e9; font-size: 12px;">
                <strong>Temperatura Corporal:</strong> {{ $historiale->temperatura ? $historiale->temperatura . ' °C' : 'No registrada' }}
            </td>
        </tr>
    </table>

    <div class="section-title">Diagnóstico Clínico</div>
    <div class="content-box">
        {!! nl2br(e($historiale->diagnostico)) !!}
    </div>

    <div class="section-title">Tratamiento e Indicaciones</div>
    <div class="treatment-box">
        <strong style="color: #b45309; text-transform: uppercase; font-size: 11px; display: block; margin-bottom: 6px;">Rx Prescripción:</strong>
        {!! nl2br(e($historiale->tratamiento_recetado)) !!}
    </div>

    <div class="signature-area">
        <div class="signature-line"></div>
        <strong>Dr(a). {{ $historiale->veterinario->name }}</strong><br>
        <span style="font-size: 11px; color: #64748b;">Médico Veterinario Zootecnista</span>
    </div>

    <div class="footer">
        Este documento es un comprobante oficial de atención médica emitido por VetCare System. Las indicaciones médicas descritas deben seguirse estrictamente.
    </div>

</body>
</html>