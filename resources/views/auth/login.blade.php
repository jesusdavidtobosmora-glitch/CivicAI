{{-- VISTA de login. No envía un formulario clásico: JavaScript le pregunta a la API (/api/login) en JSON. --}}
@extends('layouts.auth')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div id="respuesta" role="alert"></div>

    <form id="formLogin" novalidate>
        <div class="form-floating mb-3">
            <input class="form-control" id="correo" type="email" placeholder="nombre@correo.com" autocomplete="username" required>
            <label for="correo">Correo electrónico</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" id="clave" type="password" placeholder="Contraseña" autocomplete="current-password" required>
            <label for="clave">Contraseña</label>
        </div>
        <div class="d-flex justify-content-end mt-4 mb-0">
            <button class="btn btn-primary" type="submit" id="btnEntrar">Iniciar sesión</button>
        </div>
    </form>

    @if ($googleClientId)
        <div class="text-center text-muted small my-3">o</div>
        <div class="d-flex justify-content-center">
            <div class="g_id_signin" data-type="standard" data-text="signin_with" data-locale="es" data-shape="pill"></div>
        </div>
        <div id="g_id_onload" data-client_id="{{ $googleClientId }}" data-callback="entrarConGoogle" data-auto_prompt="false"></div>
    @endif
@endsection

@section('pie')
    <a href="{{ route('registro') }}">¿No tienes una cuenta? ¡Regístrate!</a>
@endsection

@push('scripts')
    @if ($googleClientId)
        <script src="https://accounts.google.com/gsi/client" async></script>
    @endif
    <script>
        const TOKEN_CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const caja = document.getElementById('respuesta');
        const boton = document.getElementById('btnEntrar');

        function mostrar(tipo, texto) {
            caja.className = 'alert alert-' + tipo;
            caja.textContent = texto;
        }

        // Envía JSON a la API y actúa según su respuesta
        async function llamarApi(url, datos) {
            boton.disabled = true;
            mostrar('info', 'Validando…');
            try {
                const resp = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': TOKEN_CSRF      // Laravel exige este token
                    },
                    body: JSON.stringify(datos)
                });
                if (resp.status === 419) {
                    mostrar('warning', 'La página caducó. Recárgala e inténtalo de nuevo.');
                    return;
                }
                const r = await resp.json();
                if (r.ok) {
                    mostrar('success', r.mensaje);
                    window.location.href = r.redirigir;
                } else {
                    mostrar('danger', r.mensaje);
                    if (r.redirigir) setTimeout(() => window.location.href = r.redirigir, 2500);
                }
            } catch (e) {
                mostrar('danger', 'No se pudo conectar con el servidor.');
            } finally {
                boton.disabled = false;
            }
        }

        // 1) Correo y contraseña
        document.getElementById('formLogin').addEventListener('submit', ev => {
            ev.preventDefault();
            const correo = document.getElementById('correo').value.trim();
            const clave = document.getElementById('clave').value;
            if (!correo || !clave) { mostrar('warning', 'Escribe tu correo y tu contraseña.'); return; }
            llamarApi(@json(route('api.login')), { correo, clave });
        });

        // 2) Google entrega un token; se lo pasamos a nuestra API para que lo valide
        function entrarConGoogle(respuestaGoogle) {
            llamarApi(@json(route('api.login.google')), { credential: respuestaGoogle.credential });
        }
    </script>
@endpush
