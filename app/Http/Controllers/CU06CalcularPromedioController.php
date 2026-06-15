<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CU06CalcularPromedioController extends Controller
{
    public function index()
    {
        $calificaciones = DB::table('calificacion')
            ->join('postulante', 'calificacion.registro_postulante', '=', 'postulante.id')
            ->join('persona', 'postulante.id_persona', '=', 'persona.id')
            ->join('grupo', 'postulante.codigo_grupo', '=', 'grupo.codigo')
            ->join('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->select(
                'calificacion.id',
                'calificacion.nota1',
                'calificacion.nota2',
                'calificacion.nota3',
                'calificacion.promedio',
                'calificacion.estado',
                'postulante.registro',
                'persona.nombre',
                'persona.apellido',
                'materia.nombre_materia',
                'grupo.nombre_grupo'
            )
            ->orderBy('calificacion.estado', 'desc')
            ->orderBy('calificacion.promedio', 'desc')
            ->get();

        $estadisticas = [
            'total_calificados' => $calificaciones->count(),
            'total_aprobados' => $calificaciones->where('estado', 'APROBADO')->count(),
            'total_reprobados' => $calificaciones->where('estado', 'REPROBADO')->count(),
            'promedio_general' => $calificaciones->avg('promedio'),
        ];

        return Inertia::render('CU06CalcularPromedio', [
            'calificaciones' => $calificaciones,
            'estadisticas' => $estadisticas,
        ]);
    }
}
