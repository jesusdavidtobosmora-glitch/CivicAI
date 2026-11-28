<?php
// CRUD de incidentes. Lo que cada rol puede hacer:
//   Ciudadano          → crear, ver y listar SOLO los suyos; editar/eliminar los suyos mientras estén "Activo".
//   Gestor de Reportes → ver todos, crear, editar (incluido el estado), registrar observaciones y eliminar.
//   Administrador      → todo lo del gestor.
//   Desarrollador      → solo consulta (listar y ver).
require __DIR__ . "/includes/auth.php";
require __DIR__ . "/includes/layout.php";

const CATEGORIAS = ["Infraestructura", "Alumbrado", "Aseo", "Movilidad"];
const ESTADOS    = ["Activo", "En Progreso", "Pausa", "Cerrado"];

$accion = $_GET["accion"] ?? "listar";

// ---------- Permisos ----------
function es_gestion(): bool { return tiene_rol(["Gestor de Reportes", "Administrador"]); }
function puede_crear(): bool { return tiene_rol(["Ciudadano", "Gestor de Reportes", "Administrador"]); }

function puede_ver(array $inc): bool
{
    return usuario_rol() !== "Ciudadano" || (int) $inc["ID_Usuario"] === usuario_id();
}

function puede_editar(array $inc): bool
{
    if (es_gestion()) return true;
    return usuario_rol() === "Ciudadano"
        && (int) $inc["ID_Usuario"] === usuario_id()
        && $inc["Estado"] === "Activo";
}

function puede_eliminar(array $inc): bool { return puede_editar($inc); }

function codigo(int $id): string { return "INC-" . str_pad($id, 4, "0", STR_PAD_LEFT); }

function buscar_incidente(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT i.*, u.Nombre_Completo, u.Correo_Usuario, u.Telefono
                           FROM Incidente i JOIN Usuario u ON u.ID_Usuario = i.ID_Usuario
                           WHERE i.Codigo_Incidente = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// Carga el incidente de ?id= y verifica que el usuario lo pueda ver
function incidente_o_salir(PDO $pdo): array
{
    $inc = buscar_incidente($pdo, (int) ($_GET["id"] ?? $_POST["id"] ?? 0));
    if (!$inc || !puede_ver($inc)) {
        flash("danger", "El incidente no existe o no tienes permiso para verlo.");
        header("Location: incidentes.php");
        exit;
    }
    return $inc;
}

// Dirección del mapa de Google (no necesita clave de API).
// Si hay coordenadas usa el punto exacto; si no, busca la dirección escrita.
function url_mapa(string $ubicacion, $lat = null, $lng = null): string
{
    $q = ($lat !== null && $lat !== "" && $lng !== null && $lng !== "")
        ? $lat . "," . $lng
        : ($ubicacion !== "" ? $ubicacion . ", Bogotá, Colombia" : "Bogotá, Colombia");
    return "https://maps.google.com/maps?q=" . urlencode($q) . "&z=" . ($ubicacion === "" && $lat === null ? "11" : "16") . "&output=embed";
}

// Valida los datos del formulario. Devuelve [datos, errores]
function validar_formulario(): array
{
    $d = [
        "fecha"       => trim($_POST["fecha"] ?? ""),
        "descripcion" => trim($_POST["descripcion"] ?? ""),
        "ubicacion"   => trim($_POST["ubicacion"] ?? ""),
        "categoria"   => $_POST["categoria"] ?? "",
        "estado"      => $_POST["estado"] ?? "Activo",
        "lat"         => trim($_POST["lat"] ?? ""),
        "lng"         => trim($_POST["lng"] ?? ""),
    ];
    $err = [];
    $f = DateTime::createFromFormat("Y-m-d", $d["fecha"]);
    if (!$f || $f->format("Y-m-d") !== $d["fecha"]) $err[] = "La fecha no es válida.";
    elseif ($d["fecha"] > date("Y-m-d"))            $err[] = "La fecha no puede ser futura.";
    if (mb_strlen($d["descripcion"]) < 10)          $err[] = "Describe el incidente con al menos 10 caracteres.";
    if (mb_strlen($d["descripcion"]) > 255)         $err[] = "La descripción admite máximo 255 caracteres.";
    if ($d["ubicacion"] === "" || mb_strlen($d["ubicacion"]) > 255) $err[] = "Escribe la ubicación (máximo 255 caracteres).";
    if (!in_array($d["categoria"], CATEGORIAS, true)) $err[] = "Elige una categoría válida.";
    if (!in_array($d["estado"], ESTADOS, true))       $err[] = "Elige un estado válido.";

    // Coordenadas: opcionales, pero si vienen deben ser un punto real
    if ($d["lat"] === "" || $d["lng"] === "") {
        $d["lat"] = $d["lng"] = null;
    } elseif (!is_numeric($d["lat"]) || !is_numeric($d["lng"])
              || abs((float) $d["lat"]) > 90 || abs((float) $d["lng"]) > 180) {
        $err[] = "La ubicación marcada en el mapa no es válida.";
        $d["lat"] = $d["lng"] = null;
    } else {
        $d["lat"] = round((float) $d["lat"], 7);
        $d["lng"] = round((float) $d["lng"], 7);
    }
    return [$d, $err];
}

// Formulario compartido por "crear" y "editar"
function formulario(array $d, array $errores, string $accionUrl, string $boton, ?int $id = null): void
{
    ?>
    <div class="card mb-4" style="max-width: 760px">
        <div class="card-body">
            <?php if ($errores): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form method="POST" action="<?= e($accionUrl) ?>">
                <?= csrf_campo() ?>
                <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="fecha">Fecha del incidente</label>
                        <input class="form-control" type="date" id="fecha" name="fecha" max="<?= date("Y-m-d") ?>" value="<?= e($d["fecha"]) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="categoria">Categoría</label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="">Selecciona…</option>
                            <?php foreach (CATEGORIAS as $cat): ?>
                                <option <?= $d["categoria"] === $cat ? "selected" : "" ?>><?= e($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="ubicacion">Ubicación</label>
                    <input class="form-control" id="ubicacion" name="ubicacion" maxlength="255" placeholder="Ej.: Calle 10 # 5-20, barrio Tunjuelito" value="<?= e($d["ubicacion"]) ?>" required>
                    <div class="form-text">Escribe la dirección y presiona "Ver en el mapa", o usa tu ubicación actual si estás en el lugar.</div>
                    <input type="hidden" name="lat" id="lat" value="<?= e($d["lat"] ?? "") ?>">
                    <input type="hidden" name="lng" id="lng" value="<?= e($d["lng"] ?? "") ?>">
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnMiUbicacion"><i class="fas fa-location-arrow"></i> Usar mi ubicación actual</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnVerDireccion"><i class="fas fa-search-location"></i> Ver en el mapa</button>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btnQuitarPunto"><i class="fas fa-times"></i> Quitar punto GPS</button>
                    </div>
                    <div class="small mt-2" id="estadoUbicacion" aria-live="polite"></div>
                    <iframe id="mapaForm" title="Mapa de la ubicación" class="mt-2 rounded border" width="100%" height="260" style="border:0; display:block" loading="lazy"
                            src="<?= e(url_mapa($d["ubicacion"], $d["lat"] ?? null, $d["lng"] ?? null)) ?>"></iframe>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="descripcion">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="255" required><?= e($d["descripcion"]) ?></textarea>
                </div>
                <?php if (es_gestion()): ?>
                    <div class="mb-3">
                        <label class="form-label" for="estado">Estado</label>
                        <select class="form-select" id="estado" name="estado">
                            <?php foreach (ESTADOS as $est): ?>
                                <option <?= $d["estado"] === $est ? "selected" : "" ?>><?= e($est) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <button class="btn btn-primary" type="submit"><?= e($boton) ?></button>
                <a class="btn btn-outline-secondary" href="incidentes.php">Cancelar</a>
            </form>
        </div>
    </div>
    <script>
    // ===== Ubicación del incidente =====
    (function () {
        const lat = document.getElementById("lat"), lng = document.getElementById("lng");
        const dir = document.getElementById("ubicacion"), mapa = document.getElementById("mapaForm");
        const estado = document.getElementById("estadoUbicacion"), quitar = document.getElementById("btnQuitarPunto");

        function urlMapa(q, zoom) { return "https://maps.google.com/maps?q=" + encodeURIComponent(q) + "&z=" + zoom + "&output=embed"; }
        function aviso(clase, texto) { estado.className = "small mt-2 " + clase; estado.textContent = texto; }
        function refrescar() {
            const hayPunto = lat.value !== "" && lng.value !== "";
            quitar.style.display = hayPunto ? "" : "none";
            if (hayPunto) aviso("text-success", "Punto GPS guardado: " + lat.value + ", " + lng.value);
        }

        // 1) GPS del navegador (pide permiso; funciona en localhost o https)
        document.getElementById("btnMiUbicacion").addEventListener("click", () => {
            if (!navigator.geolocation) { aviso("text-danger", "Tu navegador no permite obtener la ubicación."); return; }
            aviso("text-muted", "Buscando tu ubicación…");
            navigator.geolocation.getCurrentPosition(pos => {
                lat.value = pos.coords.latitude.toFixed(7);
                lng.value = pos.coords.longitude.toFixed(7);
                if (dir.value.trim() === "") dir.value = "Punto GPS " + lat.value + ", " + lng.value;
                mapa.src = urlMapa(lat.value + "," + lng.value, 17);
                refrescar();
            }, err => {
                aviso("text-danger", err.code === 1
                    ? "No diste permiso para usar tu ubicación. Escribe la dirección y usa \"Ver en el mapa\"."
                    : "No se pudo obtener tu ubicación. Escribe la dirección.");
            }, { enableHighAccuracy: true, timeout: 10000 });
        });

        // 2) Buscar la dirección escrita
        document.getElementById("btnVerDireccion").addEventListener("click", () => {
            if (dir.value.trim() === "") { aviso("text-danger", "Primero escribe la dirección."); dir.focus(); return; }
            lat.value = ""; lng.value = "";
            mapa.src = urlMapa(dir.value + ", Bogotá, Colombia", 16);
            aviso("text-muted", "Mostrando la dirección escrita. Revisa que el pin quede en el lugar correcto.");
            refrescar();
        });

        // 3) Quitar el punto GPS y volver a la dirección
        quitar.addEventListener("click", () => {
            lat.value = ""; lng.value = "";
            mapa.src = urlMapa((dir.value.trim() || "Bogotá") + ", Bogotá, Colombia", 16);
            aviso("text-muted", "Se quitó el punto GPS; se usará la dirección escrita.");
            refrescar();
        });

        refrescar();
    })();
    </script>
    <?php
}

/* ============================ CREAR ============================ */
if ($accion === "crear") {
    if (!puede_crear()) requiere_rol([]);
    $d = ["fecha" => date("Y-m-d"), "descripcion" => "", "ubicacion" => "", "categoria" => "", "estado" => "Activo", "lat" => null, "lng" => null];
    $errores = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        verificar_csrf();
        [$d, $errores] = validar_formulario();
        if (!es_gestion()) $d["estado"] = "Activo";   // el ciudadano no elige el estado
        if (!$errores) {
            $stmt = $pdo->prepare("CALL registrar_incidente(?, ?, ?, ?, ?, ?)");
            $stmt->execute([$d["fecha"], $d["descripcion"], $d["ubicacion"], $d["estado"], $d["categoria"], usuario_id()]);
            $stmt->closeCursor();
            // El procedimiento no recibe coordenadas: se guardan en el incidente recién creado
            if ($d["lat"] !== null) {
                $pdo->prepare("UPDATE Incidente SET Latitud = ?, Longitud = ? WHERE Codigo_Incidente = LAST_INSERT_ID()")
                    ->execute([$d["lat"], $d["lng"]]);
            }
            flash("success", "Incidente reportado correctamente.");
            header("Location: incidentes.php");
            exit;
        }
    }
    layout_inicio("Reportar incidente");
    formulario($d, $errores, "incidentes.php?accion=crear", "Guardar reporte");
    layout_fin();
    exit;
}

/* ============================ EDITAR ============================ */
if ($accion === "editar") {
    $inc = incidente_o_salir($pdo);
    if (!puede_editar($inc)) {
        flash("warning", "Este incidente ya está siendo gestionado y no se puede modificar.");
        header("Location: incidentes.php?accion=ver&id=" . $inc["Codigo_Incidente"]);
        exit;
    }
    $d = ["fecha" => $inc["Fecha_Incidente"], "descripcion" => $inc["Descripcion"], "ubicacion" => $inc["Ubicacion"],
          "categoria" => $inc["Categoria"], "estado" => $inc["Estado"], "lat" => $inc["Latitud"], "lng" => $inc["Longitud"]];
    $errores = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        verificar_csrf();
        [$d, $errores] = validar_formulario();
        if (!es_gestion()) $d["estado"] = $inc["Estado"];
        if (!$errores) {
            $pdo->prepare("UPDATE Incidente SET Fecha_Incidente = ?, Descripcion = ?, Ubicacion = ?, Categoria = ?, Estado = ?,
                           Latitud = ?, Longitud = ? WHERE Codigo_Incidente = ?")
                ->execute([$d["fecha"], $d["descripcion"], $d["ubicacion"], $d["categoria"], $d["estado"],
                           $d["lat"], $d["lng"], $inc["Codigo_Incidente"]]);
            flash("success", codigo($inc["Codigo_Incidente"]) . " actualizado.");
            header("Location: incidentes.php?accion=ver&id=" . $inc["Codigo_Incidente"]);
            exit;
        }
    }
    layout_inicio("Editar " . codigo($inc["Codigo_Incidente"]));
    formulario($d, $errores, "incidentes.php?accion=editar&id=" . $inc["Codigo_Incidente"], "Guardar cambios", (int) $inc["Codigo_Incidente"]);
    layout_fin();
    exit;
}

/* ============================ ELIMINAR ============================ */
if ($accion === "eliminar") {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: incidentes.php"); exit; }
    verificar_csrf();
    $inc = incidente_o_salir($pdo);
    if (!puede_eliminar($inc)) {
        flash("warning", "No puedes eliminar este incidente.");
    } else {
        // Se borran primero las tablas que dependen del incidente (llaves foráneas)
        $pdo->beginTransaction();
        foreach (["Detalles_Analizado", "Detalles_Verificar", "Detalles_Gestionado", "Incidente"] as $t) {
            $pdo->prepare("DELETE FROM $t WHERE Codigo_Incidente = ?")->execute([$inc["Codigo_Incidente"]]);
        }
        $pdo->commit();
        flash("success", codigo($inc["Codigo_Incidente"]) . " eliminado.");
    }
    header("Location: incidentes.php");
    exit;
}

/* ============================ OBSERVAR (gestión) ============================ */
if ($accion === "observar") {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !es_gestion()) { header("Location: incidentes.php"); exit; }
    verificar_csrf();
    $inc = incidente_o_salir($pdo);
    $obs = trim($_POST["observaciones"] ?? "");
    $nuevoEstado = $_POST["estado"] ?? $inc["Estado"];
    if ($obs === "" || mb_strlen($obs) > 255 || !in_array($nuevoEstado, ESTADOS, true)) {
        flash("danger", "Escribe una observación de máximo 255 caracteres.");
    } else {
        $pdo->beginTransaction();
        // Un gestor tiene una observación por incidente; si ya existe, se actualiza
        $pdo->prepare("INSERT INTO Detalles_Analizado (ID_Usuario, Codigo_Incidente, Observaciones, Fecha_Validacion)
                       VALUES (?, ?, ?, NOW())
                       ON DUPLICATE KEY UPDATE Observaciones = VALUES(Observaciones), Fecha_Validacion = NOW()")
            ->execute([usuario_id(), $inc["Codigo_Incidente"], $obs]);
        $pdo->prepare("UPDATE Incidente SET Estado = ? WHERE Codigo_Incidente = ?")
            ->execute([$nuevoEstado, $inc["Codigo_Incidente"]]);
        $pdo->commit();
        flash("success", "Observación registrada y estado actualizado.");
    }
    header("Location: incidentes.php?accion=ver&id=" . $inc["Codigo_Incidente"]);
    exit;
}

/* ============================ VER ============================ */
if ($accion === "ver") {
    $inc = incidente_o_salir($pdo);
    $obs = $pdo->prepare("SELECT d.*, u.Nombre_Completo FROM Detalles_Analizado d JOIN Usuario u ON u.ID_Usuario = d.ID_Usuario
                          WHERE d.Codigo_Incidente = ? ORDER BY d.Fecha_Validacion DESC");
    $obs->execute([$inc["Codigo_Incidente"]]);
    $observaciones = $obs->fetchAll();

    layout_inicio(codigo($inc["Codigo_Incidente"]));
    ?>
    <div class="row">
        <div class="col-xl-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-clipboard me-1"></i> Detalle del incidente</span>
                    <?= badge_estado($inc["Estado"]) ?>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Fecha</dt><dd class="col-sm-8"><?= e($inc["Fecha_Incidente"]) ?></dd>
                        <dt class="col-sm-4">Categoría</dt><dd class="col-sm-8"><?= e($inc["Categoria"]) ?></dd>
                        <dt class="col-sm-4">Ubicación</dt><dd class="col-sm-8"><?= e($inc["Ubicacion"]) ?></dd>
                        <dt class="col-sm-4">Descripción</dt><dd class="col-sm-8"><?= nl2br(e($inc["Descripcion"])) ?></dd>
                        <?php if (usuario_rol() !== "Ciudadano"): ?>
                            <dt class="col-sm-4">Reportado por</dt>
                            <dd class="col-sm-8"><?= e($inc["Nombre_Completo"]) ?><br><small class="text-muted"><?= e($inc["Correo_Usuario"]) ?> · <?= e($inc["Telefono"]) ?></small></dd>
                        <?php endif; ?>
                    </dl>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a class="btn btn-outline-secondary btn-sm" href="incidentes.php"><i class="fas fa-arrow-left"></i> Volver</a>
                    <?php if (puede_editar($inc)): ?>
                        <a class="btn btn-primary btn-sm" href="incidentes.php?accion=editar&id=<?= (int) $inc["Codigo_Incidente"] ?>"><i class="fas fa-edit"></i> Editar</a>
                    <?php endif; ?>
                    <?php if (puede_eliminar($inc)): ?>
                        <form method="POST" action="incidentes.php?accion=eliminar" onsubmit="return confirm('¿Eliminar este incidente? No se puede deshacer.')">
                            <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int) $inc["Codigo_Incidente"] ?>">
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Eliminar</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="fas fa-map-marker-alt me-1"></i> Ubicación en el mapa</span>
                    <?php $q = $inc["Latitud"] !== null ? $inc["Latitud"] . "," . $inc["Longitud"] : $inc["Ubicacion"] . ", Bogotá, Colombia"; ?>
                    <a class="small" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($q) ?>" target="_blank" rel="noopener">Abrir en Google Maps</a>
                </div>
                <iframe title="Mapa del incidente" width="100%" height="300" style="border:0; display:block" loading="lazy"
                        src="<?= e(url_mapa($inc["Ubicacion"], $inc["Latitud"], $inc["Longitud"])) ?>"></iframe>
                <div class="card-footer small text-muted">
                    <?= $inc["Latitud"] !== null
                        ? "Punto GPS: " . e($inc["Latitud"]) . ", " . e($inc["Longitud"])
                        : "Ubicado por la dirección escrita." ?>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-comments me-1"></i> Seguimiento</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($observaciones as $o): ?>
                        <li class="list-group-item">
                            <div class="small text-muted"><?= e($o["Nombre_Completo"]) ?> · <?= e($o["Fecha_Validacion"]) ?></div>
                            <?= e($o["Observaciones"]) ?>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$observaciones): ?><li class="list-group-item text-muted">Aún no hay observaciones.</li><?php endif; ?>
                </ul>
                <?php if (es_gestion()): ?>
                    <div class="card-body border-top">
                        <form method="POST" action="incidentes.php?accion=observar">
                            <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int) $inc["Codigo_Incidente"] ?>">
                            <label class="form-label" for="observaciones">Tu observación</label>
                            <textarea class="form-control mb-2" id="observaciones" name="observaciones" rows="2" maxlength="255" required></textarea>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" name="estado" aria-label="Nuevo estado">
                                    <?php foreach (ESTADOS as $est): ?><option <?= $inc["Estado"] === $est ? "selected" : "" ?>><?= e($est) ?></option><?php endforeach; ?>
                                </select>
                                <button class="btn btn-success btn-sm text-nowrap">Registrar</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
    layout_fin();
    exit;
}

/* ============================ LISTAR (por defecto) ============================ */
$filtroEstado = in_array($_GET["estado"] ?? "", ESTADOS, true) ? $_GET["estado"] : "";
$filtroCat    = in_array($_GET["categoria"] ?? "", CATEGORIAS, true) ? $_GET["categoria"] : "";
$texto        = trim($_GET["q"] ?? "");

$sql = "SELECT i.*, u.Nombre_Completo FROM Incidente i JOIN Usuario u ON u.ID_Usuario = i.ID_Usuario WHERE 1 = 1";
$params = [];
if (usuario_rol() === "Ciudadano") { $sql .= " AND i.ID_Usuario = ?"; $params[] = usuario_id(); }
if ($filtroEstado)                 { $sql .= " AND i.Estado = ?";     $params[] = $filtroEstado; }
if ($filtroCat)                    { $sql .= " AND i.Categoria = ?";  $params[] = $filtroCat; }
if ($texto !== "")                 { $sql .= " AND (i.Descripcion LIKE ? OR i.Ubicacion LIKE ?)"; $params[] = "%$texto%"; $params[] = "%$texto%"; }
$stmt = $pdo->prepare($sql . " ORDER BY i.Codigo_Incidente DESC");
$stmt->execute($params);
$filas = $stmt->fetchAll();

layout_inicio(usuario_rol() === "Ciudadano" ? "Mis incidentes" : "Incidentes");
?>
<div class="card mb-4">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input class="form-control form-control-sm" style="width:200px" name="q" placeholder="Buscar descripción o ubicación" value="<?= e($texto) ?>">
            <select class="form-select form-select-sm" style="width:150px" name="estado">
                <option value="">Todos los estados</option>
                <?php foreach (ESTADOS as $est): ?><option <?= $filtroEstado === $est ? "selected" : "" ?>><?= e($est) ?></option><?php endforeach; ?>
            </select>
            <select class="form-select form-select-sm" style="width:170px" name="categoria">
                <option value="">Todas las categorías</option>
                <?php foreach (CATEGORIAS as $cat): ?><option <?= $filtroCat === $cat ? "selected" : "" ?>><?= e($cat) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-primary">Filtrar</button>
        </form>
        <?php if (puede_crear()): ?>
            <a class="btn btn-sm btn-primary" href="incidentes.php?accion=crear"><i class="fas fa-plus"></i> Nuevo incidente</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (!$filas): ?>
            <p class="text-muted mb-0">No hay incidentes con esos filtros.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>N.º</th><th>Fecha</th>
                        <?php if (usuario_rol() !== "Ciudadano"): ?><th>Reportado por</th><?php endif; ?>
                        <th>Categoría</th><th>Ubicación</th><th>Descripción</th><th>Estado</th><th style="width:150px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($filas as $f): ?>
                    <tr>
                        <td class="text-nowrap"><?= codigo((int) $f["Codigo_Incidente"]) ?></td>
                        <td class="text-nowrap"><?= e($f["Fecha_Incidente"]) ?></td>
                        <?php if (usuario_rol() !== "Ciudadano"): ?><td><?= e($f["Nombre_Completo"]) ?></td><?php endif; ?>
                        <td><?= e($f["Categoria"]) ?></td>
                        <td><?= e($f["Ubicacion"]) ?></td>
                        <td><?= e(mb_strimwidth($f["Descripcion"], 0, 60, "…")) ?></td>
                        <td><?= badge_estado($f["Estado"]) ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" title="Ver" href="incidentes.php?accion=ver&id=<?= (int) $f["Codigo_Incidente"] ?>"><i class="fas fa-eye"></i></a>
                            <?php if (puede_editar($f)): ?>
                                <a class="btn btn-sm btn-outline-secondary" title="Editar" href="incidentes.php?accion=editar&id=<?= (int) $f["Codigo_Incidente"] ?>"><i class="fas fa-edit"></i></a>
                            <?php endif; ?>
                            <?php if (puede_eliminar($f)): ?>
                                <form class="d-inline" method="POST" action="incidentes.php?accion=eliminar" onsubmit="return confirm('¿Eliminar este incidente? No se puede deshacer.')">
                                    <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int) $f["Codigo_Incidente"] ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
layout_fin();
