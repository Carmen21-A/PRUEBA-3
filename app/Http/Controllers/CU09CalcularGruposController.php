<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class CU09CalcularGruposController extends Controller
{
    public function index()
    {
        $totalInscritos = DB::table('postulante')->count();
        $gruposHabilitados = $totalInscritos === 0 ? 0 : (int) ceil($totalInscritos / 70);
        $gruposExistentes = DB::table('grupo')->count();
        $hasMateriaColumns = Schema::hasColumn('materia', 'grupos_existentes') && Schema::hasColumn('materia', 'grupos_necesarios');

        $materias = DB::table('materia')
            ->leftJoin('grupo', 'materia.codigo', '=', 'grupo.codigo_materia')
            ->leftJoin('postulante', 'grupo.codigo', '=', 'postulante.codigo_grupo')
            ->groupBy('materia.codigo', 'materia.sigla', 'materia.nombre_materia');

        if ($hasMateriaColumns) {
            $materias = $materias
                ->groupBy('materia.grupos_existentes', 'materia.grupos_necesarios')
                ->select('materia.codigo', 'materia.sigla', 'materia.nombre_materia', 'materia.grupos_existentes', 'materia.grupos_necesarios');
        } else {
            $materias = $materias
                ->select('materia.codigo', 'materia.sigla', 'materia.nombre_materia');
        }

        $materias = $materias
            ->selectRaw('COUNT(postulante.id) as inscritos');

        if ($hasMateriaColumns) {
            $materias = $materias
                ->selectRaw('COALESCE(materia.grupos_existentes, COUNT(DISTINCT grupo.codigo)) as grupos_existentes')
                ->selectRaw('COALESCE(materia.grupos_necesarios, CEIL(COUNT(postulante.id) / 70)) as grupos_necesarios');
        } else {
            $materias = $materias
                ->selectRaw('COUNT(DISTINCT grupo.codigo) as grupos_existentes')
                ->selectRaw('CEIL(COUNT(postulante.id) / 70) as grupos_necesarios');
        }

        $materias = $materias->get();

        $grupos = DB::table('grupo')
            ->join('materia', 'grupo.codigo_materia', '=', 'materia.codigo')
            ->leftJoin('postulante', 'grupo.codigo', '=', 'postulante.codigo_grupo')
            ->groupBy('grupo.codigo', 'grupo.nombre_grupo', 'grupo.capacidad_maxima', 'materia.sigla', 'materia.nombre_materia')
            ->select('grupo.codigo', 'grupo.nombre_grupo', 'grupo.capacidad_maxima')
            ->selectRaw('materia.sigla AS sigla_materia')
            ->selectRaw('materia.nombre_materia AS nombre_materia')
            ->selectRaw('COUNT(postulante.id) AS inscritos')
            ->get();

        return Inertia::render('CU09CalcularGrupos', [
            'totalInscritos' => $totalInscritos,
            'gruposHabilitados' => $gruposHabilitados,
            'gruposExistentes' => $gruposExistentes,
            'maxPorGrupo' => 70,
            'materias' => $materias,
            'grupos' => $grupos,
        ]);
    }

    public function update(Request $request, $codigo)
    {
        $data = $request->validate([
            'nombre_grupo' => 'required|string|max:50',
            'capacidad_maxima' => 'required|integer|min:1',
        ]);

        $updated = DB::table('grupo')->where('codigo', $codigo)->update($data);

        if (!$updated) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        return response()->json(['message' => 'Grupo actualizado correctamente']);
    }

    public function updateMateria(Request $request, $codigo)
    {
        if (!Schema::hasColumn('materia', 'grupos_existentes') || !Schema::hasColumn('materia', 'grupos_necesarios')) {
            return response()->json(['message' => 'La columna de grupos no existe en materia. Aplica las migraciones pendientes.'], 500);
        }

        $data = $request->validate([
            'grupos_existentes' => 'required|integer|min:0',
            'grupos_necesarios' => 'required|integer|min:0',
        ]);

        $updated = DB::table('materia')->where('codigo', $codigo)->update($data);

        if (!$updated) {
            return response()->json(['message' => 'Materia no encontrada'], 404);
        }

        return response()->json(['message' => 'Valores de materia actualizados correctamente']);
    }

    public function destroy($codigo)
    {
        $deleted = DB::table('grupo')->where('codigo', $codigo)->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        return response()->json(['message' => 'Grupo eliminado correctamente']);
    }
}
