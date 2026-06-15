<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use App\Services\BitacoraService;
use Inertia\Inertia;
use Inertia\Response;

class PostulacionController extends Controller
{
    public function index(): Response
    {
        $carreras = DB::table('carrera')
            ->select('codigo', 'nombre_carrera')
            ->orderBy('nombre_carrera')
            ->get();

        return Inertia::render('Postularse', [
            'carreras' => $carreras,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'ci' => 'required|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string|max:10',
            'direccion' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'correo_electronico' => 'required|email|max:100',
            'ciudad' => 'required|string|max:50',
            'colegio_procedencia' => 'required|string|max:100',
            'titulo_bachiller' => 'required|string|max:50',
            'carrera_primera_opcion_id' => 'required|integer|exists:carrera,codigo',
            'carrera_segunda_opcion_id' => 'nullable|integer|exists:carrera,codigo',
            'payment_method' => 'required|in:virtual,physical',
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

            $paymentId = DB::table('pago')->insertGetId([
                'monto' => 150.00,
                'fecha_pago' => now()->toDateString(),
                'comprobante' => 'REC-TEMP',
            ]);

            $comprobantePago = 'REC-' . str_pad($paymentId, 4, '0', STR_PAD_LEFT);
            DB::table('pago')
                ->where('id', $paymentId)
                ->update(['comprobante' => $comprobantePago]);

            $estadoPago = $validated['payment_method'] === 'virtual' ? 'Pagado' : 'Pendiente';
            $codigoPasarela = null;

            if ($validated['payment_method'] === 'virtual') {
                $codigoPasarela = DB::table('pasarela_pago')->insertGetId([
                    'monto' => 150.00,
                    'fecha_pago' => now()->toDateString(),
                    'comprobante' => 'YAPE-QR-' . str_pad($paymentId, 4, '0', STR_PAD_LEFT),
                    'codigo_pago' => $paymentId,
                ]);
            }

            $gestionAcademica = DB::table('gestion_academica')
                ->orderBy('codigo')
                ->value('codigo') ?: 1;

            $inscripcionId = DB::table('inscripcion')->insertGetId([
                'fecha_inscripcion' => now()->toDateString(),
                'estado_pago' => $estadoPago,
                'codigo_gestion_academica' => $gestionAcademica,
                'codigo_pago' => $paymentId,
                'codigo_pasarelaPago' => $codigoPasarela,
            ]);

            $postulanteId = DB::table('postulante')->insertGetId([
                'id_persona' => $personaId,
                'registro' => 'P000',
                'colegio_procedencia' => $validated['colegio_procedencia'],
                'ciudad' => $validated['ciudad'],
                'titulo_bachiller' => $validated['titulo_bachiller'],
                'otros_requisitos' => 'Ninguno',
                'codigo_inscripcion' => $inscripcionId,
                'codigo_grupo' => 1,
                'carrera_primera_opcion_id' => $validated['carrera_primera_opcion_id'],
                'carrera_segunda_opcion_id' => $validated['carrera_segunda_opcion_id'] ?: null,
                'carrera_asignada_id' => null,
                'estado_asignacion' => 'Pendiente',
            ]);

            $registro = 'P' . str_pad($postulanteId, 3, '0', STR_PAD_LEFT);
            DB::table('postulante')
                ->where('id', $postulanteId)
                ->update(['registro' => $registro]);

            BitacoraService::registrar(
                "Creación de postulante {$registro} - {$validated['nombre']} {$validated['apellido']}",
                request()->ip(),
                $personaId
            );
        });

        return Redirect::route('postulacion.success')->with([
            'success' => 'FELICIDADES YA ESTAS INSCRITO EN LOS CURSOS PREUNIVERSITARIOS PARA LA FICCT. TU NUMERO DE REGISTRO ES ' . $registro . ', YA PUEDES INGRESAR USANDO TU NUMERO DE REGISTRO Y TU CI COMO CONTRASEÑA.',
            'registro' => $registro,
            'ci' => $validated['ci'],
        ]);
    }

    public function success(Request $request): Response
    {
        return Inertia::render('PostulacionSuccess', [
            'message' => $request->session()->get('success'),
            'registro' => $request->session()->get('registro'),
            'ci' => $request->session()->get('ci'),
        ]);
    }

    public function showLogin(): Response
    {
        return Inertia::render('PostulacionLogin', [
            'roles' => [
                'postulante' => 'Postulante',
                'docente' => 'Docente',
                'administrativo' => 'Administrativo',
                'coordinador' => 'Coordinador',
                'decano' => 'Decano',
            ],
        ]);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'registro' => 'nullable|required_if:role,postulante|string|max:20',
            'ci' => 'required|string|max:20',
            'password' => 'nullable|required_if:role,docente,administrativo,coordinador,decano|string|max:50',
            'role' => 'required|in:postulante,docente,administrativo,coordinador,decano',
            'new_password' => ['nullable', 'string', 'min:6', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], [
            'new_password.regex' => 'La nueva contraseña debe contener letras y números.',
            'new_password.min' => 'La nueva contraseña debe tener al menos 6 caracteres.',
        ]);

        $persona = DB::table('persona')
            ->where('ci', $validated['ci'])
            ->first();

        if (!$persona) {
            return Redirect::back()->withErrors(['ci' => 'No existe ninguna persona registrada con ese CI.'])->withInput();
        }

        if ($validated['role'] === 'postulante') {
            $found = DB::table('postulante')
                ->where('registro', $validated['registro'])
                ->where('id_persona', $persona->id)
                ->exists();

            if (!$found) {
                return Redirect::back()->withErrors(['registro' => 'No se encontró combinación válida de registro, CI y rol.'])->withInput();
            }

            return Redirect::route('postulacion.dashboard', [
                'registro' => $validated['registro'],
                'role' => $validated['role'],
            ]);
        }

        if (!isset($validated['password']) || $validated['password'] !== $validated['ci']) {
            return Redirect::back()->withErrors(['password' => 'La contraseña es incorrecta. Usa tu CI como contraseña inicial.'])->withInput();
        }

        $registro = null;
        $found = false;

        switch ($validated['role']) {
            case 'docente':
                $docente = DB::table('docente')
                    ->where('codigo', $validated['ci'])
                    ->first();
                if ($docente) {
                    $found = true;
                    $registro = $docente->codigo;
                }
                break;
            case 'administrativo':
                $administrativo = DB::table('administrativo')
                    ->where('id_persona', $persona->id)
                    ->first();
                if ($administrativo) {
                    $found = true;
                    $registro = $administrativo->codigo;
                }
                break;
            case 'coordinador':
                $coordinador = DB::table('coordinador')
                    ->where('id_persona', $persona->id)
                    ->first();
                if ($coordinador) {
                    $found = true;
                    $registro = $coordinador->codigo;
                }
                break;
            case 'decano':
                $decano = DB::table('decano')
                    ->where('id_persona', $persona->id)
                    ->first();
                if ($decano) {
                    $found = true;
                    $registro = $decano->codigo;
                }
                break;
        }

        if (!$found || !$registro) {
            return Redirect::back()->withErrors(['ci' => 'No se encontró ninguna cuenta válida para el rol seleccionado con ese CI.'])->withInput();
        }

        $request->session()->put('persona_id', $persona->id);
        $request->session()->put('role', $validated['role']);
        $request->session()->put('registro', $registro);

        BitacoraService::registrar(
            "Inicio de sesión como {$validated['role']} ({$registro})",
            $request->ip(),
            $persona->id
        );

        return Redirect::route('postulacion.dashboard', [
            'registro' => $registro,
            'role' => $validated['role'],
        ]);
    }

    public function dashboard(Request $request): Response
    {
        $registro = $request->query('registro');
        $role = $request->query('role');

        $data = null;
        $roleLabel = 'Visitante';

        if ($role === 'postulante') {
            $data = DB::table('postulante')
                ->where('registro', $registro)
                ->first();

            if ($data) {
                $data->persona = DB::table('persona')->where('id', $data->id_persona)->first();
                $roleLabel = 'Postulante';
            }
        } elseif ($role === 'docente') {
            $data = DB::table('docente')->where('codigo', $registro)->first();
            $roleLabel = 'Docente';
        } elseif ($role === 'administrativo') {
            $data = DB::table('administrativo')
                ->where('codigo', $registro)
                ->first();
            if ($data) {
                $data->persona = DB::table('persona')->where('id', $data->id_persona)->first();
            }
            $roleLabel = 'Administrativo';
        } elseif ($role === 'coordinador') {
            $data = DB::table('coordinador')
                ->where('codigo', $registro)
                ->first();
            if ($data) {
                $data->persona = DB::table('persona')->where('id', $data->id_persona)->first();
            }
            $roleLabel = 'Coordinador';
        } elseif ($role === 'decano') {
            $data = DB::table('decano')
                ->where('codigo', $registro)
                ->first();
            if ($data) {
                $data->persona = DB::table('persona')->where('id', $data->id_persona)->first();
            }
            $roleLabel = 'Decano';
        }

        if (!$data) {
            return Redirect::route('postulacion.login')->withErrors(['registro' => 'No se encontró la cuenta para el rol seleccionado.']);
        }

        $allowedCus = null;
        if (in_array($roleLabel, ['Docente', 'Administrativo', 'Coordinador', 'Postulante'], true)) {
            $grupo = DB::table('rol_grupo')->where('nombre_grupo', $roleLabel)->first();
            if ($grupo) {
                $allowedCus = DB::table('rol_grupo_privilegio')
                    ->where('codigo_rol_grupo', $grupo->codigo)
                    ->pluck('codigo_cu')
                    ->toArray();
            }
        }

        return Inertia::render('PostulacionDashboard', [
            'role' => $roleLabel,
            'registro' => $registro,
            'data' => $data,
            'allowedCus' => $allowedCus,
        ]);
    }

    public function logout(Request $request)
    {
        $personaId = $request->session()->get('persona_id');

        if ($personaId) {
            BitacoraService::registrar(
                'Cierre de sesión',
                $request->ip(),
                $personaId
            );
        }

        $request->session()->flush();
        return Redirect::to('/postularse/ingresar');
    }

    public function actualizarPerfil(Request $request)
    {
        $personaId = $request->session()->get('persona_id');
        $role = $request->session()->get('role');
        $registro = $request->session()->get('registro');

        if (!$personaId || !$role) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $validated = $request->validate([
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            // postulante
            'colegio_procedencia' => 'nullable|string|max:100',
            // administrativo/coordinador
            'horario_trabajo' => 'nullable|string|max:100',
            // docente fields (not editable here per policy)
            'especialidad' => 'nullable|string|max:50',
            'area' => 'nullable|string|max:50',
            'maestria' => 'nullable|string|max:50',
            'diplomado' => 'nullable|string|max:50',
            // horario fields (not editable through this endpoint)
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fin' => 'nullable|date_format:H:i',
            'dias' => 'nullable|string',
        ]);

        // Define allowed editable fields per role (fields mentioned in the request must remain non-editable)
        $personaAllowed = ['telefono', 'direccion', 'ciudad', 'email'];
        $roleAllowed = [];

        $roleLabel = $role; // role stored in session is like 'postulante' or 'docente'

        switch ($roleLabel) {
            case 'postulante':
                // Cannot edit: nombre, apellido, ci, fecha_nacimiento, titulo_bachiller
                $roleAllowed = array_merge($personaAllowed, ['colegio_procedencia']);
                break;
            case 'administrativo':
            case 'coordinador':
                // Cannot edit: nombre, apellido, ci, fecha_nacimiento, titulo_bachiller, hora_inicio, hora_fin
                $roleAllowed = array_merge($personaAllowed, ['horario_trabajo']);
                break;
            case 'docente':
            case 'decano':
                // Cannot edit: nombre, apellido, ci, fecha_nacimiento, titulo_bachiller, especialidad, area, maestria, diplomado, grupos_asignados, hora_inicio, hora_fin, dias
                $roleAllowed = $personaAllowed;
                break;
            default:
                $roleAllowed = $personaAllowed;
        }

        // Keep only allowed keys from validated
        $payload = array_intersect_key($validated, array_flip($roleAllowed));

        DB::transaction(function () use ($payload, $personaId, $roleLabel, $registro) {
            // update persona contact fields only
            $personaUpdate = [];
            if (isset($payload['telefono'])) $personaUpdate['telefono'] = $payload['telefono'];
            if (isset($payload['direccion'])) $personaUpdate['direccion'] = $payload['direccion'];
            if (isset($payload['ciudad'])) $personaUpdate['ciudad'] = $payload['ciudad'];
            if (isset($payload['email'])) $personaUpdate['correo_electronico'] = $payload['email'];

            if (!empty($personaUpdate)) {
                $personaUpdate['updated_at'] = now();
                DB::table('persona')->where('id', $personaId)->update($personaUpdate);
            }

            // role specific updates (only allowed ones per policy)
            if ($roleLabel === 'postulante') {
                $post = [];
                if (isset($payload['colegio_procedencia'])) $post['colegio_procedencia'] = $payload['colegio_procedencia'];
                if (!empty($post)) {
                    DB::table('postulante')->where('id_persona', $personaId)->update($post);
                }
            }

            if (in_array($roleLabel, ['administrativo', 'coordinador'], true)) {
                $adm = [];
                if (isset($payload['horario_trabajo'])) $adm['horario_trabajo'] = $payload['horario_trabajo'];
                if (!empty($adm)) {
                    $table = $roleLabel === 'administrativo' ? 'administrativo' : 'coordinador';
                    if ($registro) {
                        DB::table($table)->where('codigo', $registro)->update($adm);
                    } else {
                        DB::table($table)->where('id_persona', $personaId)->update($adm);
                    }
                }
            }

            BitacoraService::registrar(
                "Actualización de perfil ({$roleLabel})",
                request()->ip(),
                $personaId
            );
        });

        return response()->json(['message' => 'Perfil actualizado correctamente']);
    }
}
