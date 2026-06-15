<?php

namespace App\Http\Controllers;

use App\Services\BitacoraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CU08AsignarCuposController extends Controller
{
    public function index(): Response
    {
        $cupos = DB::table('cupo_carrera')
            ->join('carrera', 'cupo_carrera.carrera_id', '=', 'carrera.codigo')
            ->join('gestion_academica', 'cupo_carrera.gestion_academica_id', '=', 'gestion_academica.codigo')
            ->select(
                'cupo_carrera.codigo as cupo_codigo',
                'cupo_carrera.carrera_id',
                'carrera.codigo',
                'carrera.sigla',
                'carrera.nombre_carrera',
                'cupo_carrera.cupo_maximo',
                'cupo_carrera.cupos_disponibles',
                'gestion_academica.anio',
                'gestion_academica.gestion'
            )
            ->get();

        $carreras = DB::table('carrera')->select('codigo', 'sigla', 'nombre_carrera')->get();
        $gestiones = DB::table('gestion_academica')->select('codigo', 'anio', 'gestion')->get();

        // Obtener postulantes asignados (solo los con estado 'Asignado') y datos relevantes
        $ingresados = DB::table('postulante')
            ->leftJoin('carrera as c1', 'postulante.carrera_primera_opcion_id', '=', 'c1.codigo')
            ->leftJoin('carrera as c2', 'postulante.carrera_segunda_opcion_id', '=', 'c2.codigo')
            ->leftJoin('cupo_carrera as cc', 'postulante.carrera_asignada_id', '=', 'cc.carrera_id')
            ->leftJoin('gestion_academica', 'cc.gestion_academica_id', '=', 'gestion_academica.codigo')
            ->where('postulante.estado_asignacion', 'Asignado')
            ->select(
                'postulante.registro',
                'c1.sigla as primera_sigla',
                'c2.sigla as segunda_sigla',
                'cc.cupos_disponibles',
                'gestion_academica.anio',
                'gestion_academica.gestion'
            )
            ->get();

        return Inertia::render('CU08AsignarCupos', [
            'cupos' => $cupos,
            'carreras' => $carreras,
            'gestiones' => $gestiones,
            'ingresados' => $ingresados,
        ]);
    }

    public function assign(Request $request)
    {
        $summary = [
            'procesados' => 0,
            'asignados' => 0,
            'rechazados' => 0,
            'sin_cupo' => 0,
        ];
        $details = [];

        DB::transaction(function () use (&$summary, &$details, $request) {
            $cupos = DB::table('cupo_carrera')->get()->keyBy('carrera_id');

            $postulantes = DB::table('postulante')
                ->where('estado_asignacion', 'Pendiente')
                ->orderBy('id')
                ->get();

            $calificaciones = DB::table('calificacion')
                ->whereIn('registro_postulante', $postulantes->pluck('id'))
                ->get()
                ->groupBy('registro_postulante');

            foreach ($postulantes as $postulante) {
                $summary['procesados']++;

                $calificacionRows = $calificaciones->get($postulante->id, collect());
                // Count only the subject rows where the postulante scored >=60 in all three exams
                $passedSubjects = $calificacionRows->filter(function ($row) {
                    return ($row->nota1 ?? 0) >= 60 && ($row->nota2 ?? 0) >= 60 && ($row->nota3 ?? 0) >= 60;
                });
                // Eligible if has at least 4 subjects with all three exam scores >= 60
                $eligible = $passedSubjects->count() >= 4;

                if (!$eligible) {
                    DB::table('postulante')
                        ->where('id', $postulante->id)
                        ->update(['estado_asignacion' => 'No cumple requisitos']);

                    $summary['rechazados']++;
                    $details[] = [
                        'registro' => $postulante->registro,
                        'resultado' => 'No cumple requisitos de notas',
                    ];
                    continue;
                }

                $assignedCarreraId = null;
                $assignedDesc = null;
                $observacion = null;
                $esSegundaOpcion = false;
                $prioridad = 0;

                if ($postulante->carrera_primera_opcion_id && isset($cupos[$postulante->carrera_primera_opcion_id]) && $cupos[$postulante->carrera_primera_opcion_id]->cupos_disponibles > 0) {
                    $assignedCarreraId = $postulante->carrera_primera_opcion_id;
                    $assignedDesc = 'Primera opción';
                    $observacion = 'Asignado a primera opción';
                    $prioridad = 1;
                } elseif ($postulante->carrera_segunda_opcion_id && isset($cupos[$postulante->carrera_segunda_opcion_id]) && $cupos[$postulante->carrera_segunda_opcion_id]->cupos_disponibles > 0) {
                    $assignedCarreraId = $postulante->carrera_segunda_opcion_id;
                    $assignedDesc = 'Segunda opción';
                    $observacion = 'Asignado a segunda opción';
                    $esSegundaOpcion = true;
                    $prioridad = 2;
                } else {
                    $fallback = $cupos->first(function ($item) {
                        return $item->cupos_disponibles > 0;
                    });

                    if ($fallback) {
                        $assignedCarreraId = $fallback->carrera_id;
                        $assignedDesc = 'Opción con cupo disponible';
                        $observacion = 'Asignado a carrera con cupo libre';
                        $prioridad = 3;
                    }
                }

                if ($assignedCarreraId === null) {
                    DB::table('postulante')
                        ->where('id', $postulante->id)
                        ->update(['estado_asignacion' => 'Sin cupo']);

                    $summary['sin_cupo']++;
                    $details[] = [
                        'registro' => $postulante->registro,
                        'resultado' => 'LO SENTIMOS PERO NO PODRA INSCRIBIR ESTA GESTION DEBIDO A FALTA DE CUPOS',
                    ];
                    continue;
                }

                DB::table('postulante')
                    ->where('id', $postulante->id)
                    ->update([
                        'carrera_asignada_id' => $assignedCarreraId,
                        'estado_asignacion' => 'Asignado',
                    ]);

                DB::table('cupo_carrera')
                    ->where('carrera_id', $assignedCarreraId)
                    ->decrement('cupos_disponibles');

                DB::table('control_asignacion_carrera')->insert([
                    'postulante_id' => $postulante->id,
                    'carrera_asignada_id' => $assignedCarreraId,
                    'fecha_asignacion' => now()->toDateString(),
                    'es_segunda_opcion' => $esSegundaOpcion,
                    'prioridad' => $prioridad,
                    'observacion' => $observacion,
                ]);

                $summary['asignados']++;
                $details[] = [
                    'registro' => $postulante->registro,
                    'resultado' => $assignedDesc,
                ];

                BitacoraService::registrar(
                    "Asignación de postulante {$postulante->registro} ({$assignedDesc})",
                    $request->ip(),
                    $postulante->id_persona
                );

                if (isset($cupos[$assignedCarreraId])) {
                    $cupos[$assignedCarreraId]->cupos_disponibles--;
                }
            }
        });

        $updatedCupos = DB::table('cupo_carrera')
            ->join('carrera', 'cupo_carrera.carrera_id', '=', 'carrera.codigo')
            ->join('gestion_academica', 'cupo_carrera.gestion_academica_id', '=', 'gestion_academica.codigo')
            ->select(
                'cupo_carrera.codigo as cupo_codigo',
                'cupo_carrera.carrera_id',
                'carrera.codigo',
                'carrera.sigla',
                'carrera.nombre_carrera',
                'cupo_carrera.cupo_maximo',
                'cupo_carrera.cupos_disponibles',
                'gestion_academica.anio',
                'gestion_academica.gestion'
            )
            ->get();

        return response()->json([
            'message' => 'Proceso de asignación completado.',
            'summary' => $summary,
            'details' => $details,
            'cupos' => $updatedCupos,
        ]);
    }
}
