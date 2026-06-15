<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\BitacoraService;
use Inertia\Inertia;

class UsuarioRolController extends Controller
{
    public function index()
    {
        $grupos = DB::table('rol_grupo')->get();
        $permisos = DB::table('rol_grupo_privilegio')
            ->get()
            ->groupBy('codigo_rol_grupo')
            ->map(function ($items) {
                return $items->pluck('codigo_cu')->values();
            })
            ->toArray();

        return Inertia::render('CU02UsuariosRoles', [
            'grupos' => $grupos,
            'permisos' => $permisos,
        ]);
    }

    public function registrarCuenta(Request $request)
    {
        $validated = $request->validate([
            'rol' => 'required|in:docente,administrativo,coordinador',
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'ci' => 'required|string|max:20|unique:persona,ci',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string|max:10',
            'direccion' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'required|email|max:100|unique:persona,correo_electronico',
            'ciudad' => 'required|string|max:50',
            'colegio' => 'nullable|string|max:100',
            'titulo_bachiller' => 'nullable|string|max:50',
            'especialidad' => 'nullable|string|max:50',
            'area' => 'nullable|string|max:50',
            'maestria' => 'nullable|string|max:50',
            'diplomado' => 'nullable|string|max:50',
            'horario_trabajo' => 'nullable|string|max:100',
            'grupos_asignados' => 'nullable|string',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fin' => 'nullable|date_format:H:i',
            'dias' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $personaId = DB::table('persona')->insertGetId([
                'ci' => $validated['ci'],
                'nombre' => $validated['nombre'],
                'apellido' => $validated['apellido'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'sexo' => $validated['sexo'],
                'direccion' => $validated['direccion'],
                'telefono' => $validated['telefono'],
                'correo_electronico' => $validated['email'],
                'ciudad' => $validated['ciudad'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            switch ($validated['rol']) {
                case 'docente':
                    $codigo = 'DOC' . str_pad($personaId, 3, '0', STR_PAD_LEFT);
                    DB::table('docente')->insert([
                        'codigo' => $codigo,
                        'id_persona' => $personaId,
                        'especialidad' => $validated['especialidad'],
                        'area' => $validated['area'],
                        'maestria' => $validated['maestria'],
                        'diplomado' => $validated['diplomado'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    if ($validated['hora_inicio'] && $validated['hora_fin']) {
                        DB::table('horario')->insert([
                            'codigo_docente' => $codigo,
                            'hora_inicio' => $validated['hora_inicio'],
                            'hora_fin' => $validated['hora_fin'],
                            'dias' => $validated['dias'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    break;

                case 'administrativo':
                    $codigo = 'ADM' . str_pad($personaId, 3, '0', STR_PAD_LEFT);
                    DB::table('administrativo')->insert([
                        'codigo' => $codigo,
                        'id_persona' => $personaId,
                        'horario_trabajo' => $validated['horario_trabajo'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    break;

                case 'coordinador':
                    $codigo = 'COORD' . str_pad($personaId, 3, '0', STR_PAD_LEFT);
                    DB::table('coordinador')->insert([
                        'codigo' => $codigo,
                        'id_persona' => $personaId,
                        'horario_trabajo' => $validated['horario_trabajo'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    break;
            }

            BitacoraService::registrar(
                "Registro de cuenta {$validated['rol']} para {$validated['nombre']} {$validated['apellido']}",
                request()->ip(),
                $personaId
            );
        });

        return back()->with('success', 'Cuenta registrada correctamente');
    }

    public function obtenerPersonas($tipo)
    {
        $tipos = [
            'docente' => 'docente',
            'administrativo' => 'administrativo',
            'coordinador' => 'coordinador',
            'postulante' => 'postulante',
        ];

        if (!isset($tipos[$tipo])) {
            return response()->json(['error' => 'Tipo inválido'], 400);
        }

        $personas = DB::table('persona')
            ->join(strtolower($tipo), 'persona.id', '=', strtolower($tipo) . '.id_persona')
            ->select('persona.*', strtolower($tipo) . '.codigo')
            ->get();

        return response()->json($personas);
    }

    public function actualizarPersona(Request $request, $tipo, $personaId)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'ci' => 'required|string|max:20|unique:persona,ci,' . $personaId,
            'email' => 'required|email|max:100|unique:persona,correo_electronico,' . $personaId,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($validated, $personaId, $tipo) {
            DB::table('persona')->where('id', $personaId)->update([
                'nombre' => $validated['nombre'],
                'apellido' => $validated['apellido'],
                'ci' => $validated['ci'],
                'telefono' => $validated['telefono'],
                'direccion' => $validated['direccion'],
                'ciudad' => $validated['ciudad'],
                'correo_electronico' => $validated['email'],
                'updated_at' => now(),
            ]);

            BitacoraService::registrar(
                "Actualización de persona {$personaId} ({$tipo}): {$validated['nombre']} {$validated['apellido']}",
                request()->ip(),
                $personaId
            );
        });

        return response()->json(['message' => 'Persona actualizada correctamente']);
    }

    public function eliminarPersona($tipo, $personaId)
    {
        DB::transaction(function () use ($tipo, $personaId) {
            DB::table($tipo)->where('id_persona', $personaId)->delete();
            DB::table('persona')->where('id', $personaId)->delete();

            BitacoraService::registrar(
                "Eliminación de persona {$personaId} tipo {$tipo}",
                request()->ip(),
                $personaId
            );
        });

        return back()->with('success', 'Persona eliminada correctamente');
    }

    public function asignarPermisos(Request $request)
    {
        $validated = $request->validate([
            'grupo_rol_id' => 'required|exists:rol_grupo,codigo',
            'cus' => 'required|array',
        ]);

        DB::table('rol_grupo_privilegio')
            ->where('codigo_rol_grupo', $validated['grupo_rol_id'])
            ->delete();

        foreach ($validated['cus'] as $cu) {
            DB::table('rol_grupo_privilegio')->insert([
                'codigo_rol_grupo' => $validated['grupo_rol_id'],
                'codigo_cu' => $cu['codigo'],
                'descripcion_cu' => $cu['descripcion'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        BitacoraService::registrar(
            "Asignación de permisos CU a rol {$validated['grupo_rol_id']}",
            request()->ip()
        );

        return back()->with('success', 'Permisos asignados correctamente');
    }
}
