<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use App\Services\BitacoraService;
use Inertia\Inertia;
use Inertia\Response;

class CU03PostulanteController extends Controller
{
    public function index(): Response
    {
        $carreras = DB::table('carrera')
            ->select('codigo', 'nombre_carrera')
            ->orderBy('nombre_carrera')
            ->get();

        return Inertia::render('CU03GestionarPostulantes', [
            'carreras' => $carreras,
        ]);
    }

    public function getPostulantes()
    {
        $postulantes = DB::table('postulante')
            ->join('persona', 'postulante.id_persona', '=', 'persona.id')
            ->leftJoin('carrera as cp', 'postulante.carrera_primera_opcion_id', '=', 'cp.codigo')
            ->leftJoin('carrera as cs', 'postulante.carrera_segunda_opcion_id', '=', 'cs.codigo')
            ->select(
                'postulante.id',
                'postulante.registro',
                'postulante.colegio_procedencia',
                'postulante.titulo_bachiller',
                'postulante.estado_asignacion',
                'postulante.carrera_primera_opcion_id',
                'postulante.carrera_segunda_opcion_id',
                'postulante.id_persona',
                'persona.ci',
                'persona.nombre',
                'persona.apellido',
                'persona.direccion',
                'persona.telefono',
                'persona.correo_electronico',
                'persona.ciudad',
                'persona.fecha_nacimiento',
                'persona.sexo',
                'cp.nombre_carrera as primera_opcion',
                'cs.nombre_carrera as segunda_opcion'
            )
            ->where('postulante.estado_asignacion', '<>', 'Eliminado')
            ->orderBy('postulante.id', 'desc')
            ->get();

        return response()->json($postulantes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ci' => 'required|string|max:20|unique:persona,ci',
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|in:M,F',
            'direccion' => 'required|string|max:100',
            'telefono' => 'nullable|digits_between:7,10',
            'correo_electronico' => 'required|email|max:100',
            'ciudad' => 'required|string|max:50',
            'colegio_procedencia' => 'required|string|max:100',
            'titulo_bachiller' => 'required|string|max:50',
            'carrera_primera_opcion_id' => 'required|integer|exists:carrera,codigo',
            'carrera_segunda_opcion_id' => 'nullable|integer|exists:carrera,codigo',
        ]);

        $registro = null;

        DB::transaction(function () use ($validated, &$registro) {
            $personaId = DB::table('persona')->insertGetId([
                'ci' => $validated['ci'],
                'nombre' => $validated['nombre'],
                'apellido' => $validated['apellido'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'sexo' => $validated['sexo'],
                'direccion' => $validated['direccion'],
                'telefono' => $validated['telefono'] ?? null,
                'correo_electronico' => $validated['correo_electronico'],
                'ciudad' => $validated['ciudad'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $inscripcionId = DB::table('inscripcion')->insertGetId([
                'fecha_inscripcion' => now()->toDateString(),
                'estado_pago' => 'Pendiente',
                'codigo_gestion_academica' => DB::table('gestion_academica')->orderBy('codigo')->value('codigo') ?: 1,
                'codigo_pago' => null,
                'codigo_pasarelaPago' => null,
            ]);

            $postulanteId = DB::table('postulante')->insertGetId([
                'id_persona' => $personaId,
                'registro' => 'P000',
                'colegio_procedencia' => $validated['colegio_procedencia'],
                'ciudad' => $validated['ciudad'],
                'titulo_bachiller' => $validated['titulo_bachiller'],
                'otros_requisitos' => 'Ninguno',
                'codigo_inscripcion' => $inscripcionId,
                'codigo_grupo' => null,
                'carrera_primera_opcion_id' => $validated['carrera_primera_opcion_id'],
                'carrera_segunda_opcion_id' => $validated['carrera_segunda_opcion_id'] ?? null,
                'carrera_asignada_id' => null,
                'estado_asignacion' => 'Pendiente',
            ]);

            $registro = 'P' . str_pad($postulanteId, 3, '0', STR_PAD_LEFT);
            DB::table('postulante')
                ->where('id', $postulanteId)
                ->update(['registro' => $registro]);

            BitacoraService::registrar(
                "Registro de postulante {$registro}",
                request()->ip(),
                $personaId
            );
        });

        return response()->json([
            'message' => 'Postulante registrado correctamente.',
            'registro' => $registro,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $postulante = DB::table('postulante')->where('id', $id)->first();

        if (!$postulante) {
            return response()->json(['message' => 'Postulante no encontrado.'], 404);
        }

        $validated = $request->validate([
            'direccion' => 'required|string|max:100',
            'telefono' => 'nullable|digits_between:7,10',
            'correo_electronico' => 'required|email|max:100',
            'ciudad' => 'required|string|max:50',
            'colegio_procedencia' => 'required|string|max:100',
            'titulo_bachiller' => 'required|string|max:50',
            'carrera_primera_opcion_id' => 'required|integer|exists:carrera,codigo',
            'carrera_segunda_opcion_id' => 'nullable|integer|exists:carrera,codigo',
        ]);

        DB::transaction(function () use ($validated, $postulante) {
            DB::table('persona')
                ->where('id', $postulante->id_persona)
                ->update([
                    'direccion' => $validated['direccion'],
                    'telefono' => $validated['telefono'] ?? null,
                    'correo_electronico' => $validated['correo_electronico'],
                    'ciudad' => $validated['ciudad'],
                    'updated_at' => now(),
                ]);

            DB::table('postulante')
                ->where('id', $postulante->id)
                ->update([
                    'colegio_procedencia' => $validated['colegio_procedencia'],
                    'titulo_bachiller' => $validated['titulo_bachiller'],
                    'carrera_primera_opcion_id' => $validated['carrera_primera_opcion_id'],
                    'carrera_segunda_opcion_id' => $validated['carrera_segunda_opcion_id'] ?? null,
                ]);

            BitacoraService::registrar(
                "Actualización de postulante {$postulante->registro}",
                request()->ip(),
                $postulante->id_persona
            );
        });

        return response()->json(['message' => 'Postulante actualizado correctamente.']);
    }

    public function destroy($id)
    {
        $postulante = DB::table('postulante')->where('id', $id)->first();

        if (!$postulante) {
            return response()->json(['message' => 'Postulante no encontrado.'], 404);
        }

        DB::table('postulante')
            ->where('id', $id)
            ->update(['estado_asignacion' => 'Eliminado']);

        BitacoraService::registrar(
            "Eliminación de postulante {$postulante->registro}",
            request()->ip(),
            $postulante->id_persona
        );

        return response()->json(['message' => 'Postulante marcado como eliminado.']);
    }
}
