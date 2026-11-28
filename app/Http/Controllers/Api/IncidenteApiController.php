<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incidente;
use Illuminate\Http\Request;

/**
 * API DE CONSULTA:  GET /api/incidentes   (opcional ?estado=Activo&categoria=Aseo)
 * Devuelve en JSON los incidentes que el usuario puede ver.
 */
class IncidenteApiController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

        $incidentes = Incidente::with('usuario:ID_Usuario,Nombre_Completo')
            ->when($u->tieneRol('Ciudadano'), fn ($q) => $q->where('ID_Usuario', $u->ID_Usuario))
            ->when(in_array($request->query('estado'), Incidente::ESTADOS, true), fn ($q) => $q->where('Estado', $request->query('estado')))
            ->when(in_array($request->query('categoria'), Incidente::CATEGORIAS, true), fn ($q) => $q->where('Categoria', $request->query('categoria')))
            ->orderByDesc('Codigo_Incidente')
            ->get()
            ->map(fn ($i) => [
                'codigo' => $i->codigo,
                'fecha' => $i->Fecha_Incidente,
                'categoria' => $i->Categoria,
                'ubicacion' => $i->Ubicacion,
                'descripcion' => $i->Descripcion,
                'estado' => $i->Estado,
                'reportado_por' => $u->tieneRol('Ciudadano') ? null : optional($i->usuario)->Nombre_Completo,
            ]);

        return response()->json(['ok' => true, 'total' => $incidentes->count(), 'incidentes' => $incidentes]);
    }
}
