<?php
// Panel principal: cada rol ve un dashboard distinto.
require __DIR__ . "/includes/auth.php";
require __DIR__ . "/includes/layout.php";

$rol = usuario_rol();
$uid = usuario_id();

// Conteo de incidentes por estado (de un usuario o de todos)
function conteo_estados(PDO $pdo, ?int $idUsuario = null): array
{
    $sql = "SELECT Estado, COUNT(*) AS total FROM Incidente";
    $params = [];
    if ($idUsuario !== null) {
        $sql .= " WHERE ID_Usuario = ?";
        $params[] = $idUsuario;
    }
    $stmt = $pdo->prepare($sql . " GROUP BY Estado");
    $stmt->execute($params);
    $c = ["Activo" => 0, "En Progreso" => 0, "Pausa" => 0, "Cerrado" => 0];
    foreach ($stmt as $f) {
        $c[$f["Estado"]] = (int) $f["total"];
    }
    $c["Total"] = array_sum($c);
    return $c;
}

// Tabla compacta de incidentes
function tabla_incidentes(array $filas, bool $mostrarCiudadano): void
{
    if (!$filas) {
        echo '<p class="text-muted mb-0">No hay incidentes para mostrar.</p>';
        return;
    }
    echo '<div class="table-responsive"><table class="table table-bordered table-hover align-middle mb-0"><thead><tr>'
        . '<th>N.º</th><th>Fecha</th>' . ($mostrarCiudadano ? '<th>Reportado por</th>' : '')
        . '<th>Categoría</th><th>Ubicación</th><th>Estado</th><th></th></tr></thead><tbody>';
    foreach ($filas as $f) {
        echo '<tr><td>INC-' . str_pad($f["Codigo_Incidente"], 4, "0", STR_PAD_LEFT) . '</td>'
            . '<td>' . e($f["Fecha_Incidente"]) . '</td>'
            . ($mostrarCiudadano ? '<td>' . e($f["Nombre_Completo"]) . '</td>' : '')
            . '<td>' . e($f["Categoria"]) . '</td><td>' . e($f["Ubicacion"]) . '</td>'
            . '<td>' . badge_estado($f["Estado"]) . '</td>'
            . '<td><a class="btn btn-sm btn-outline-primary" href="incidentes.php?accion=ver&id=' . (int) $f["Codigo_Incidente"] . '">Ver</a></td></tr>';
    }
    echo '</tbody></table></div>';
}

$sqlRecientes = "SELECT i.*, u.Nombre_Completo FROM Incidente i JOIN Usuario u ON u.ID_Usuario = i.ID_Usuario";

layout_inicio("Panel de " . $rol);

/* =================== CIUDADANO =================== */
if ($rol === "Ciudadano") {
    $c = conteo_estados($pdo, $uid);
    $stmt = $pdo->prepare("$sqlRecientes WHERE i.ID_Usuario = ? ORDER BY i.Codigo_Incidente DESC LIMIT 5");
    $stmt->execute([$uid]);
    ?>
    <div class="row">
        <?= tarjeta_kpi("Mis reportes", $c["Total"], "primary", "fa-clipboard-list") ?>
        <?= tarjeta_kpi("Pendientes", $c["Activo"], "danger", "fa-exclamation-circle") ?>
        <?= tarjeta_kpi("En progreso", $c["En Progreso"] + $c["Pausa"], "warning", "fa-tools") ?>
        <?= tarjeta_kpi("Resueltos", $c["Cerrado"], "success", "fa-check-circle") ?>
    </div>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list me-1"></i> Mis últimos reportes</span>
            <a class="btn btn-sm btn-primary" href="incidentes.php?accion=crear"><i class="fas fa-plus"></i> Reportar incidente</a>
        </div>
        <div class="card-body"><?php tabla_incidentes($stmt->fetchAll(), false); ?></div>
    </div>
    <?php
}

/* =================== GESTOR DE REPORTES =================== */
elseif ($rol === "Gestor de Reportes") {
    $c = conteo_estados($pdo);
    $porCategoria = $pdo->query("SELECT Categoria, COUNT(*) AS total FROM Incidente WHERE Estado <> 'Cerrado' GROUP BY Categoria ORDER BY total DESC")->fetchAll();
    $pendientes = $pdo->query("$sqlRecientes WHERE i.Estado = 'Activo' ORDER BY i.Fecha_Incidente ASC LIMIT 10")->fetchAll();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Detalles_Analizado WHERE ID_Usuario = ?");
    $stmt->execute([$uid]);
    $misAnalisis = (int) $stmt->fetchColumn();
    ?>
    <div class="row">
        <?= tarjeta_kpi("Por atender", $c["Activo"], "danger", "fa-inbox") ?>
        <?= tarjeta_kpi("En progreso", $c["En Progreso"], "warning", "fa-tools") ?>
        <?= tarjeta_kpi("En pausa", $c["Pausa"], "secondary", "fa-pause-circle") ?>
        <?= tarjeta_kpi("Cerrados", $c["Cerrado"], "success", "fa-check-circle") ?>
    </div>
    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-inbox me-1"></i> Incidentes por atender (más antiguos primero)</div>
                <div class="card-body"><?php tabla_incidentes($pendientes, true); ?></div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-layer-group me-1"></i> Abiertos por categoría</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($porCategoria as $f): ?>
                        <li class="list-group-item d-flex justify-content-between"><?= e($f["Categoria"]) ?><span class="badge bg-primary"><?= (int) $f["total"] ?></span></li>
                    <?php endforeach; ?>
                    <?php if (!$porCategoria): ?><li class="list-group-item text-muted">Sin incidentes abiertos.</li><?php endif; ?>
                </ul>
            </div>
            <div class="card mb-4"><div class="card-body">Has analizado <strong><?= $misAnalisis ?></strong> incidente(s).</div></div>
        </div>
    </div>
    <?php
}

/* =================== DESARROLLADOR =================== */
elseif ($rol === "Desarrollador") {
    $tablas = ["Usuario", "Incidente", "Detalles_Analizado", "Empresa", "Recurso", "Detalles_Verificar", "Proyecto", "Detalles_Usado", "Detalles_Gestionado"];
    $conteos = [];
    foreach ($tablas as $t) {
        $conteos[$t] = (int) $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
    }
    $porRol = $pdo->query("SELECT Cargo, COUNT(*) AS total FROM Usuario GROUP BY Cargo")->fetchAll();
    $versionDb = $pdo->query("SELECT VERSION()")->fetchColumn();
    $recientes = $pdo->query("$sqlRecientes ORDER BY i.Codigo_Incidente DESC LIMIT 5")->fetchAll();
    ?>
    <div class="row">
        <?= tarjeta_kpi("Usuarios", $conteos["Usuario"], "primary", "fa-users") ?>
        <?= tarjeta_kpi("Incidentes", $conteos["Incidente"], "danger", "fa-clipboard-list") ?>
        <?= tarjeta_kpi("PHP", PHP_VERSION, "dark", "fa-code") ?>
        <?= tarjeta_kpi("MySQL", explode("-", $versionDb)[0], "info", "fa-database") ?>
    </div>
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-database me-1"></i> Registros por tabla</div>
                <table class="table table-sm mb-0">
                    <?php foreach ($conteos as $t => $n): ?><tr><td><code><?= e($t) ?></code></td><td class="text-end"><?= $n ?></td></tr><?php endforeach; ?>
                </table>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-user-tag me-1"></i> Usuarios por rol</div>
                <table class="table table-sm mb-0">
                    <?php foreach ($porRol as $f): ?><tr><td><?= e($f["Cargo"]) ?></td><td class="text-end"><?= (int) $f["total"] ?></td></tr><?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-eye me-1"></i> Últimos incidentes (solo lectura)</div>
        <div class="card-body"><?php tabla_incidentes($recientes, true); ?></div>
    </div>
    <?php
}

/* =================== ADMINISTRADOR =================== */
elseif ($rol === "Administrador") {
    $u = $pdo->query("SELECT COUNT(*) AS total, SUM(Estado = 'Activo') AS activos, SUM(Cargo <> 'Ciudadano') AS personal FROM Usuario")->fetch();
    $c = conteo_estados($pdo);
    $usuariosRecientes = $pdo->query("SELECT ID_Usuario, Nombre_Completo, Correo_Usuario, Cargo, Estado FROM Usuario ORDER BY ID_Usuario DESC LIMIT 5")->fetchAll();
    $porRol = $pdo->query("SELECT Cargo, COUNT(*) AS total FROM Usuario GROUP BY Cargo")->fetchAll();
    ?>
    <div class="row">
        <?= tarjeta_kpi("Usuarios", (int) $u["total"], "primary", "fa-users") ?>
        <?= tarjeta_kpi("Usuarios activos", (int) $u["activos"], "success", "fa-user-check") ?>
        <?= tarjeta_kpi("Personal interno", (int) $u["personal"], "dark", "fa-id-badge") ?>
        <?= tarjeta_kpi("Incidentes abiertos", $c["Total"] - $c["Cerrado"], "danger", "fa-clipboard-list") ?>
    </div>
    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-users me-1"></i> Últimos usuarios</span>
                    <a class="btn btn-sm btn-primary" href="usuarios.php?accion=crear"><i class="fas fa-user-plus"></i> Nuevo usuario</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($usuariosRecientes as $f): ?>
                            <tr>
                                <td><?= e($f["Nombre_Completo"]) ?></td><td><?= e($f["Correo_Usuario"]) ?></td>
                                <td><?= e($f["Cargo"]) ?></td><td><?= e($f["Estado"]) ?></td>
                                <td><a class="btn btn-sm btn-outline-primary" href="usuarios.php?accion=editar&id=<?= (int) $f["ID_Usuario"] ?>">Editar</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-user-tag me-1"></i> Usuarios por rol</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($porRol as $f): ?>
                        <li class="list-group-item d-flex justify-content-between"><?= e($f["Cargo"]) ?><span class="badge bg-primary"><?= (int) $f["total"] ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-clipboard-list me-1"></i> Incidentes por estado</div>
                <ul class="list-group list-group-flush">
                    <?php foreach (["Activo", "En Progreso", "Pausa", "Cerrado"] as $est): ?>
                        <li class="list-group-item d-flex justify-content-between"><?= badge_estado($est) ?><strong><?= $c[$est] ?></strong></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    <?php
}

layout_fin();
