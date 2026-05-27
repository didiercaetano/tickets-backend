<?php

namespace App\Services\Admin\Reporte;

use Illuminate\Support\Facades\Request;
use App\Services\Commun\JasperReportService;
use Illuminate\Support\Facades\Http;

class ReportService
{

    function __construct(protected JasperReportService $jasperReportService)
    {
    }

    function index()
    {
        return match (request()->query('tipo')) {
            'general' => $this->general(),
            default => null,
        };
    }

    private function general()
    {
        return Http::withBasicAuth(
            $this->jasperReportService->username,
            $this->jasperReportService->password
        )
            ->get(
                "{$this->jasperReportService->url}/reports/Produccion/Salones/evento.general.pdf",
                [
                    'usuario' => request()->input('usuario'),
                    'fecha_reporte' => now()->format('d/m/Y H:i:s'),
                    'numero' => request()->input('filter')['numero'] ?? null,
                    'descripcion' => request()->input('filter')['objeto'] ?? null,
                    'tipo_evento_id' => request()->input('filter')['tipo'] ?? null,
                    'fecha_fin' => request()->input('filter')['fecha_fin'] ?? null,
                    'estado_evento_id' => request()->input('filter')['estado'] ?? null,
                    'fecha_inicio' => request()->input('filter')['fecha_inicio'] ?? null,
                    'unidad_solicitante_id' => request()->input('filter')['uni_org_id'] ?? null,
                ]
            );
    }
}
