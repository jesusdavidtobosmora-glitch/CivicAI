<?php

namespace App\Http\Controllers;

use App\Models\Incidente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * CONTROLADOR del CRUD de incidentes.
 *   index   GET    /incidentes                 listar
 *   create  GET    /incidentes/create          formulario nuevo
 *   store   POST   /incidentes                 guardar nuevo
 *   show    GET    /incidentes/{id}            detalle
 *   edit    GET    /incidentes/{id}/edit       formulario editar
 *   update  PUT    /incidentes/{id}            guardar cambios
 *   destroy DELETE /incidentes/{id}            eliminar
 *   observar POST  /incidentes/{id}/observar   observación del gestor
 * Los permisos están en app/Policies/IncidentePolicy.php
 */
class IncidenteController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        $estado = in_array($request->query('estado'), Incidente::ESTADOS, true) ? $request->query('estado') : null;
        $categoria = in_array($request->query('categoria'), Incidente::CATEGORIAS, true) ? $request->query('categoria') : null;
        $texto = trim((string) $request->query('q'));

        $incidentes = Incidente::with('usuario')
            ->when($u->tieneRol('Ciudadano'), fn ($q) => $q->where('ID_Usuario', $u->ID_Usuario))   // el ciudadano solo ve lo suyo
            ->when($estado, fn ($q) => $q->where('Estado', $estado))
            ->when($categoria, fn ($q) => $q->where('Categoria', $categoria))
            ->when($texto !== '', fn ($q) => $q->where(fn ($w) => $w->where('Descripcion', 'like', "%$texto%")->orWhere('Ubicacion', 'like', "%$texto%")))
            ->orderByDesc('Codigo_Incidente')
            ->get();

        return view('incidentes.index', compact('incidentes', 'estado', 'categoria', 'texto'));
    }

    public function create()
    {
        Gate::authorize('create', Incidente::class);
        $incidente = new Incidente(['Fecha_Incidente' => now()->toDateString(), 'Estado' => 'Activo']);
        return view('incidentes.create', compact('incidente'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Incidente::class);
        $datos = $this->validar($request);

        if (!$request->user()->esGestion()) {
            $datos['Estado'] = 'Activo';       // el ciudadano no elige el estado
        }
        $datos['Estado'] = $datos['Estado'] ?? 'Activo';
        $datos['ID_Usuario'] = $request->user()->ID_Usuario;

        Incidente::create($datos);
        return redirect()->route('incidentes.index')->with('ok', 'Incidente reportado correctamente.');
    }

    public function show(Incidente $incidente)
    {
        Gate::authorize('view', $incidente);
        $incidente->load('usuario', 'observaciones.usuario');
        return view('incidentes.show', compact('incidente'));
    }

    public function edit(Incidente $incidente)
    {
        Gate::authorize('view', $incidente);
        if (Gate::denies('update', $incidente)) {
            return redirect()->route('incidentes.show', $incidente)
                ->with('aviso', 'Este incidente ya está siendo gestionado y no se puede modificar.');
        }
        return view('incidentes.edit', compact('incidente'));
    }

    public function update(Request $request, Incidente $incidente)
    {
        Gate::authorize('update', $incidente);
        $datos = $this->validar($request);

        if (!$request->user()->esGestion() || empty($datos['Estado'])) {
            $datos['Estado'] = $incidente->Estado;   // el ciudadano no cambia el estado
        }

        $incidente->update($datos);
        return redirect()->route('incidentes.show', $incidente)->with('ok', $incidente->codigo . ' actualizado.');
    }

    public function destroy(Incidente $incidente)
    {
        Gate::authorize('delete', $incidente);

        // Primero las tablas que dependen del incidente (ramas), luego el incidente (tronco)
        DB::transaction(function () use ($incidente) {
            foreach (['Detalles_Analizado', 'Detalles_Verificar', 'Detalles_Gestionado'] as $tabla) {
                DB::table($tabla)->where('Codigo_Incidente', $incidente->Codigo_Incidente)->delete();
            }
            $incidente->delete();
        });

        return redirect()->route('incidentes.index')->with('ok', $incidente->codigo . ' eliminado.');
    }

    public function observar(Request $request, Incidente $incidente)
    {
        Gate::authorize('observar', $incidente);
        $datos = $request->validate([
            'Observaciones' => ['required', 'string', 'max:255'],
            'Estado' => ['required', Rule::in(Incidente::ESTADOS)],
        ], Mensajes::reglas(), Mensajes::campos());

        DB::transaction(function () use ($request, $incidente, $datos) {
            // Un gestor tiene una observación por incidente: si ya existe, se actualiza
            DB::table('Detalles_Analizado')->updateOrInsert(
                ['ID_Usuario' => $request->user()->ID_Usuario, 'Codigo_Incidente' => $incidente->Codigo_Incidente],
                ['Observaciones' => $datos['Observaciones'], 'Fecha_Validacion' => now()]
            );
            $incidente->update(['Estado' => $datos['Estado']]);
        });

        return redirect()->route('incidentes.show', $incidente)->with('ok', 'Observación registrada y estado actualizado.');
    }

    // Reglas de validación compartidas por store y update
    private function validar(Request $request): array
    {
        return $request->validate([
            'Fecha_Incidente' => ['required', 'date', 'before_or_equal:today'],
            'Categoria' => ['required', Rule::in(Incidente::CATEGORIAS)],
            'Ubicacion' => ['required', 'string', 'max:255'],
            'Descripcion' => ['required', 'string', 'min:10', 'max:255'],
            'Estado' => ['nullable', Rule::in(Incidente::ESTADOS)],
        ], Mensajes::reglas(), Mensajes::campos());
    }
}
