<?php

namespace App\Services;

use App\Imports\NotasExamenImport;
use App\Models\Inscripcion;
use App\Models\Nota;
use App\Models\Programa;
use App\Repositories\Contracts\NotaRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class NotaService
{
    public function __construct(
        protected NotaRepositoryInterface $notaRepository
    ) {
    }

    /**
     * Import exam grades from Excel file
     */
    public function importExamGrades(UploadedFile $file): array
    {
        try {
            Excel::import(new NotasExamenImport, $file);

            return [
                'success' => true,
                'message' => 'Las Notas del Examen de Admisión se han importado correctamente.',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al importar las notas: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Save or update interview grade
     */
    public function saveInterviewGrade(int $inscripcionId, float $notaEntrevista): array
    {
        $inscripcion = Inscripcion::find($inscripcionId);

        if (!$inscripcion) {
            return [
                'success' => false,
                'message' => 'Inscripción no encontrada',
            ];
        }

        Nota::updateOrCreate(
            ['inscripcion_id' => $inscripcionId],
            ['entrevista' => $notaEntrevista]
        );

        return [
            'success' => true,
            'message' => 'Nota guardada correctamente',
        ];
    }

    /**
     * Calculate final grades with merit ranking
     */
    public function calculateFinalGrades(): Collection
    {
        $programas = Programa::with([
            'grado',
            'inscripciones' => function ($query) {
                $query->where([
                    'val_digital' => 1,
                    'estado' => true,
                ])
                    ->whereHas('nota', function ($notaQuery) {
                        $notaQuery->whereNotNull('cv')
                            ->whereNotNull('entrevista')
                            ->whereNotNull('examen');
                    })
                    ->with(['postulante', 'nota']);
            },
        ])->where('estado', true)->get();

        // Ordenar y asignar mérito
        $programas->each(function ($programa) {
            // 1. Calcular puntaje final
            foreach ($programa->inscripciones as $inscripcion) {
                $nota = $inscripcion->nota;
                $inscripcion->puntaje_final = floatval($nota->cv) + floatval($nota->entrevista) + floatval($nota->examen);
            }

            // 2. Ordenar por puntaje final descendente
            $inscripcionesOrdenadas = $programa->inscripciones->sortByDesc('puntaje_final')->values();

            // 3. Asignar mérito considerando empates
            $merito = 1;
            $ultimoPuntaje = null;
            $contadorEmpates = 0;

            foreach ($inscripcionesOrdenadas as $index => $inscripcion) {
                if ($inscripcion->puntaje_final === $ultimoPuntaje) {
                    $inscripcion->merito = $merito;
                    $contadorEmpates++;
                } else {
                    $merito = $index + 1;
                    $inscripcion->merito = $merito;
                    $ultimoPuntaje = $inscripcion->puntaje_final;
                    $contadorEmpates = 0;
                }
            }

            $programa->inscripciones = $inscripcionesOrdenadas;
        });
        return $programas;
    }

    public function getEvaluationSummary(): Collection
    {
        // withCount reemplaza cargar toda la colección de inscripciones para contar en PHP
        $programas = Programa::with(['facultad', 'grado', 'docente', 'docenteEntrevista'])
            ->withCount([
                'inscripciones as total_inscritos_count',
                'inscripciones as aptos_count' => function ($q) {
                    $q->where('val_fisico', 1);
                },
                'inscripciones as evaluados_cv_count' => function ($q) {
                    $q->whereHas('nota', fn($n) => $n->whereNotNull('cv')->whereRaw("cv REGEXP '^-?[0-9]+(\\.[0-9]+)?$'"));
                },
                'inscripciones as evaluados_entrevista_count' => function ($q) {
                    $q->whereHas('nota', fn($n) => $n->whereNotNull('entrevista')->whereRaw("entrevista REGEXP '^-?[0-9]+(\\.[0-9]+)?$'"));
                },
            ])
            ->get();

        return $programas->map(function ($programa) {
            $total_inscritos    = $programa->total_inscritos_count ?? 0;
            $aptos              = $programa->aptos_count ?? 0;
            $evaluados_cv       = $programa->evaluados_cv_count ?? 0;
            $evaluados_entrevista = $programa->evaluados_entrevista_count ?? 0;

            $cobertura_cv        = $aptos > 0 ? round(($evaluados_cv / $aptos) * 100, 2) : 0;
            $cobertura_entrevista = $total_inscritos > 0 ? round(($evaluados_entrevista / $total_inscritos) * 100, 2) : 0;

            $abreviatura_grado = match ($programa->grado->id) {
                1 => 'Doctorado',
                2 => 'Maestria',
                3 => 'Segunda Especialidad Profesional',
                default => 'N/A'
            };

            return [
                'id' => $programa->id,
                'grado_id' => $programa->grado->id,
                'grado_programa' => $abreviatura_grado . ' en ' . $programa->nombre,
                'facultad' => $programa->facultad->siglas,
                'docente_cv_id' => $programa->docente?->id ?? null,
                'docente_cv_nombres' => $programa->docente?->nombres ?? 'No asignado',
                'docente_cv_apellidos' => ($programa->docente?->ap_paterno . ' ' . $programa->docente?->ap_materno) ?? '',
                'docente_entrevista_id' => $programa->docenteEntrevista?->id ?? null,
                'docente_entrevista_nombres' => $programa->docenteEntrevista?->nombres ?? 'No asignado',
                'docente_entrevista_apellidos' => ($programa->docenteEntrevista?->ap_paterno . ' ' . $programa->docenteEntrevista?->ap_materno) ?? '',
                'inscritos' => $total_inscritos,
                'aptos' => $aptos,
                'evaluados_cv' => $evaluados_cv,
                'evaluados_entrevista' => $evaluados_entrevista,
                'cobertura_cv' => $cobertura_cv,
                'cobertura_entrevista' => $cobertura_entrevista,
            ];
        });
    }

    /**
     * Get daily grades summary
     */
    public function getDailyGradesSummary(): Collection
    {
        $notas = Nota::whereNotNull('cv')
            ->with('inscripcion.programa.docente', 'inscripcion.programa.grado')
            ->get();

        return $notas->map(function ($nota) {
            $docente = $nota->inscripcion?->programa?->docente;

            return [
                'created_at' => $nota->created_at->toDateString(),
                'grado_id' => $nota->inscripcion->programa->grado->id,
                'grado_nombre' => $nota->inscripcion->programa->grado->nombre,
                'docente' => $docente->id ?? 'No asignado',
                'docente_nombres' => $docente->nombres ?? 'No asignado',
                'docente_apellidos' => ($docente->ap_paterno ?? '') . ' ' . ($docente->ap_materno ?? ''),
            ];
        });
    }

    /**
     * Get daily grades summary — select solo columnas necesarias para reducir payload.
     */
    public function getNotasDiariasSummary(): Collection
    {
        $notas = Nota::select('id', 'inscripcion_id', 'cv', 'created_at')
            ->whereNotNull('cv')
            ->with([
                'inscripcion:id,programa_id',
                'inscripcion.programa:id,grado_id,docente_id',
                'inscripcion.programa.grado:id,nombre',
                'inscripcion.programa.docente:id,nombres,ap_paterno,ap_materno',
            ])
            ->get();

        return $notas->map(function ($nota) {
            $docente = $nota->inscripcion?->programa?->docente;

            return [
                'created_at' => $nota->created_at->toDateString(),
                'grado_id' => $nota->inscripcion->programa->grado->id,
                'grado_nombre' => $nota->inscripcion->programa->grado->nombre,
                'docente' => $docente->id ?? 'No asignado',
                'docente_nombres' => $docente->nombres ?? 'No asignado',
                'docente_apellidos' => ($docente->ap_paterno ?? '') . ' ' . ($docente->ap_materno ?? ''),
            ];
        });
    }
}
