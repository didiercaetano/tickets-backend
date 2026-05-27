@extends('emails.evento.index')

@section('body')
    <tr>
        <td><strong>#️⃣ N° de solicitud:</strong></td>
        <td><span style="font-size: 15px; font-weight: black;">
                {{ $evento->numero }}
            </span>
        </td>
    </tr>

    <tr>
        <td><strong>📌 Estado actual:</strong></td>
        <td><span
                style="background-color: #fde68a; color: #b45309; padding: 10px 15px; border-radius: 5px; font-size: 15px; font-weight: bold;">
                {{ $evento->estado->nombre }}
            </span>
        </td>
    </tr>

    @if (!empty($mensaje))
        <tr>
            <td><strong>📝 Acción:</strong></td>
            <td>
                <div
                    style="background-color: #c7e7fe; border-left: 6px solid #0baff5; padding: 15px; margin-bottom: 20px; font-family: Arial, sans-serif; color: #0f3578;">
                    {{ $mensaje }}
                </div>
            </td>
        </tr>
    @endif

    <tr>
        <td><strong>📍 Ubicación:</strong></td>
        <td>{{ $evento->ubicacion->nombre }}</td>
    </tr>

    <tr>
        <td><strong>🎉 Nombre del evento:</strong></td>
        <td>{{ $evento->objeto }}</td>
    </tr>

    <tr>
        <td><strong>🏦 Unidad Organizacional solicitante:</strong></td>
        <td>{{ $evento->unidadOrganizacional->nombre }}</td>
    </tr>

    <tr>
        <td><strong>👤 Responsable del evento:</strong></td>
        <td>{{ $evento->responsable->nombre_completo }}</td>
    </tr>

    <tr>
        <td><strong>📠 Número interno de ref.:</strong></td>
        <td>{{ $evento->numero_interno }}</td>
    </tr>

    <tr>
        <td><strong>🗓️ Fechas:</strong></td>
        <td></td>
    </tr>

    <tr>
        <td valign="top"><strong>⏰ Horarios:</strong></td>
        <td>
            <table cellpadding="6" cellspacing="0" width="100%"
                style="border: 1px solid #ccc; border-collapse: collapse; font-size: 14px;">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th style="border: 1px solid #ccc; text-align: left;">📅 Fecha</th>
                        <th style="border: 1px solid #ccc; text-align: left;">🕒 Inicio</th>
                        <th style="border: 1px solid #ccc; text-align: left;">🕔 Fin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($evento->horarios->sortBy('fecha') as $horario)
                        <tr>
                            <td style="border: 1px solid #ccc;">
                                {{ \Carbon\Carbon::parse($horario->fecha)->format('d/m/Y') }}
                            </td>
                            <td style="border: 1px solid #ccc;">
                                {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }}</td>
                            <td style="border: 1px solid #ccc;">
                                {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>
    </tr>

    <tr>
        <td valign="top"><strong>📦 Requerimientos:</strong></td>
        <td>
            @if ($evento->requerimientos->isNotEmpty())
                <table cellpadding="6" cellspacing="0" width="100%"
                    style="border: 1px solid #ccc; border-collapse: collapse; font-size: 14px;">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th style="border: 1px solid #ccc; text-align: left;">📁 Tipo</th>
                            <th style="border: 1px solid #ccc; text-align: left;">📦 Ítem</th>
                            <th style="border: 1px solid #ccc; text-align: center;">🔢 Cantidad</th>
                            <th style="border: 1px solid #ccc; text-align: left;">📝 Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($evento->requerimientos as $requerimiento)
                            <tr>
                                <td style="border: 1px solid #ccc;">{{ $requerimiento->item->tipo->nombre ?? '—' }}</td>
                                <td style="border: 1px solid #ccc;">{{ $requerimiento->item->nombre ?? '—' }}</td>
                                <td style="border: 1px solid #ccc; text-align: center;">
                                    {{ $requerimiento->cantidad ?? '—' }}</td>
                                <td style="border: 1px solid #ccc;">{{ $requerimiento->observacion ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <em>Sin requerimientos registrados.</em>
            @endif
        </td>
    </tr>

    <tr>
        <td valign="top"><strong>🍵 Refrigerio:</strong></td>
        <td>
            @if ($evento->tiene_refrigerio && $evento->refrigerio)
                <table cellpadding="6" cellspacing="0" width="100%"
                    style="border: 1px solid #ccc; border-collapse: collapse; font-size: 14px;">
                    <tbody>
                        <tr>
                            <td style="background-color: #f8f9fa; border: 1px solid #ccc; width: 30%;"><strong>✏️
                                    Tipo</strong>
                            </td>
                            <td style="border: 1px solid #ccc;">
                                {{ $evento->refrigerio->tipo->nombre }}
                            </td>
                        </tr>
                        <tr>
                            <td style="background-color: #f8f9fa; border: 1px solid #ccc;"><strong>🕒 Hora de servicio
                                    aprox.</strong></td>
                            <td style="border: 1px solid #ccc;">
                                {{ \Carbon\Carbon::parse($evento->refrigerio->hora)->format('H:i') }} hrs
                            </td>
                        </tr>
                        <tr>
                            <td style="background-color: #f8f9fa; border: 1px solid #ccc;"><strong>📝 Observaciones</strong>
                            </td>
                            <td style="border: 1px solid #ccc;">
                                {{ $evento->refrigerio->observacion ?? '—' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            @else
                <em>Sin refrigerio registrado.</em>
            @endif
        </td>
    </tr>

    <tr>
        <td valign="top"><strong>😀 Participantes:</strong></td>
        <td>
            <table cellpadding="6" cellspacing="0" width="100%"
                style="border: 1px solid #ccc; border-collapse: collapse; font-size: 14px;">
                <tbody>
                    <tr>
                        <td style="background-color: #f8f9fa; border: 1px solid #ccc; width: 30%;"><strong>👥
                                Cantidad</strong>
                        </td>
                        <td style="border: 1px solid #ccc;">
                            {{ $evento->participantes->cantidad }}
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f8f9fa; border: 1px solid #ccc;"><strong>📝 Detalle</strong></td>
                        <td style="border: 1px solid #ccc;">
                            {{ $evento->participantes->descripcion }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr>
        <td><strong>✏️ Información adicional:</strong></td>
        <td>{{ $evento->informacion_adicional }}</td>
    </tr>
@endsection
