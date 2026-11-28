<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

/**
 * API DE LOGIN (responde siempre JSON).
 *   POST /api/login          {"correo": "...", "clave": "..."}
 *   POST /api/login/google   {"credential": "<token que entrega Google>"}
 * Respuesta: {"ok": true, "mensaje": "...", "redirigir": "..."}  o  {"ok": false, "mensaje": "..."}
 */
class LoginController extends Controller
{
    // ---------- Correo y contraseña ----------
    public function login(Request $request)
    {
        $correo = trim((string) $request->input('correo'));
        $clave = (string) $request->input('clave');

        if ($correo === '' || $clave === '') {
            return $this->error(400, 'Escribe tu correo y tu contraseña.');
        }

        $usuario = Usuario::where('Correo_Usuario', $correo)->first();

        // Hash::check compara la clave escrita con el hash guardado.
        // Si en la base hay una clave vieja sin hash, Laravel lanza un error: se trata como clave incorrecta.
        try {
            $claveCorrecta = $usuario && Hash::check($clave, $usuario->Contrasena);
        } catch (\RuntimeException $e) {
            $claveCorrecta = false;
        }

        if (!$claveCorrecta) {
            return $this->error(401, 'Correo o contraseña incorrectos.');
        }

        return $this->iniciarSesion($request, $usuario);
    }

    // ---------- Cuenta de Google ----------
    public function google(Request $request)
    {
        $clientId = config('services.google.client_id');
        if (!$clientId) {
            return $this->error(500, 'El inicio con Google no está configurado.');
        }

        // Le preguntamos a la API de Google si el token es real y de quién es
        try {
            $resp = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => (string) $request->input('credential'),
            ]);
        } catch (\Throwable $e) {
            return $this->error(502, 'No se pudo contactar a Google. Revisa tu conexión a internet.');
        }

        $g = $resp->json();
        $valido = $resp->successful()
            && ($g['aud'] ?? '') === $clientId                       // el token es para CivicAI
            && ($g['email_verified'] ?? '') === 'true'               // Google confirmó el correo
            && in_array($g['iss'] ?? '', ['accounts.google.com', 'https://accounts.google.com'], true);

        if (!$valido) {
            return $this->error(401, 'No se pudo validar tu cuenta de Google.');
        }

        $usuario = Usuario::where('Correo_Usuario', $g['email'])->first();
        if (!$usuario) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Ese correo de Google no tiene cuenta en CivicAI. Te llevamos al registro.',
                'redirigir' => route('registro', ['correo' => $g['email']]),
            ], 404);
        }

        return $this->iniciarSesion($request, $usuario);
    }

    // ---------- Común a los dos ----------
    private function iniciarSesion(Request $request, Usuario $usuario)
    {
        if ($usuario->Estado !== 'Activo') {
            return $this->error(403, 'Tu cuenta no está activa.');
        }

        Auth::login($usuario);                 // crea la sesión (el "brazalete")
        $request->session()->regenerate();     // nuevo ID de sesión por seguridad

        return response()->json([
            'ok' => true,
            'mensaje' => 'Bienvenido, ' . $usuario->Nombre_Completo . '.',
            'rol' => $usuario->Cargo,
            'redirigir' => route('dashboard'),
        ]);
    }

    private function error(int $codigo, string $mensaje)
    {
        return response()->json(['ok' => false, 'mensaje' => $mensaje], $codigo);
    }
}
