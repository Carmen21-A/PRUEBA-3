<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\BitacoraService;
use Inertia\Inertia;

class CU05RegistrarCalificacionesController extends Controller
{
    public function index()
    {
        $grupos = DB::table('grupo')
            ->join('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->join('docente', 'grupo.codigo_docente', '=', 'docente.id')
            ->select(
                'grupo.codigo',
                'grupo.nombre_grupo',
                'grupo.codigo_materia',
                'materia.nombre_materia',
                'docente.id as docente_id',
                'docente.codigo as docente_codigo',
                'docente.especialidad as docente_especialidad'
            )
            ->get();

        $postulantes = DB::table('postulante')
            ->join('persona', 'postulante.id_persona', '=', 'persona.id')
            ->select(
                'postulante.id',
                'postulante.registro',
                'postulante.codigo_grupo',
                'persona.nombre',
                'persona.apellido'
            )
            ->whereNotNull('postulante.codigo_grupo')
            ->get();

        $calificaciones = DB::table('calificacion')
            ->join('examen', 'calificacion.codigo_examen', '=', 'examen.codigo')
            ->join('postulante', 'calificacion.registro_postulante', '=', 'postulante.id')
            ->join('persona', 'postulante.id_persona', '=', 'persona.id')
            ->join('grupo', 'postulante.codigo_grupo', '=', 'grupo.codigo')
            ->join('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->select(
                'calificacion.id',
                'calificacion.nota1',
                'calificacion.nota2',
                'calificacion.nota3',
                'examen.fecha_examen',
                'postulante.registro',
                'persona.nombre',
                'persona.apellido',
                'grupo.nombre_grupo',
                'materia.nombre_materia'
            )
            ->get();

        return Inertia::render('CU05RegistrarCalificaciones', [
            'grupos' => $grupos,
            'postulantes' => $postulantes,
            'calificaciones' => $calificaciones,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'grupo_codigo' => 'required|integer|exists:grupo,codigo',
            'postulante_id' => 'required|integer|exists:postulante,id',
            'notas' => 'required|array|size:3',
            'notas.*' => 'required|integer|min:0|max:100',
        ], [
            'notas.size' => 'Se requieren exactamente 3 notas.',
            'notas.*.integer' => 'Las notas deben ser números enteros entre 0 y 100.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        $postulante = DB::table('postulante')
            ->where('id', $validated['postulante_id'])
            ->where('codigo_grupo', $validated['grupo_codigo'])
            ->first();

        if (!$postulante) {
            return response()->json([
                'errors' => [
                    'postulante_id' => ['El postulante seleccionado no pertenece al grupo elegido.'],
                ],
            ], 422);
        }

        DB::transaction(function () use ($validated, $postulante) {
            $codigoExamen = DB::table('examen')->insertGetId([
                'fecha_examen' => date('Y-m-d'),
                'registro_postulante' => $postulante->id,
            ]);

            $promedio = ($validated['notas'][0] + $validated['notas'][1] + $validated['notas'][2]) / 3;
            $estado = $promedio >= 60 ? 'APROBADO' : 'REPROBADO';

            DB::table('calificacion')->insert([
                'nota1' => $validated['notas'][0],
                'nota2' => $validated['notas'][1],
                'nota3' => $validated['notas'][2],
                'promedio' => $promedio,
                'estado' => $estado,
                'registro_postulante' => $postulante->id,
                'codigo_examen' => $codigoExamen,
            ]);

            BitacoraService::registrar(
                "Registro de calificaciones para postulante {$postulante->registro} - Promedio: {$promedio}, Estado: {$estado}",
                request()->ip(),
                $postulante->id_persona
            );
        });

        return response()->json(['message' => 'Calificaciones guardadas correctamente.']);
    }
}
