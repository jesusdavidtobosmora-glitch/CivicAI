<?php
// =====================================================================
// API de inicio de sesión de CivicAI
// URL:      /CivicAI/api/login.php
// Recibe:   JSON  →  {"correo": "...", "clave": "..."}      (correo y contraseña)
//                o  {"google_token": "..."}                  (cuenta de Google)
// Responde: JSON  →  {"ok": true,  "mensaje": "...", "redirigir": "..."}
//                o  {"ok": false, "mensaje": "..."}
// =====================================================================
session_start();
require __DIR__ . "/../includes/conexion.php";
require __DIR__ . "/../includes/config.php";

header("Content-Type: application/json; charset=utf-8");

// Envía la respuesta en JSON y termina
function responder(int $codigo, array $datos): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

// Solo acepta JSON. Así ninguna otra página puede enviar datos aquí por la espalda.
if ($_SERVER["REQUEST_METHOD"] !== "POST" || stripos($_SERVER["CONTENT_TYPE"] ?? "", "application/json") === false) {
    responder(405, ["ok" => false, "mensaje" => "Esta API solo recibe JSON."]);
}

$datos = json_decode(file_get_contents("php://input"), true);
if (!is_array($datos)) {
    responder(400, ["ok" => false, "mensaje" => "Datos no válidos."]);
}

// ---------- 1. ¿Quién es? ----------
if (!empty($datos["google_token"])) {
    // Validación con la API de Google: Google nos dice si el token es real y de qué correo es
    if (GOOGLE_CLIENT_ID === "") {
        responder(500, ["ok" => false, "mensaje" => "El inicio con Google no está configurado."]);
    }
    $resp = @file_get_contents("https://oauth2.googleapis.com/tokeninfo?id_token=" . urlencode($datos["google_token"]));
    $g = $resp ? json_decode($resp, true) : null;

    $valido = $g
        && ($g["aud"] ?? "") === GOOGLE_CLIENT_ID                      // el token es para CivicAI
        && ($g["email_verified"] ?? "") === "true"                     // Google confirmó el correo
        && in_array($g["iss"] ?? "", ["accounts.google.com", "https://accounts.google.com"], true);
    if (!$valido) {
        responder(401, ["ok" => false, "mensaje" => "No se pudo validar tu cuenta de Google."]);
    }
    $correo = $g["email"];
    $porGoogle = true;
} else {
    $correo = trim($datos["correo"] ?? "");
    $clave  = (string) ($datos["clave"] ?? "");
    if ($correo === "" || $clave === "") {
        responder(400, ["ok" => false, "mensaje" => "Escribe tu correo y tu contraseña."]);
    }
    $porGoogle = false;
}

// ---------- 2. Buscarlo en la base de datos ----------
$stmt = $pdo->prepare("SELECT ID_Usuario, Nombre_Completo, Cargo, Estado, Contrasena FROM Usuario WHERE Correo_Usuario = ? LIMIT 1");
$stmt->execute([$correo]);
$u = $stmt->fetch();

if ($porGoogle && !$u) {
    // Tiene Google pero no cuenta en CivicAI: lo mandamos a registrarse con el correo ya escrito
    responder(404, ["ok" => false, "mensaje" => "Ese correo de Google no tiene cuenta en CivicAI. Regístrate primero.",
                    "redirigir" => "register.php?correo=" . urlencode($correo)]);
}
if (!$porGoogle && (!$u || !password_verify($clave, $u["Contrasena"]))) {
    responder(401, ["ok" => false, "mensaje" => "Correo o contraseña incorrectos."]);
}
if ($u["Estado"] !== "Activo") {
    responder(403, ["ok" => false, "mensaje" => "Tu cuenta no está activa."]);
}

// ---------- 3. Crear la sesión (el "brazalete") ----------
session_regenerate_id(true);
$_SESSION["id_usuario"] = $u["ID_Usuario"];
$_SESSION["nombre"]     = $u["Nombre_Completo"];
$_SESSION["cargo"]      = $u["Cargo"];

responder(200, ["ok" => true, "mensaje" => "Bienvenido, " . $u["Nombre_Completo"] . ".",
                "rol" => $u["Cargo"], "redirigir" => "../../dashboard.php"]);
