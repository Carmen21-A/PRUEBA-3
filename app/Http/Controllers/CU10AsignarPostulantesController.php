<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CU10AsignarPostulantesController extends Controller
{
    public function index()
    {
        $groups = DB::table('grupo')
            ->join('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->leftJoin('postulante', 'grupo.codigo', '=', 'postulante.codigo_grupo')
            ->groupBy('grupo.codigo', 'grupo.nombre_grupo', 'grupo.capacidad_maxima', 'materia.sigla', 'materia.nombre_materia')
            ->select('grupo.codigo', 'grupo.nombre_grupo', 'grupo.capacidad_maxima', 'materia.sigla as materia_sigla', 'materia.nombre_materia')
            ->selectRaw('COUNT(postulante.id) as inscritos')
            ->selectRaw('GREATEST(grupo.capacidad_maxima - COUNT(postulante.id), 0) as cupo_disponible')
            ->orderBy('grupo.codigo')
            ->get();

        $postulantes = DB::table('postulante')
            ->leftJoin('grupo', 'postulante.codigo_grupo', '=', 'grupo.codigo')
            ->leftJoin('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->select('postulante.id', 'postulante.registro', 'postulante.codigo_grupo')
            ->selectRaw('grupo.nombre_grupo as grupo_nombre')
            ->selectRaw('materia.sigla as materia_sigla')
            ->selectRaw('materia.nombre_materia as materia_nombre')
            ->selectRaw('grupo.capacidad_maxima as capacidad_maxima')
            ->orderBy('postulante.id')
            ->get();

        // read assignment results from session (if any)
        $results = session('cu10_results', null);

        return view('cu10', [
            'groups' => $groups,
            'postulantes' => $postulantes,
            'results' => $results,
        ]);
    }

    public function assign(Request $request)
    {
        $data = $request->validate([
            'criterio' => 'required|in:registro_asc,fecha_inscripcion_asc',
        ]);

        $groups = DB::table('grupo')
            ->orderBy('codigo')
            ->get()
            ->map(function ($group) {
                return [
                    'codigo' => $group->codigo,
                    'nombre_grupo' => $group->nombre_grupo,
                    'capacidad_maxima' => $group->capacidad_maxima,
                    'inscritos' => 0,
                ];
            })
            ->toArray();

        if (empty($groups)) {
            return response()->json(['message' => 'No hay grupos disponibles para asignar.'], 422);
        }

        $postulantesQuery = DB::table('postulante')
            ->leftJoin('calificacion', 'postulante.id', '=', 'calificacion.registro_postulante')
            ->leftJoin('inscripcion', 'postulante.codigo_inscripcion', '=', 'inscripcion.id')
            ->select('postulante.id', 'postulante.registro')
            ->selectRaw('COALESCE(calificacion.promedio, 0) as promedio')
            ->selectRaw('inscripcion.fecha_inscripcion as fecha_inscripcion')
            ->groupBy('postulante.id', 'postulante.registro', 'calificacion.promedio', 'inscripcion.fecha_inscripcion');

        if ($data['criterio'] === 'registro_asc') {
            $postulantesQuery->orderBy('postulante.registro');
        } else {
            $postulantesQuery->orderByRaw("COALESCE(inscripcion.fecha_inscripcion, '9999-12-31') ASC");
        }

        $postulantes = $postulantesQuery->get();
        $assignedCount = 0;
        $details = [];

        DB::transaction(function () use ($postulantes, &$groups, &$assignedCount, &$details) {
            DB::table('postulante')->update(['codigo_grupo' => null]);

            foreach ($postulantes as $postulante) {
                usort($groups, function ($a, $b) {
                    if ($a['inscritos'] === $b['inscritos']) {
                        return $a['codigo'] <=> $b['codigo'];
                    }
                    return $a['inscritos'] <=> $b['inscritos'];
                });

                $groupIndex = null;
                foreach ($groups as $index => $group) {
                    if ($group['inscritos'] < $group['capacidad_maxima']) {
                        $groupIndex = $index;
                        break;
                    }
                }

                if ($groupIndex === null) {
                    $details[] = [
                        'registro' => $postulante->registro,
                        'resultado' => 'Sin grupo disponible',
                    ];
                    continue;
                }

                $group = $groups[$groupIndex];
                DB::table('postulante')
                    ->where('id', $postulante->id)
                    ->update(['codigo_grupo' => $group['codigo']]);

                $groups[$groupIndex]['inscritos']++;
                $assignedCount++;

                $details[] = [
                    'registro' => $postulante->registro,
                    'resultado' => $group['nombre_grupo'],
                ];
            }
        });

        $updatedGroups = DB::table('grupo')
            ->join('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->leftJoin('postulante', 'grupo.codigo', '=', 'postulante.codigo_grupo')
            ->groupBy('grupo.codigo', 'grupo.nombre_grupo', 'grupo.capacidad_maxima', 'materia.sigla', 'materia.nombre_materia')
            ->select('grupo.codigo', 'grupo.nombre_grupo', 'grupo.capacidad_maxima', 'materia.sigla as materia_sigla', 'materia.nombre_materia')
            ->selectRaw('COUNT(postulante.id) as inscritos')
            ->selectRaw('GREATEST(grupo.capacidad_maxima - COUNT(postulante.id), 0) as cupo_disponible')
            ->orderBy('grupo.codigo')
            ->get();
        $summary = [
            'total_postulantes' => count($postulantes),
            'asignados' => $assignedCount,
            'sin_grupo' => count($postulantes) - $assignedCount,
        ];

        // If AJAX/JSON requested, return JSON. Otherwise redirect back with session results.
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Asignación de postulantes a grupos completada.',
                'summary' => $summary,
                'groups' => $updatedGroups,
                'details' => $details,
            ]);
        }

        // store results in session and redirect back to index view
        $results = [
            'message' => 'Asignación de postulantes a grupos completada.',
            'summary' => $summary,
            'groups' => $updatedGroups,
            'details' => $details,
        ];

        return redirect()->route('cu10.index')->with('cu10_results', $results)->with('message', 'Asignación completada.');
    }

    public function updatePostulante(Request $request, $id)
    {
        $data = $request->validate([
            'codigo_grupo' => 'nullable|integer|exists:grupo,codigo',
        ]);

        $postulante = DB::table('postulante')->where('id', $id)->first();

        if (!$postulante) {
            return response()->json(['message' => 'Postulante no encontrado.'], 404);
        }

        if ($data['codigo_grupo']) {
            $targetGroup = DB::table('grupo')->where('codigo', $data['codigo_grupo'])->first();
            $assignedCount = DB::table('postulante')->where('codigo_grupo', $targetGroup->codigo)->count();

            if ($assignedCount >= $targetGroup->capacidad_maxima) {
                return response()->json(['message' => 'El grupo seleccionado ya está lleno.'], 422);
            }
        }

        DB::table('postulante')->where('id', $id)->update(['codigo_grupo' => $data['codigo_grupo']]);

        return response()->json(['message' => 'Asignación actualizada correctamente.']);
    }

    public function destroyPostulante($id)
    {
        $postulante = DB::table('postulante')->where('id', $id)->first();

        if (!$postulante) {
            return response()->json(['message' => 'Postulante no encontrado.'], 404);
        }

        DB::table('postulante')->where('id', $id)->update(['codigo_grupo' => null]);

        return response()->json(['message' => 'Asignación eliminada correctamente.']);
    }
}
