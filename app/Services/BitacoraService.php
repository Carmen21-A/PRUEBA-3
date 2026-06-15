<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BitacoraService
{
    /**
     * Registrar una acción en la bitácora
     *
     * @param string $accion - Descripción de la acción
     * @param string|null $tablaAfectada - Nombre de la tabla afectada
     * @param int|null $registroId - ID del registro afectado
     * @param string|null $detalles - Detalles adicionales
     * @param int|null $usuarioId - ID del usuario (si no está autenticado)
     */
    public static function registrar($accion, $ipOrigen = null, $usuarioId = null)
    {
        try {
            if ($usuarioId === null) {
                $usuarioId = request()->session()->get('persona_id');
            }

            if ($usuarioId === null) {
                $user = Auth::user();
                $usuarioId = $user ? $user->id : null;
            }

            if ($usuarioId === null) {
                return;
            }

            DB::table('bitacora')->insert([
                'accion' => $accion,
                'fecha_hora' => now(),
                'ip_origen' => $ipOrigen ?? request()->ip(),
                'id_persona' => $usuarioId,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error registrando en bitácora: ' . $e->getMessage());
        }
    }
}
