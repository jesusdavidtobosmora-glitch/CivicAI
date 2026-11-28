<?php
// CRUD de usuarios: solo el Administrador. Aquí se asignan los roles (Cargo).
require __DIR__ . "/includes/auth.php";
require __DIR__ . "/includes/layout.php";
requiere_rol(["Administrador"]);

const ESTADOS_USUARIO = ["Activo", "Inactivo", "Suspendido"];
const DEPENDENCIAS    = ["Desarrollo", "Gestion", "Administradores"];
const MODALIDADES     = ["Presencial", "Hibrido", "Remoto"];

$accion = $_GET["accion"] ?? "listar";

function buscar_usuario(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM Usuario WHERE ID_Usuario = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function validar_usuario(PDO $pdo, bool $esNuevo, ?int $idActual = null): array
{
    $d = [
        "nombre"      => trim($_POST["nombre"] ?? ""),
        "correo"      => trim($_POST["correo"] ?? ""),
        "cedula"      => trim($_POST["identificacion"] ?? ""),
        "telefono"    => trim($_POST["telefono"] ?? ""),
        "cargo"       => $_POST["cargo"] ?? "",
        "estado"      => $_POST["estado"] ?? "Activo",
        "dependencia" => $_POST["dependencia"] ?? "",
        "modalidad"   => $_POST["modalidad"] ?? "",
        "clave"       => $_POST["clave"] ?? "",
    ];
    $err = [];
    if ($d["nombre"] === "")                                $err[] = "Escribe el nombre completo.";
    if (!filter_var($d["correo"], FILTER_VALIDATE_EMAIL))  $err[] = "El correo no es válido.";
    if (!ctype_digit($d["cedula"]) || strlen($d["cedula"]) > 15) $err[] = "La identificación solo debe tener dígitos.";
    if (!preg_match('/^[0-9+]{7,13}$/', $d["telefono"]))    $err[] = "El teléfono no es válido.";
    if (!in_array($d["cargo"], ROLES, true))               $err[] = "Elige un rol válido.";
    if (!in_array($d["estado"], ESTADOS_USUARIO, true))    $err[] = "Elige un estado válido.";
    if ($d["dependencia"] !== "" && !in_array($d["dependencia"], DEPENDENCIAS, true)) $err[] = "Dependencia no válida.";
    if ($d["modalidad"] !== "" && !in_array($d["modalidad"], MODALIDADES, true))      $err[] = "Modalidad no válida.";
    if ($esNuevo || $d["clave"] !== "") {
        if (strlen($d["clave"]) < 8) $err[] = "La contraseña debe tener al menos 8 caracteres.";
    }

    // Correo e identificación no se pueden repetir
    $chk = $pdo->prepare("SELECT ID_Usuario FROM Usuario WHERE (Correo_Usuario = ? OR Numero_Identificacion = ?) AND ID_Usuario <> ?");
    $chk->execute([$d["correo"], $d["cedula"], $idActual ?? 0]);
    if ($chk->fetch()) $err[] = "Ya existe otro usuario con ese correo o identificación.";

    // Un ciudadano no pertenece a ninguna dependencia interna
    if ($d["cargo"] === "Ciudadano") { $d["dependencia"] = ""; $d["modalidad"] = ""; }
    return [$d, $err];
}

function formulario_usuario(array $d, array $err, string $url, bool $esNuevo, bool $esUnoMismo = false): void
{
    ?>
    <div class="card mb-4" style="max-width: 820px">
        <div class="card-body">
            <?php if ($err): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($err as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form method="POST" action="<?= e($url) ?>">
                <?= csrf_campo() ?>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Nombre completo</label>
                        <input class="form-control" name="nombre" value="<?= e($d["nombre"]) ?>" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Correo</label>
                        <input class="form-control" type="email" name="correo" value="<?= e($d["correo"]) ?>" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Número de identificación</label>
                        <input class="form-control" name="identificacion" inputmode="numeric" value="<?= e($d["cedula"]) ?>" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Teléfono</label>
                        <input class="form-control" type="tel" name="telefono" value="<?= e($d["telefono"]) ?>" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Rol</label>
                        <select class="form-select" name="cargo" <?= $esUnoMismo ? "disabled" : "" ?>>
                            <?php foreach (ROLES as $r): ?><option <?= $d["cargo"] === $r ? "selected" : "" ?>><?= e($r) ?></option><?php endforeach; ?>
                        </select>
                        <?php if ($esUnoMismo): ?><input type="hidden" name="cargo" value="<?= e($d["cargo"]) ?>"><div class="form-text">No puedes cambiar tu propio rol.</div><?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3"><label class="form-label">Estado</label>
                        <select class="form-select" name="estado" <?= $esUnoMismo ? "disabled" : "" ?>>
                            <?php foreach (ESTADOS_USUARIO as $s): ?><option <?= $d["estado"] === $s ? "selected" : "" ?>><?= e($s) ?></option><?php endforeach; ?>
                        </select>
                        <?php if ($esUnoMismo): ?><input type="hidden" name="estado" value="Activo"><?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3"><label class="form-label">Dependencia <small class="text-muted">(personal interno)</small></label>
                        <select class="form-select" name="dependencia">
                            <option value="">—</option>
                            <?php foreach (DEPENDENCIAS as $x): ?><option <?= $d["dependencia"] === $x ? "selected" : "" ?>><?= e($x) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Modalidad <small class="text-muted">(personal interno)</small></label>
                        <select class="form-select" name="modalidad">
                            <option value="">—</option>
                            <?php foreach (MODALIDADES as $x): ?><option <?= $d["modalidad"] === $x ? "selected" : "" ?>><?= e($x) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Contraseña</label>
                        <input class="form-control" type="password" name="clave" minlength="8" <?= $esNuevo ? "required" : "" ?>
                               placeholder="<?= $esNuevo ? "Mínimo 8 caracteres" : "Déjala vacía para no cambiarla" ?>"></div>
                </div>
                <button class="btn btn-primary"><?= $esNuevo ? "Crear usuario" : "Guardar cambios" ?></button>
                <a class="btn btn-outline-secondary" href="usuarios.php">Cancelar</a>
            </form>
        </div>
    </div>
    <?php
}

/* ============================ CREAR ============================ */
if ($accion === "crear") {
    $d = ["nombre" => "", "correo" => "", "cedula" => "", "telefono" => "", "cargo" => "Ciudadano",
          "estado" => "Activo", "dependencia" => "", "modalidad" => "", "clave" => ""];
    $err = [];
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        verificar_csrf();
        [$d, $err] = validar_usuario($pdo, true);
        if (!$err) {
            $pdo->prepare("CALL registrar_usuario(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute([
                $d["correo"], $d["cedula"], password_hash($d["clave"], PASSWORD_DEFAULT), $d["telefono"], $d["nombre"],
                $d["cargo"], null, $d["cargo"] === "Ciudadano" ? null : date("Y-m-d"), null, null, null, null, null, null,
                $d["dependencia"] ?: null, null, $d["modalidad"] ?: null, $d["estado"],
            ]);
            flash("success", "Usuario creado con el rol " . $d["cargo"] . ".");
            header("Location: usuarios.php");
            exit;
        }
    }
    layout_inicio("Nuevo usuario");
    formulario_usuario($d, $err, "usuarios.php?accion=crear", true);
    layout_fin();
    exit;
}

/* ============================ EDITAR ============================ */
if ($accion === "editar") {
    $u = buscar_usuario($pdo, (int) ($_GET["id"] ?? 0));
    if (!$u) { flash("danger", "El usuario no existe."); header("Location: usuarios.php"); exit; }
    $esUnoMismo = (int) $u["ID_Usuario"] === usuario_id();
    $d = ["nombre" => $u["Nombre_Completo"], "correo" => $u["Correo_Usuario"], "cedula" => (string) $u["Numero_Identificacion"],
          "telefono" => $u["Telefono"], "cargo" => $u["Cargo"], "estado" => $u["Estado"],
          "dependencia" => $u["Dependencia"] ?? "", "modalidad" => $u["Modalidad"] ?? "", "clave" => ""];
    $err = [];
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        verificar_csrf();
        [$d, $err] = validar_usuario($pdo, false, (int) $u["ID_Usuario"]);
        if ($esUnoMismo) { $d["cargo"] = $u["Cargo"]; $d["estado"] = "Activo"; }   // evita quedarse sin acceso
        if (!$err) {
            $sql = "UPDATE Usuario SET Nombre_Completo = ?, Correo_Usuario = ?, Numero_Identificacion = ?, Telefono = ?,
                    Cargo = ?, Estado = ?, Dependencia = ?, Modalidad = ?";
            $params = [$d["nombre"], $d["correo"], $d["cedula"], $d["telefono"], $d["cargo"], $d["estado"],
                       $d["dependencia"] ?: null, $d["modalidad"] ?: null];
            if ($d["clave"] !== "") { $sql .= ", Contrasena = ?"; $params[] = password_hash($d["clave"], PASSWORD_DEFAULT); }
            $params[] = $u["ID_Usuario"];
            $pdo->prepare($sql . " WHERE ID_Usuario = ?")->execute($params);
            flash("success", "Usuario actualizado.");
            header("Location: usuarios.php");
            exit;
        }
    }
    layout_inicio("Editar usuario");
    formulario_usuario($d, $err, "usuarios.php?accion=editar&id=" . (int) $u["ID_Usuario"], false, $esUnoMismo);
    layout_fin();
    exit;
}

/* ============================ ELIMINAR ============================ */
if ($accion === "eliminar") {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: usuarios.php"); exit; }
    verificar_csrf();
    $u = buscar_usuario($pdo, (int) ($_POST["id"] ?? 0));
    if (!$u) {
        flash("danger", "El usuario no existe.");
    } elseif ((int) $u["ID_Usuario"] === usuario_id()) {
        flash("warning", "No puedes eliminar tu propia cuenta.");
    } else {
        $chk = $pdo->prepare("SELECT (SELECT COUNT(*) FROM Incidente WHERE ID_Usuario = ?) + (SELECT COUNT(*) FROM Detalles_Analizado WHERE ID_Usuario = ?)");
        $chk->execute([$u["ID_Usuario"], $u["ID_Usuario"]]);
        if ((int) $chk->fetchColumn() > 0) {
            // Tiene historial: se desactiva en vez de borrarlo para no perder los reportes
            $pdo->prepare("UPDATE Usuario SET Estado = 'Inactivo' WHERE ID_Usuario = ?")->execute([$u["ID_Usuario"]]);
            flash("info", "El usuario tiene incidentes u observaciones registradas, así que se marcó como Inactivo en lugar de eliminarlo.");
        } else {
            $pdo->prepare("DELETE FROM Usuario WHERE ID_Usuario = ?")->execute([$u["ID_Usuario"]]);
            flash("success", "Usuario eliminado.");
        }
    }
    header("Location: usuarios.php");
    exit;
}

/* ============================ LISTAR ============================ */
$filtroRol = in_array($_GET["cargo"] ?? "", ROLES, true) ? $_GET["cargo"] : "";
$texto = trim($_GET["q"] ?? "");
$sql = "SELECT u.ID_Usuario, u.Nombre_Completo, u.Correo_Usuario, u.Telefono, u.Cargo, u.Estado,
               (SELECT COUNT(*) FROM Incidente i WHERE i.ID_Usuario = u.ID_Usuario) AS reportes
        FROM Usuario u WHERE 1 = 1";
$params = [];
if ($filtroRol)    { $sql .= " AND u.Cargo = ?"; $params[] = $filtroRol; }
if ($texto !== "") { $sql .= " AND (u.Nombre_Completo LIKE ? OR u.Correo_Usuario LIKE ?)"; $params[] = "%$texto%"; $params[] = "%$texto%"; }
$stmt = $pdo->prepare($sql . " ORDER BY u.ID_Usuario DESC");
$stmt->execute($params);
$filas = $stmt->fetchAll();

layout_inicio("Usuarios");
?>
<div class="card mb-4">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input class="form-control form-control-sm" style="width:200px" name="q" placeholder="Buscar nombre o correo" value="<?= e($texto) ?>">
            <select class="form-select form-select-sm" style="width:180px" name="cargo">
                <option value="">Todos los roles</option>
                <?php foreach (ROLES as $r): ?><option <?= $filtroRol === $r ? "selected" : "" ?>><?= e($r) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-primary">Filtrar</button>
        </form>
        <a class="btn btn-sm btn-primary" href="usuarios.php?accion=crear"><i class="fas fa-user-plus"></i> Nuevo usuario</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th>Reportes</th><th style="width:110px">Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($filas as $f): ?>
                    <tr>
                        <td><?= e($f["Nombre_Completo"]) ?></td>
                        <td><?= e($f["Correo_Usuario"]) ?></td>
                        <td><?= e($f["Telefono"]) ?></td>
                        <td><?= e($f["Cargo"]) ?></td>
                        <td><span class="badge bg-<?= $f["Estado"] === "Activo" ? "success" : ($f["Estado"] === "Suspendido" ? "danger" : "secondary") ?>"><?= e($f["Estado"]) ?></span></td>
                        <td class="text-center"><?= (int) $f["reportes"] ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" title="Editar" href="usuarios.php?accion=editar&id=<?= (int) $f["ID_Usuario"] ?>"><i class="fas fa-edit"></i></a>
                            <?php if ((int) $f["ID_Usuario"] !== usuario_id()): ?>
                                <form class="d-inline" method="POST" action="usuarios.php?accion=eliminar" onsubmit="return confirm('¿Eliminar este usuario?')">
                                    <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int) $f["ID_Usuario"] ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
layout_fin();
