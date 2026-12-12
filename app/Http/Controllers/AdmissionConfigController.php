<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class AdmissionConfigController extends Controller
{
    public function show(): JsonResponse
    {
        $cronograma = config('admission.cronograma', []);
        $fechas = $cronograma['fechas_control'] ?? [];
        $etapa = $this->resolveStage($cronograma, $fechas);
        $fechaFinInscripcion = $fechas['fin_inscripcion'] ?? null;

        return response()->json([
            'cronograma' => array_merge($cronograma, [
                'etapa' => $etapa,
                'fecha_fin_inscripcion' => $fechaFinInscripcion
                    ? Carbon::parse($fechaFinInscripcion)->locale('es')->isoFormat('D [de] MMMM')
                    : null,
                'fecha_fin_inscricion' => $fechaFinInscripcion
                    ? Carbon::parse($fechaFinInscripcion)->locale('es')->isoFormat('D [de] MMMM')
                    : null,
            ]),
        ]);
    }

    private function resolveStage(array $cronograma, array $fechas): string
    {
        $manual = strtoupper((string) ($cronograma['etapa_manual'] ?? ''));
        $validStages = ['PREINSCRIPCION', 'INSCRIPCION', 'EVALUACION', 'RESULTADOS', 'FINALIZADO', 'STANDBY'];
        if (in_array($manual, $validStages, true)) {
            return $manual;
        }

        $today = Carbon::now(config('app.timezone'))->startOfDay();
        $date = static fn ($key) => !empty($fechas[$key])
            ? Carbon::parse($fechas[$key], config('app.timezone'))->startOfDay()
            : null;

        $startPre = $date('inicio_preinscripcion');
        $endPre = $date('fin_preinscripcion');
        $startIns = $date('inicio_inscripcion');
        $endIns = $date('fin_inscripcion');
        $startEvaluation = $date('inicio_evaluacion');
        $endEvaluation = $date('fin_evaluacion');
        $results = $date('resultados_publicacion');

        if ($results && $today->greaterThanOrEqualTo($results)) return 'RESULTADOS';
        if ($startEvaluation && $endEvaluation && $today->greaterThanOrEqualTo($startEvaluation) && $today->lessThanOrEqualTo($endEvaluation)) return 'EVALUACION';
        if ($startIns && $endIns && $today->greaterThanOrEqualTo($startIns) && $today->lessThanOrEqualTo($endIns)) return 'INSCRIPCION';
        if ($startPre && $endPre && $today->greaterThanOrEqualTo($startPre) && $today->lessThanOrEqualTo($endPre)) return 'PREINSCRIPCION';

        return $startPre && $today->lessThan($startPre) ? 'STANDBY' : 'FINALIZADO';
    }
}
