<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    use HasFactory;

    protected $table = 'bitacora';
    protected $primaryKey = 'codigo';
    public $timestamps = false;

    protected $fillable = [
        'accion',
        'fecha_hora',
        'ip_origen',
        'id_persona',
    ];

    /**
     * Relación con la tabla Persona
     */
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id');
    }
}
