<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * MODELO DetalleAnalizado → tabla "Detalles_Analizado" (observaciones del gestor).
 * Su llave primaria es doble (ID_Usuario + Codigo_Incidente), por eso se guarda
 * con DB::table()->updateOrInsert() en el controlador y este modelo se usa para leer.
 */
class DetalleAnalizado extends Model
{
    protected $table = 'Detalles_Analizado';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['ID_Usuario', 'Codigo_Incidente', 'Observaciones', 'Fecha_Validacion'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'ID_Usuario', 'ID_Usuario');
    }
}
