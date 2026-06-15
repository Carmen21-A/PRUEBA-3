<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/postularse', [App\Http\Controllers\PostulacionController::class, 'index'])->name('postulacion.form');
Route::post('/postularse', [App\Http\Controllers\PostulacionController::class, 'store'])->name('postulacion.store');
Route::get('/postularse/exito', [App\Http\Controllers\PostulacionController::class, 'success'])->name('postulacion.success');
Route::get('/postularse/ingresar', [App\Http\Controllers\PostulacionController::class, 'showLogin'])->name('postulacion.login');
Route::post('/postularse/ingresar', [App\Http\Controllers\PostulacionController::class, 'login'])->name('postulacion.login.submit');
Route::get('/postularse/entrada', [App\Http\Controllers\PostulacionController::class, 'dashboard'])->name('postulacion.dashboard');
Route::get('/postularse/logout', [App\Http\Controllers\PostulacionController::class, 'logout'])->name('postulacion.logout');
Route::post('/postularse/actualizar-perfil', [App\Http\Controllers\PostulacionController::class, 'actualizarPerfil'])->name('postulacion.actualizarPerfil');

Route::get('/decano', function () {
    $datos = DB::table('decano')->get();
    return $datos;
});

Route::get('/grupo', function () {
    $datos = DB::table('grupo')->get();
    return $datos;
});

Route::get('/{tabla}', function ($tabla) {
    $allowedTables = [
        'persona', 'rol', 'privilegio', 'facultad', 'horario', 'aula',
        'gestion_academica', 'carrera', 'materia', 'cupo_carrera', 'pago',
        'docente', 'decano', 'coordinador', 'administrativo', 'postulante',
        'grupo', 'rol_grupo', 'inscripcion', 'asistencia', 'pasarela_pago', 'documentos',
        'carga_horaria_docente', 'examen', 'calificacion',
        'configuracion_porcentajes', 'reporte', 'bitacora', 'lote_usuarios',
        'estadistica', 'control_asignacion_carrera',
    ];

    if (!in_array($tabla, $allowedTables, true)) {
        abort(404);
    }

    return DB::table($tabla)->get();
})->where('tabla', '^(persona|rol|privilegio|facultad|horario|aula|gestion_academica|carrera|materia|cupo_carrera|pago|docente|decano|coordinador|administrativo|postulante|grupo|inscripcion|asistencia|pasarela_pago|documentos|carga_horaria_docente|examen|calificacion|configuracion_porcentajes|reporte|bitacora|lote_usuarios|estadistica|control_asignacion_carrera)$');

Route::get('/tablas', function () {
    return [
        'tablas' => [
            'persona', 'rol', 'privilegio', 'facultad', 'horario', 'aula',
            'gestion_academica', 'carrera', 'materia', 'cupo_carrera', 'pago',
            'docente', 'decano', 'coordinador', 'administrativo', 'postulante',
            'grupo', 'inscripcion', 'asistencia', 'pasarela_pago', 'documentos',
            'carga_horaria_docente', 'examen', 'calificacion',
            'configuracion_porcentajes', 'reporte', 'bitacora', 'lote_usuarios',
            'estadistica', 'control_asignacion_carrera',
        ],
    ];
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// CU02 - Gestionar Usuarios y Roles
Route::get('/cu02/usuarios-roles', [App\Http\Controllers\UsuarioRolController::class, 'index'])->name('cu02.index');
Route::post('/cu02/registrar-cuenta', [App\Http\Controllers\UsuarioRolController::class, 'registrarCuenta'])->name('cu02.registrar');
Route::get('/cu02/personas/{tipo}', [App\Http\Controllers\UsuarioRolController::class, 'obtenerPersonas'])->name('cu02.personas');
Route::delete('/cu02/persona/{tipo}/{personaId}', [App\Http\Controllers\UsuarioRolController::class, 'eliminarPersona'])->name('cu02.eliminar');
Route::patch('/cu02/persona/{tipo}/{personaId}', [App\Http\Controllers\UsuarioRolController::class, 'actualizarPersona'])->name('cu02.actualizar');
Route::post('/cu02/asignar-permisos', [App\Http\Controllers\UsuarioRolController::class, 'asignarPermisos'])->name('cu02.permisos');

// CU03 - Gestionar Postulantes
Route::get('/cu03/gestionar-postulantes', [App\Http\Controllers\CU03PostulanteController::class, 'index'])->name('cu03.index');
Route::get('/cu03/postulantes', [App\Http\Controllers\CU03PostulanteController::class, 'getPostulantes'])->name('cu03.postulantes');
Route::post('/cu03/postulantes', [App\Http\Controllers\CU03PostulanteController::class, 'store'])->name('cu03.postulantes.store');
Route::patch('/cu03/postulante/{id}', [App\Http\Controllers\CU03PostulanteController::class, 'update'])->name('cu03.postulante.update');
Route::delete('/cu03/postulante/{id}', [App\Http\Controllers\CU03PostulanteController::class, 'destroy'])->name('cu03.postulante.destroy');

// CU05 - Registrar Calificaciones
Route::get('/cu05/registrar-calificaciones', [App\Http\Controllers\CU05RegistrarCalificacionesController::class, 'index'])->name('cu05.index');
Route::post('/cu05/registrar-calificaciones', [App\Http\Controllers\CU05RegistrarCalificacionesController::class, 'store'])->name('cu05.store');

// CU06 - Calcular Promedio
Route::get('/cu06/calcular-promedio', [App\Http\Controllers\CU06CalcularPromedioController::class, 'index'])->name('cu06.index');

// CU07 - Configurar Cupos
Route::get('/cu07/configurar-cupos', [App\Http\Controllers\CU07ConfigurarCuposController::class, 'index'])->name('cu07.index');
Route::post('/cu07/configurar-cupos', [App\Http\Controllers\CU07ConfigurarCuposController::class, 'store'])->name('cu07.store');
Route::put('/cu07/configurar-cupos/{cupo_codigo}', [App\Http\Controllers\CU07ConfigurarCuposController::class, 'update'])->name('cu07.update');
Route::delete('/cu07/configurar-cupos/{cupo_codigo}', [App\Http\Controllers\CU07ConfigurarCuposController::class, 'destroy'])->name('cu07.destroy');

// CU08 - Asignar Cupos
Route::get('/cu08/asignar-cupos', [App\Http\Controllers\CU08AsignarCuposController::class, 'index'])->name('cu08.index');
Route::post('/cu08/asignar-cupos', [App\Http\Controllers\CU08AsignarCuposController::class, 'assign'])->name('cu08.assign');

// CU09 - Calcular Grupos
Route::get('/cu09/calcular-grupos', [App\Http\Controllers\CU09CalcularGruposController::class, 'index'])->name('cu09.index');
Route::patch('/cu09/grupo/{codigo}', [App\Http\Controllers\CU09CalcularGruposController::class, 'update'])->name('cu09.grupo.update');
Route::patch('/cu09/materia/{codigo}', [App\Http\Controllers\CU09CalcularGruposController::class, 'updateMateria'])->name('cu09.materia.update');
Route::delete('/cu09/grupo/{codigo}', [App\Http\Controllers\CU09CalcularGruposController::class, 'destroy'])->name('cu09.grupo.destroy');

// CU10 - Asignar Postulantes
Route::get('/cu10/asignar-postulantes', [App\Http\Controllers\CU10AsignarPostulantesController::class, 'index'])->name('cu10.index');
Route::post('/cu10/asignar-postulantes', [App\Http\Controllers\CU10AsignarPostulantesController::class, 'assign'])->name('cu10.assign');
Route::patch('/cu10/postulante/{id}', [App\Http\Controllers\CU10AsignarPostulantesController::class, 'updatePostulante'])->name('cu10.postulante.update');
Route::delete('/cu10/postulante/{id}', [App\Http\Controllers\CU10AsignarPostulantesController::class, 'destroyPostulante'])->name('cu10.postulante.destroy');

// CU20 - Auditoría (Solo para Decano)
Route::get('/cu20/auditoria', [App\Http\Controllers\CU20AuditoriaController::class, 'index'])
    ->name('cu20.index')
    ->middleware([\App\Http\Middleware\SessionCheck::class]);
Route::get('/cu20/auditoria/stream', [App\Http\Controllers\CU20AuditoriaController::class, 'stream'])
    ->name('cu20.stream')
    ->middleware([\App\Http\Middleware\SessionCheck::class]);

require __DIR__.'/auth.php';

Route::redirect('/register', '/postularse');
