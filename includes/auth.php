<?php
// Control de sesión y de roles.
// Uso al inicio de una página privada:
//   require __DIR__ . "/includes/auth.php";
//   requiere_rol(["Administrador", "Gestor de Reportes"]);   // opcional
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ruta base del proyecto dentro de htdocs (cámbiala si la carpeta se llama distinto)
const BASE_URL = "/CivicAI";

const ROLES = ["Ciudadano", "Gestor de Reportes", "Desarrollador", "Administrador"];

if (!isset($_SESSION["id_usuario"])) {
    header("Location: " . BASE_URL . "/pages/auth/login.php");
    exit;
}

require_once __DIR__ . "/conexion.php";

// En cada página se vuelve a leer el cargo y el estado desde la base,
// así un cambio de rol o una suspensión hecha por el Administrador aplica de inmediato.
$__u = $pdo->prepare("SELECT Nombre_Completo, Cargo, Estado FROM Usuario WHERE ID_Usuario = ?");
$__u->execute([$_SESSION["id_usuario"]]);
$__u = $__u->fetch();
if (!$__u || $__u["Estado"] !== "Activo") {
    $_SESSION = [];
    session_destroy();
    header("Location: " . BASE_URL . "/pages/auth/login.php");
    exit;
}
$_SESSION["nombre"] = $__u["Nombre_Completo"];
$_SESSION["cargo"]  = $__u["Cargo"];
unset($__u);

function usuario_id(): int    { return (int) $_SESSION["id_usuario"]; }
function usuario_rol(): string { return $_SESSION["cargo"]; }

function tiene_rol(array $roles): bool
{
    return in_array(usuario_rol(), $roles, true);
}

// Si el rol no está permitido, lo manda a la página 401 y corta la ejecución
function requiere_rol(array $roles): void
{
    if (!tiene_rol($roles)) {
        header("Location: " . BASE_URL . "/pages/errors/401.html");
        exit;
    }
}

// Escapa texto para mostrarlo en HTML
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

// ---------- Protección CSRF para los formularios POST ----------
function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function verificar_csrf(): void
{
    if (!hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "")) {
        http_response_code(400);
        die("Solicitud no válida. Recarga la página e inténtalo de nuevo.");
    }
}

// ---------- Mensajes flash (se muestran una sola vez) ----------
function flash(string $tipo, string $mensaje): void
{
    $_SESSION["flash"] = ["tipo" => $tipo, "mensaje" => $mensaje];
}

function mostrar_flash(): string
{
    if (empty($_SESSION["flash"])) {
        return "";
    }
    $f = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return '<div class="alert alert-' . e($f["tipo"]) . ' alert-dismissible fade show">' . e($f["mensaje"])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
