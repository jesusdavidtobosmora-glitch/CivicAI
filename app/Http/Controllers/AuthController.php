<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * CONTROLADOR de acceso: mostrar login, registro y cerrar sesión.
 * (La validación del login la hace la API: Api\LoginController)
 */
class AuthController extends Controller
{
    public function mostrarLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login', ['googleClientId' => config('services.google.client_id')]);
    }

    public function mostrarRegistro(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        // Si viene desde "Iniciar sesión con Google", el correo llega ya escrito
        return view('auth.registro', ['correo' => $request->query('correo', '')]);
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('Usuario', 'Correo_Usuario')],
            'identificacion' => ['required', 'digits_between:5,15', Rule::unique('Usuario', 'Numero_Identificacion')],
            'telefono' => ['required', 'regex:/^[0-9+]{7,13}$/'],
            'clave' => ['required', 'string', 'min:8', 'confirmed'],   // "confirmed" exige el campo clave_confirmation
        ], Mensajes::reglas(), Mensajes::campos());

        Usuario::create([
            'Correo_Usuario' => $datos['correo'],
            'Numero_Identificacion' => $datos['identificacion'],
            'Contrasena' => Hash::make($datos['clave']),   // se guarda el hash, nunca la clave
            'Telefono' => $datos['telefono'],
            'Nombre_Completo' => $datos['nombre'] . ' ' . $datos['apellidos'],
            'Cargo' => 'Ciudadano',                        // el registro público siempre es Ciudadano
            'Estado' => 'Activo',
        ]);

        return redirect()->route('login')->with('ok', 'Cuenta creada. Ya puedes iniciar sesión.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('ok', 'Cerraste sesión.');
    }
}
