<?php

namespace App\Http\Controllers;

use App\DTOs\InscripcionData;
use App\Http\Requests\StoreInscripcionRequest;
use App\Models\Inscripcion;
use App\Repositories\Contracts\InscripcionRepositoryInterface;
use App\Repositories\Contracts\ProgramaRepositoryInterface;
use App\Services\InscripcionService;
use Exception;
use Illuminate\Http\Request;

use App\Repositories\InscripcionRepository;

use App\Http\Resources\InscripcionResource;

class InscripcionController extends BaseController
{
    public function __construct(
        protected InscripcionService $inscripcionService,
        protected InscripcionRepositoryInterface $inscripcionRepository,
        protected ProgramaRepositoryInterface $programaRepository,
        protected \App\Services\ReportService $reportService,
        protected \App\Services\ValidationService $validationService
    ) {
    }

    /**
     * Método para obtener todos los registros
     */
    public function index()
    {
        return $this->handleRequest(function () {
            $inscripciones = $this->inscripcionRepository->getAllWithRelations();
            return $this->successResponse(InscripcionResource::collection($inscripciones));
        }, 'Error al obtener las inscripciones');
    }

    /** Listado ligero y paginado para la tabla de inscripciones digitales. */
    public function lista(Request $request)
    {
        return $this->handleRequest(function () use ($request) {
            $statusColumn = $request->query('tipo') === 'fisico'
                ? 'inscripcions.val_fisico'
                : 'inscripcions.val_digital';
            $query = Inscripcion::query()
                ->leftJoin('postulantes', 'postulantes.id', '=', 'inscripcions.postulante_id')
                ->leftJoin('programas', 'programas.id', '=', 'inscripcions.programa_id')
                ->leftJoin('grados', 'grados.id', '=', 'programas.grado_id')
                ->select('inscripcions.*')
                ->with([
                    'programa:id,nombre,grado_id,estado',
                    'programa.grado:id,nombre',
                    'postulante:id,nombres,ap_paterno,ap_materno,tipo_doc,num_iden,celular',
                    'postulante.documentos' => fn ($query) => $query
                        ->select('id', 'postulante_id', 'tipo', 'url')
                        ->whereIn('tipo', ['DocumentoIdentidad', 'Curriculum', 'Foto', 'Voucher']),
                ]);

            if ($request->query('tipo') === 'fisico') {
                $query->where('inscripcions.val_digital', 1);
            }

            if ($search = trim((string) $request->query('search', ''))) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('postulantes.nombres', 'like', "%{$search}%")
                        ->orWhere('inscripcions.id', 'like', "%{$search}%")
                        ->orWhere('postulantes.ap_paterno', 'like', "%{$search}%")
                        ->orWhere('postulantes.ap_materno', 'like', "%{$search}%")
                        ->orWhere('postulantes.tipo_doc', 'like', "%{$search}%")
                        ->orWhere('postulantes.num_iden', 'like', "%{$search}%")
                        ->orWhere('postulantes.celular', 'like', "%{$search}%")
                        ->orWhere('inscripcions.codigo', 'like', "%{$search}%")
                        ->orWhere('programas.nombre', 'like', "%{$search}%")
                        ->orWhere('grados.nombre', 'like', "%{$search}%");
                });
            }

            $statuses = array_filter(explode(',', (string) $request->query('status', '')),
                fn ($status) => in_array($status, ['0', '1', '2'], true));
            if ($statuses) {
                $query->whereIn($statusColumn, $statuses);
            }
            if ($request->filled('grado')) {
                $query->where('programas.grado_id', $request->query('grado'));
            }
            if ($request->filled('programa')) {
                $query->where('inscripcions.programa_id', $request->query('programa'));
            }

            $sortColumns = [
                'id' => 'inscripcions.id',
                'nombre_completo' => 'postulantes.ap_paterno',
                'grado' => 'grados.nombre',
                'doc_iden' => 'postulantes.num_iden',
                'estado' => $statusColumn,
            ];
            $sort = $sortColumns[$request->query('sort', 'id')] ?? 'inscripcions.id';
            $direction = $request->query('direction') === 'descending' ? 'desc' : 'asc';
            $query->orderBy($sort, $direction)->orderBy('inscripcions.id', 'desc');

            $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
            $page = $query->paginate($perPage);
            $rows = $page->getCollection()->map(fn (Inscripcion $item) => [
                'id' => $item->id,
                'postulante_id' => $item->postulante_id,
                'programa_id' => $item->programa_id,
                'codigo' => $item->codigo,
                'val_digital' => $item->val_digital,
                'val_fisico' => $item->val_fisico,
                'observacion' => $item->observacion,
                'created_at' => $item->created_at,
                'programa' => $item->programa ? [
                    'id' => $item->programa->id,
                    'nombre' => $item->programa->nombre,
                    'grado_id' => $item->programa->grado_id,
                    'estado' => $item->programa->estado,
                    'grado' => $item->programa->grado ? ['nombre' => $item->programa->grado->nombre] : null,
                ] : null,
                'postulante' => $item->postulante ? [
                    'id' => $item->postulante->id,
                    'nombres' => $item->postulante->nombres,
                    'ap_paterno' => $item->postulante->ap_paterno,
                    'ap_materno' => $item->postulante->ap_materno,
                    'tipo_doc' => $item->postulante->tipo_doc,
                    'num_iden' => $item->postulante->num_iden,
                    'celular' => $item->postulante->celular,
                    'documentos' => $item->postulante->documentos->map(fn ($documento) => [
                        'tipo' => $documento->tipo,
                        'url' => $documento->url,
                    ])->values(),
                ] : null,
            ])->values();

            return $this->successResponse([
                'rows' => $rows,
                'meta' => [
                    'current_page' => $page->currentPage(),
                    'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(),
                    'total' => $page->total(),
                ],
            ]);
        }, 'Error al obtener el listado de inscripciones');
    }

    /**
     * Método para almacenar una nueva inscripción
     */
    public function store(StoreInscripcionRequest $request)
    {
        return $this->handleRequest(function () use ($request) {
            $inscripcionData = InscripcionData::fromRequest($request);
            $resultado = $this->inscripcionService->storeInscripcion($inscripcionData);

            if ($resultado['success']) {
                // $this->logActivity('Nueva inscripción registrada', null, $resultado['data'] ?? []);
                return $this->successResponse(
                    $resultado['data'] ?? [],
                    $resultado['message'],
                    201
                );
            }

            return $this->errorResponse($resultado['message'], 422);
        }, 'Error inesperado al procesar la inscripción');
    }

    /**
     * Método para mostrar una Inscripcion y los programa posibles segun el voucher que pago el postulante.
     * Se pasa el voucher ya cargado al service para evitar una segunda query con relaciones pesadas.
     */
    public function show($id)
    {
        $inscripcion = $this->inscripcionRepository->findWithRelations($id);

        if (!$inscripcion) {
            return response()->json(['message' => 'Inscripción no encontrada'], 404);
        }

        try {
            // Pasamos el concepto_pago_id directamente desde la inscripción ya cargada
            $programasPosibles = $this->programaRepository->getByConceptoPago(
                $inscripcion->voucher->concepto_pago_id
            );
            $programasPosibles->load('grado');
            $gradosPosibles = $programasPosibles->pluck('grado')->unique('id')->values();
        } catch (\Exception $e) {
            $programasPosibles = [];
            $gradosPosibles = [];
        }

        $data = $inscripcion->toArray();
        $data['programas_posibles'] = $programasPosibles;
        $data['grados_posibles'] = $gradosPosibles;

        return response()->json($data, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Método no implementado en refactorización actual'], 501);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->inscripcionRepository->delete($id);
        return response()->json(['message' => 'Inscripción eliminada'], 200);
    }

    /**
     * Validar digitalmente una inscripción
     */
    public function valDigital(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:inscripcions,id',
            'tipoVal' => 'required|digits_between:0,2',
            'observacion' => 'required_if:tipoVal,2|string|max:255',
        ]);

        $result = $this->validationService->validateDigital(
            $validated['id'],
            $validated['tipoVal'],
            $validated['observacion'] ?? null
        );
        return response()->json($result);
    }


    public function reportProgramasNoAperturadosPDF()
    {
        return $this->reportService->generateProgramasNoAperturadosPDF();
    }


    public function reportProgramasAperturadosPDF()
    {
        return $this->reportService->generateProgramasAperturadosPDF();
    }

    // Reporte diario de inscritos por facultad en pdf
    public function reportFacultadPDF()
    {
        return $this->reportService->generateFacultadPDF();
    }

    /**
     * Validar físicamente una inscripción
     */
    public function valFisica($id)
    {
        return $this->handleRequest(function () use ($id) {
            $result = $this->validationService->validateFisica($id);
            return $this->successResponse($result, 'Se validó correctamente');
        }, 'Error al validar físicamente la inscripción');
    }

    /**
     * Enviar correo de validación digital y constancia de postulante
     */
    public function enviarCorreo($id)
    {
        return $this->handleRequest(function () use ($id) {
            $result = $this->validationService->sendValidationEmail($id);
            return $this->successResponse(null, $result['message']);
        }, 'Error al enviar el correo de validación');
    }

    /**
     * Obtener programas posibles para el voucher de la inscripción
     */
    public function programasPosibles($id)
    {
        return $this->handleRequest(function () use ($id) {
            $programas = $this->inscripcionService->getProgramasPosibles($id);
            return $this->successResponse($programas);
        }, 'Error al obtener programas posibles');
    }

    /**
     * Generar reporte general de inscripciones (Excel)
     */
    public function report(Request $request)
    {
        return $this->handleRequest(function () use ($request) {
            $gradoId = intval($request->input('grado'));
            $programaId = intval($request->input('programa'));

            $this->logActivity('Reporte de inscripciones generado', null, [
                'grado_id' => $gradoId,
                'programa_id' => $programaId,
            ]);

            return $this->reportService->generateInscripcionReport($gradoId, $programaId);
        }, 'Error al generar el reporte de inscripciones');
    }

    /**
     * Generar reporte diario de inscripciones (Excel)
     */
    public function reportDiario()
    {
        return $this->handleRequest(function () {
            $this->logActivity('Reporte diario de inscripciones generado');
            return $this->reportService->generateDailyReport();
        }, 'Error al generar el reporte diario');
    }

    /**
     * Generar reporte diario de inscritos por facultad (Excel)
     */
    public function reportDiarioFacultad()
    {
        return $this->handleRequest(function () {
            $this->logActivity('Reporte diario por facultad generado');
            return $this->reportService->generateFacultadReport();
        }, 'Error al generar el reporte por facultad');
    }

    /**
     * Generar reporte de programas top (PDF)
     */
    public function reportProgramasTop()
    {
        return $this->handleRequest(function () {
            $this->logActivity('Reporte de programas top generado');
            return $this->reportService->generateProgramasTopPDF();
        }, 'Error al generar el reporte de programas top');
    }


    public function inscripcionNota()
    {
        try {
            // Ordenar por apellido en BD y seleccionar solo campos necesarios
            $inscripcions = Inscripcion::with([
                'programa:id,nombre,grado_id,facultad_id',
                'programa.grado:id,nombre',
                'programa.facultad:id,nombre,siglas',
                'postulante:id,nombres,ap_paterno,ap_materno,num_iden,email',
                'nota',
            ])->get();
            return response()->json($inscripcions, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las inscripciones',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function reportPreinscritosSinPagar()
    {
        return $this->reportService->generatePreinscritosSinPagarReport();
    }

    public function resumenInscripcion()
    {
        return $this->handleRequest(function () {
            $result = $this->reportService->getResumenInscripcionData();
            return $this->successResponse($result);
        }, 'Error al obtener el resumen de inscripciones');
    }

    public function estadoInscripcion()
    {
        return $this->handleRequest(function () {
            $result = $this->reportService->getEstadoInscripcionData();
            return $this->successResponse($result);
        }, 'Error al obtener el estado de las inscripciones');
    }


    // El mismo reporte de arriba solo que en una sola tabla
    /* public function reportFacultadPDF()
    {
        try {
            // Obtener los grados por facultad con sus programas y el total de inscritos
            $facultades = Facultad::with(['programas.grado', 'programas.inscripciones'])
                ->get()
                ->map(function ($facultad) {
                    return $facultad->programas->map(function ($programa) use ($facultad) {
                        // Obtener el total de inscritos
                        $totalInscritos = $programa->inscripciones->count();

                        return (object)[
                            'facultad' => $facultad->nombre,
                            'grado' => $programa->grado ? $programa->grado->nombre : 'N/A', // Evitar error si no hay grado
                            'programa' => $programa->nombre,
                            'total_inscritos' => $totalInscritos,
                        ];
                    });
                })
                ->flatten();

            // Pasar los datos a la vista
            $pdf = Pdf::loadView('reporte-inscripcion', [
                'datos' => $facultades,
                'fechaHora' => now(),  // Fecha y hora actual
            ]);

            // Definir nombre del archivo PDF
            $nombreArchivo = "reporte-inscripcion.pdf";

            // Configuración del tamaño de la página y orientación
            $pdf->setPaper('A4', 'portrait');

            // Renderizar PDF
            return $pdf->stream($nombreArchivo);
        } catch (\Exception $e) {
            // Manejar cualquier error que pueda ocurrir
            return response()->json([
                'success' => false,
                'message' => 'Error al generar la constancia en PDF.',
                'error' => $e->getMessage()
            ], 500);
        }
    } */

    public function reportFinalExcel()
    {
        return $this->reportService->generateFinalReportExcel();
    }

    public function reportPersonalizadoExcel(Request $request)
    {
        $gradoId = $request->input('grado');
        $programaId = $request->input('programa');
        $aperturado = $request->input('aperturado');
        $notasFilter = $request->input('notas');
        $search = $request->input('search');
        \Illuminate\Support\Facades\Log::info('reportPersonalizadoExcel received:', [
            'grado' => $gradoId,
            'programa' => $programaId,
            'aperturado' => $aperturado,
            'notas' => $notasFilter,
            'search' => $search
        ]);
        return $this->reportService->generatePersonalizadoReportExcel($gradoId, $programaId, $aperturado, $notasFilter, $search);
    }

    public function reportNotasFinalExcel(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa') ? intval($request->input('programa')) : null;

        return $this->reportService->generateNotasFinalReportExcel($gradoId, $programaId);
    }

    public function reportFinalPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateFinalPdf($gradoId, $programaId);
    }

    public function reportFinalAulasPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateFinalAulasPdf($gradoId, $programaId);
    }

    public function reportFinalFirmasPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateFinalFirmasPdf($gradoId, $programaId);
    }

    public function reportComplementarioPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateComplementarioAsistenciaPdf($gradoId, $programaId);
    }

    public function reportComplementarioEntrevistaPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateComplementarioEntrevistaPdf($gradoId, $programaId);
    }

    public function reportResumenAulasPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateAulasResumenPdf($gradoId, $programaId);
    }

    public function reportResumenEvaluadoresPdf(Request $request)
    {
        $gradoId = $request->input('grado') ? intval($request->input('grado')) : null;
        $programaId = $request->input('programa');
        return $this->reportService->generateEvaluadoresPdf($gradoId, $programaId);
    }

    public function resumenGeneralInscripcion()
    {
        return response()->json($this->reportService->getResumenGeneralInscripcion());
    }

    public function resumenInscripcionGrafico()
    {
        $inscripciones = $this->reportService->getResumenInscripcionGraficoData();
        return $this->successResponse($inscripciones);
    }
}
