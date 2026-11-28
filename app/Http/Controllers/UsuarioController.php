<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * CONTROLADOR del CRUD de usuarios (solo Administrador: lo exige la ruta en web.php).
 * Aquí se asignan los roles.
 */
class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $rol = in_array($request->query('cargo'), Usuario::ROLES, true) ? $request->query('cargo') : null;
        $texto = trim((string) $request->query('q'));

        $usuarios = Usuario::withCount('incidentes')
            ->when($rol, fn ($q) => $q->where('Cargo', $rol))
            ->when($texto !== '', fn ($q) => $q->where(fn ($w) => $w->where('Nombre_Completo', 'like', "%$texto%")->orWhere('Correo_Usuario', 'like', "%$texto%")))
            ->orderByDesc('ID_Usuario')
            ->get();

        return view('usuarios.index', compact('usuarios', 'rol', 'texto'));
    }

    public function create()
    {
        return view('usuarios.create', ['usuario' => new Usuario(['Cargo' => 'Ciudadano', 'Estado' => 'Activo'])]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request, null);
        $datos['Contrasena'] = Hash::make($request->input('clave'));
        $datos['Fecha_Contratacion'] = $datos['Cargo'] === 'Ciudadano' ? null : now()->toDateString();

        Usuario::create($datos);
        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado con el rol ' . $datos['Cargo'] . '.');
    }

    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $datos = $this->validar($request, $usuario);

        // El administrador no puede quitarse su propio rol ni desactivarse (se quedaría sin acceso)
        if ((int) $usuario->ID_Usuario === (int) $request->user()->ID_Usuario) {
            $datos['Cargo'] = $usuario->Cargo;
            $datos['Estado'] = 'Activo';
        }
        if ($request->filled('clave')) {
            $datos['Contrasena'] = Hash::make($request->input('clave'));
        }

        $usuario->update($datos);
        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    public function destroy(Request $request, Usuario $usuario)
    {
        if ((int) $usuario->ID_Usuario === (int) $request->user()->ID_Usuario) {
            return back()->with('aviso', 'No puedes eliminar tu propia cuenta.');
        }

        $tieneHistorial = $usuario->incidentes()->exists()
            || DB::table('Detalles_Analizado')->where('ID_Usuario', $usuario->ID_Usuario)->exists();

        if ($tieneHistorial) {
            // No se borra para no perder sus reportes: se desactiva
            $usuario->update(['Estado' => 'Inactivo']);
            return redirect()->route('usuarios.index')
                ->with('aviso', 'El usuario tiene reportes u observaciones, así que se marcó como Inactivo en lugar de eliminarlo.');
        }

        $usuario->delete();
        return redirect()->route('usuarios.index')->with('ok', 'Usuario eliminado.');
    }

    private function validar(Request $request, ?Usuario $usuario): array
    {
        $id = $usuario ? $usuario->ID_Usuario : null;

        $datos = $request->validate([
            'Nombre_Completo' => ['required', 'string', 'max:255'],
            'Correo_Usuario' => ['required', 'email', 'max:255', Rule::unique('Usuario', 'Correo_Usuario')->ignore($id, 'ID_Usuario')],
            'Numero_Identificacion' => ['required', 'digits_between:5,15', Rule::unique('Usuario', 'Numero_Identificacion')->ignore($id, 'ID_Usuario')],
            'Telefono' => ['required', 'regex:/^[0-9+]{7,13}$/'],
            'Cargo' => ['required', Rule::in(Usuario::ROLES)],
            'Estado' => ['required', Rule::in(Usuario::ESTADOS)],
            'Dependencia' => ['nullable', Rule::in(Usuario::DEPENDENCIAS)],
            'Modalidad' => ['nullable', Rule::in(Usuario::MODALIDADES)],
            'clave' => [$usuario ? 'nullable' : 'required', 'string', 'min:8'],
        ], Mensajes::reglas(), Mensajes::campos());

        unset($datos['clave']);
        if ($datos['Cargo'] === 'Ciudadano') {   // un ciudadano no pertenece a una dependencia interna
            $datos['Dependencia'] = null;
            $datos['Modalidad'] = null;
        }
        return $datos;
    }
}
