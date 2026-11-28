<?php
// La página de login ya no revisa la contraseña: solo muestra el formulario.
// La validación la hace la API (../../api/login.php), que responde en JSON.
session_start();
require __DIR__ . "/../../includes/config.php";

// Si ya tiene sesión, no tiene sentido mostrar el login
if (isset($_SESSION["id_usuario"])) {
    header("Location: ../../dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Iniciar sesión - CivicAI</title>
        <link href="../../assets/css/styles.min.css" rel="stylesheet" />
        <link href="../../assets/css/civicai.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Iniciar sesión</h3></div>
                                    <div class="card-body">
                                        <!-- Aquí aparece la respuesta de la API (error o bienvenida) -->
                                        <div id="mensaje" role="alert"></div>

                                        <form id="formLogin" novalidate>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com" autocomplete="username" required />
                                                <label for="inputEmail">Correo electrónico</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPassword" type="password" placeholder="Contraseña" autocomplete="current-password" required />
                                                <label for="inputPassword">Contraseña</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="password.html">¿Olvidaste tu contraseña?</a>
                                                <button class="btn btn-primary" type="submit" id="btnEntrar">Iniciar sesión</button>
                                            </div>
                                        </form>

                                        <?php if (GOOGLE_CLIENT_ID !== ""): ?>
                                            <div class="text-center text-muted small my-3">o</div>
                                            <div class="d-flex justify-content-center">
                                                <div class="g_id_signin" data-type="standard" data-text="signin_with" data-locale="es" data-shape="pill"></div>
                                            </div>
                                            <div id="g_id_onload" data-client_id="<?= htmlspecialchars(GOOGLE_CLIENT_ID) ?>"
                                                 data-callback="entrarConGoogle" data-auto_prompt="false"></div>
                                            <script src="https://accounts.google.com/gsi/client" async></script>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="register.php">¿No tienes una cuenta? ¡Regístrate!</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; CivicAI 2026</div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <script>
        // ===== Conexión con la API de login =====
        const API = "../../api/login.php";
        const caja = document.getElementById("mensaje");
        const boton = document.getElementById("btnEntrar");

        function mostrar(tipo, texto) {
            caja.className = "alert alert-" + tipo;
            caja.textContent = texto;
        }

        // Envía los datos a la API y actúa según su respuesta
        async function llamarApi(datos) {
            boton.disabled = true;
            mostrar("info", "Validando…");
            try {
                const resp = await fetch(API, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(datos)
                });
                const r = await resp.json();       // la API siempre contesta en JSON
                if (r.ok) {
                    mostrar("success", r.mensaje);
                    window.location.href = r.redirigir;   // ir al panel
                } else {
                    mostrar("danger", r.mensaje);
                    if (r.redirigir) setTimeout(() => window.location.href = r.redirigir, 2500);
                }
            } catch (e) {
                mostrar("danger", "No se pudo conectar con el servidor. Revisa que Apache y MySQL estén encendidos.");
            } finally {
                boton.disabled = false;
            }
        }

        // 1) Correo y contraseña
        document.getElementById("formLogin").addEventListener("submit", ev => {
            ev.preventDefault();   // no recargar la página
            const correo = document.getElementById("inputEmail").value.trim();
            const clave  = document.getElementById("inputPassword").value;
            if (!correo || !clave) { mostrar("warning", "Escribe tu correo y tu contraseña."); return; }
            llamarApi({ correo, clave });
        });

        // 2) Google: Google llama a esta función con un token, y se lo pasamos a nuestra API
        function entrarConGoogle(respuestaGoogle) {
            llamarApi({ google_token: respuestaGoogle.credential });
        }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../../assets/js/scripts.js"></script>
    </body>
</html>
