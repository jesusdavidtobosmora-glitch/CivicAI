<?php
// La página de registro solo muestra el formulario.
// La validación y el guardado los hace la API (../../api/registro.php), que responde en JSON.
session_start();
require __DIR__ . "/../../includes/config.php";

if (isset($_SESSION["id_usuario"])) {
    header("Location: ../../dashboard.php");
    exit;
}
// Si viene desde "Iniciar sesión con Google", el correo llega ya escrito
$correo = $_GET["correo"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Crear cuenta - CivicAI</title>
        <link href="../../assets/css/styles.min.css" rel="stylesheet" />
        <link href="../../assets/css/civicai.css" rel="stylesheet" />
        <style>.is-invalid{border-color:#dc3545 !important}</style>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Crear cuenta</h3></div>
                                    <div class="card-body">
                                        <div id="mensaje" role="alert"></div>
                                        <form id="formRegistro" novalidate>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="nombre" type="text" placeholder="Nombre" autocomplete="given-name" required />
                                                        <label for="nombre">Nombre</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" id="apellidos" type="text" placeholder="Apellidos" autocomplete="family-name" required />
                                                        <label for="apellidos">Apellidos</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="correo" type="email" placeholder="nombre@correo.com" autocomplete="email" value="<?= htmlspecialchars($correo) ?>" required />
                                                <label for="correo">Correo electrónico</label>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="identificacion" type="text" inputmode="numeric" placeholder="Identificación" required />
                                                        <label for="identificacion">Número de identificación</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" id="telefono" type="tel" placeholder="Teléfono" autocomplete="tel" required />
                                                        <label for="telefono">Teléfono</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="clave" type="password" placeholder="Contraseña" minlength="8" autocomplete="new-password" required />
                                                        <label for="clave">Contraseña (mín. 8)</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" id="clave2" type="password" placeholder="Confirmar" minlength="8" autocomplete="new-password" required />
                                                        <label for="clave2">Confirmar contraseña</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-4 mb-0">
                                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" id="btnRegistrar">Crear cuenta</button></div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="login.php">¿Ya tienes una cuenta? Inicia sesión</a></div>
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
                        <div class="small text-muted">Copyright &copy; CivicAI 2026</div>
                    </div>
                </footer>
            </div>
        </div>

        <script>
        // ===== Conexión con la API de registro =====
        const campos = ["nombre", "apellidos", "correo", "identificacion", "telefono", "clave", "clave2"];
        const caja = document.getElementById("mensaje");
        const boton = document.getElementById("btnRegistrar");

        function mostrar(tipo, texto) {
            caja.className = "alert alert-" + tipo;
            caja.textContent = texto;
        }

        document.getElementById("formRegistro").addEventListener("submit", async ev => {
            ev.preventDefault();   // no recargar: los datos van a la API
            campos.forEach(c => document.getElementById(c).classList.remove("is-invalid"));

            const datos = {};
            campos.forEach(c => datos[c] = document.getElementById(c).value);

            boton.disabled = true;
            mostrar("info", "Validando…");
            try {
                const resp = await fetch("../../api/registro.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(datos)
                });
                const r = await resp.json();
                if (r.ok) {
                    mostrar("success", r.mensaje);
                    window.location.href = r.redirigir;
                } else {
                    mostrar("danger", r.mensaje);
                    if (r.campo) {                       // marca en rojo el campo con error
                        const input = document.getElementById(r.campo);
                        input.classList.add("is-invalid");
                        input.focus();
                    }
                }
            } catch (e) {
                mostrar("danger", "No se pudo conectar con el servidor. Revisa que Apache y MySQL estén encendidos.");
            } finally {
                boton.disabled = false;
            }
        });
        </script>
    </body>
</html>
