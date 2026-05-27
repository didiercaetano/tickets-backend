<!DOCTYPE html>
<html lang="en">

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px;">
    <table width="100%" cellspacing="0" cellpadding="0"
        style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <tr>
            <td style="background-color: {{ $color }}; padding: 20px; text-align: center; color: white;">
                <h2 style="margin: 0;">📅 Notificación de Evento</h2>
                <p>IMPORTANTE: No responda este mensaje que ha sido generado automáticamente, no se garantiza la lectura
                    de las respuestas por parte del remitente.</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <p style="font-size: 16px;">
                    Te informamos que se ha actualizado la información del siguiente evento:
                </p>

                @if (!empty($observacion))
                    <div
                        style="background-color: #fef3c7; border-left: 6px solid #f59e0b; padding: 15px; margin-bottom: 20px; font-family: Arial, sans-serif; color: #78350f;">
                        <strong>🔎 Observación:</strong><br>
                        {{ $observacion }}
                    </div>
                @endif

                <table width="100%" cellpadding="8" style="margin-top: 20px; font-size: 15px;">
                    @yield('body')
                </table>

                <p style="margin-top: 30px; font-size: 16px;">Puedes ver más detalles en el siguiente
                    enlace:</p>

                <p style="text-align: center; margin: 30px 0;">
                    <a href="https://aplicaciones.rree.gob.bo/salones"
                        style="background-color: #007BFF; color: white; text-decoration: none; padding: 12px 20px; border-radius: 5px; font-size: 16px;">
                        Ver evento
                    </a>
                </p>

                <p style="font-size: 14px; color: #777;">Si no reconoces este mensaje, puedes ignorarlo.</p>
            </td>
        </tr>
        <tr>
            <td style="background-color: #f0f0f0; padding: 15px; text-align: center; font-size: 13px; color: #666;">
                Este es un mensaje automático del Sistema de Reserva de Salones.
            </td>
        </tr>
    </table>
</body>

</html>
