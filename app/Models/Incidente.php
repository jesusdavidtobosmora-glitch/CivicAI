<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * MODELO Incidente → tabla "Incidente".
 */
class Incidente extends Model
{
    public const CATEGORIAS = ['Infraestructura', 'Alumbrado', 'Aseo', 'Movilidad'];
    public const ESTADOS = ['Activo', 'En Progreso', 'Pausa', 'Cerrado'];

    protected $table = 'Incidente';
    protected $primaryKey = 'Codigo_Incidente';
    public $timestamps = false;

    protected $fillable = ['Fecha_Incidente', 'Descripcion', 'Ubicacion', 'Estado', 'Categoria', 'ID_Usuario'];

    // Relación: el incidente pertenece al usuario que lo reportó
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'ID_Usuario', 'ID_Usuario');
    }

    // Relación: observaciones de los gestores (tabla Detalles_Analizado)
    public function observaciones()
    {
        return $this->hasMany(DetalleAnalizado::class, 'Codigo_Incidente', 'Codigo_Incidente')
            ->orderByDesc('Fecha_Validacion');
    }

    // $incidente->codigo  →  "INC-0007"
    public function getCodigoAttribute(): string
    {
        return 'INC-' . str_pad($this->Codigo_Incidente, 4, '0', STR_PAD_LEFT);
    }

    // $incidente->color_estado  →  clase de Bootstrap para la etiqueta
    public function getColorEstadoAttribute(): string
    {
        return [
            'Activo' => 'danger',
            'En Progreso' => 'warning text-dark',
            'Pausa' => 'secondary',
            'Cerrado' => 'success',
        ][$this->Estado] ?? 'secondary';
    }
}
