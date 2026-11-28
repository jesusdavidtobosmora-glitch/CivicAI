<?php
// =====================================================================
// API de registro de CivicAI
// URL:      /CivicAI/api/registro.php
// Recibe:   JSON → {"nombre","apellidos","correo","identificacion","telefono","clave","clave2"}
// Responde: JSON → {"ok": true, "mensaje": "...", "redirigir": "..."}
//               o  {"ok": false, "mensaje": "...", "campo": "nombre del campo con error"}
// Toda la validación se hace aquí, en el servidor.
// =====================================================================
session_start();
require __DIR__ . "/../includes/conexion.php";

header("Content-Type: application/json; charset=utf-8");

function responder(int $codigo, array $datos): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function fallo(string $campo, string $mensaje): void
{
    responder(422, ["ok" => false, "campo" => $campo, "mensaje" => $mensaje]);
}

// Solo acepta JSON por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST" || stripos($_SERVER["CONTENT_TYPE"] ?? "", "application/json") === false) {
    responder(405, ["ok" => false, "mensaje" => "Esta API solo recibe JSON."]);
}

$d = json_decode(file_get_contents("php://input"), true);
if (!is_array($d)) {
    responder(400, ["ok" => false, "mensaje" => "Datos no válidos."]);
}

$nombre   = trim((string) ($d["nombre"] ?? ""));
$apellido = trim((string) ($d["apellidos"] ?? ""));
$correo   = trim((string) ($d["correo"] ?? ""));
$cedula   = trim((string) ($d["identificacion"] ?? ""));
$telefono = trim((string) ($d["telefono"] ?? ""));
$clave    = (string) ($d["clave"] ?? "");
$confirma = (string) ($d["clave2"] ?? "");

// ---------- 1. Validaciones (una por campo, con mensaje claro) ----------
if ($nombre === "" || mb_strlen($nombre) > 120)    fallo("nombre", "Escribe tu nombre.");
if ($apellido === "" || mb_strlen($apellido) > 120) fallo("apellidos", "Escribe tus apellidos.");
if (!filter_var($correo, FILTER_VALIDATE_EMAIL))    fallo("correo", "El correo no es válido.");
if (!ctype_digit($cedula) || strlen($cedula) < 5 || strlen($cedula) > 15)
                                                    fallo("identificacion", "La identificación debe tener solo números (entre 5 y 15).");
if (!preg_match('/^[0-9+]{7,13}$/', $telefono))     fallo("telefono", "El teléfono debe tener entre 7 y 13 números.");
if (strlen($clave) < 8)                             fallo("clave", "La contraseña debe tener al menos 8 caracteres.");
if ($clave !== $confirma)                           fallo("clave2", "Las contraseñas no coinciden.");

// ---------- 2. ¿Ya existe? ----------
$chk = $pdo->prepare("SELECT Correo_Usuario FROM Usuario WHERE Correo_Usuario = ? OR Numero_Identificacion = ? LIMIT 1");
$chk->execute([$correo, $cedula]);
if ($fila = $chk->fetch()) {
    $campo = strcasecmp($fila["Correo_Usuario"], $correo) === 0 ? "correo" : "identificacion";
    fallo($campo, $campo === "correo" ? "Ya existe una cuenta con ese correo." : "Ya existe una cuenta con esa identificación.");
}

// ---------- 3. Guardar (con la contraseña en hash) ----------
$stmt = $pdo->prepare("CALL registrar_usuario(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$stmt->execute([
    $correo, $cedula, password_hash($clave, PASSWORD_DEFAULT), $telefono, $nombre . " " . $apellido,
    "Ciudadano",                                   // el registro público siempre es Ciudadano
    null, null, null, null, null, null, null, null, null, null, null,
    "Activo",
]);
$stmt->closeCursor();

// ---------- 4. Iniciar sesión de una vez ----------
$u = $pdo->prepare("SELECT ID_Usuario, Nombre_Completo, Cargo FROM Usuario WHERE Correo_Usuario = ?");
$u->execute([$correo]);
$u = $u->fetch();

session_regenerate_id(true);
$_SESSION["id_usuario"] = $u["ID_Usuario"];
$_SESSION["nombre"]     = $u["Nombre_Completo"];
$_SESSION["cargo"]      = $u["Cargo"];

responder(201, ["ok" => true, "mensaje" => "Cuenta creada. ¡Bienvenido, " . $u["Nombre_Completo"] . "!",
                "redirigir" => "../../dashboard.php"]);
