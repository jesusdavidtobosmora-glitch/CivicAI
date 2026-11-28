<?php
// Plantilla SB Admin compartida. El menú lateral cambia según el rol.
// Uso:  layout_inicio("Título");  ...contenido...  layout_fin();

function menu_por_rol(): array
{
    $b = BASE_URL;
    $menu = [
        ["Principal", null, null],
        ["Mi panel", "$b/dashboard.php", "fa-tachometer-alt"],
    ];

    switch (usuario_rol()) {
        case "Ciudadano":
            $menu[] = ["Mis reportes", null, null];
            $menu[] = ["Nuevo incidente", "$b/incidentes.php?accion=crear", "fa-plus-circle"];
            $menu[] = ["Mis incidentes", "$b/incidentes.php", "fa-list"];
            break;
        case "Gestor de Reportes":
            $menu[] = ["Gestión", null, null];
            $menu[] = ["Todos los incidentes", "$b/incidentes.php", "fa-clipboard-list"];
            $menu[] = ["Registrar incidente", "$b/incidentes.php?accion=crear", "fa-plus-circle"];
            break;
        case "Desarrollador":
            $menu[] = ["Sistema", null, null];
            $menu[] = ["Incidentes (consulta)", "$b/incidentes.php", "fa-table"];
            break;
        case "Administrador":
            $menu[] = ["Administración", null, null];
            $menu[] = ["Usuarios", "$b/usuarios.php", "fa-users"];
            $menu[] = ["Nuevo usuario", "$b/usuarios.php?accion=crear", "fa-user-plus"];
            $menu[] = ["Incidentes", "$b/incidentes.php", "fa-clipboard-list"];
            break;
    }
    return $menu;
}

function layout_inicio(string $titulo): void
{
    $b = BASE_URL;
    $actual = $_SERVER["REQUEST_URI"] ?? "";
    ?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title><?= e($titulo) ?> - CivicAI</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
        <link href="<?= $b ?>/assets/css/styles.min.css" rel="stylesheet" />
        <link href="<?= $b ?>/assets/css/civicai.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="<?= $b ?>/dashboard.php">CivicAI</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <span class="ms-auto me-3 text-white-50 small"><?= e($_SESSION["nombre"]) ?> · <?= e(usuario_rol()) ?></span>
            <a class="btn btn-outline-light btn-sm btn-logout me-3" href="<?= $b ?>/pages/auth/logout.php">Cerrar sesión</a>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <?php foreach (menu_por_rol() as [$texto, $url, $icono]): ?>
                                <?php if ($url === null): ?>
                                    <div class="sb-sidenav-menu-heading"><?= e($texto) ?></div>
                                <?php else: ?>
                                    <a class="nav-link<?= str_ends_with($actual, basename($url)) ? " active" : "" ?>" href="<?= e($url) ?>">
                                        <div class="sb-nav-link-icon"><i class="fas <?= e($icono) ?>"></i></div>
                                        <?= e($texto) ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Sesión iniciada como:</div>
                        <?= e($_SESSION["nombre"]) ?>
                        <div class="mt-2"><a class="text-white-50 small" href="<?= $b ?>/pages/auth/logout.php">Cerrar sesión</a></div>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4"><?= e($titulo) ?></h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="<?= $b ?>/dashboard.php">Panel</a></li>
                            <li class="breadcrumb-item active"><?= e($titulo) ?></li>
                        </ol>
                        <?= mostrar_flash() ?>
    <?php
}

function layout_fin(): void
{
    $b = BASE_URL;
    ?>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; CivicAI 2026</div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="<?= $b ?>/assets/js/scripts.js"></script>
    </body>
</html>
    <?php
}

// Tarjeta KPI de colores (mismo estilo de SB Admin)
function tarjeta_kpi(string $titulo, $valor, string $color, string $icono): string
{
    return '<div class="col-xl-3 col-md-6"><div class="card bg-' . e($color) . ' text-white mb-4">'
        . '<div class="card-body d-flex justify-content-between align-items-center">'
        . '<div><div class="small">' . e($titulo) . '</div><div class="fs-3 fw-bold">' . e($valor) . '</div></div>'
        . '<i class="fas ' . e($icono) . ' fa-2x opacity-50"></i></div></div></div>';
}

// Badge de color según el estado del incidente
function badge_estado(string $estado): string
{
    $colores = ["Activo" => "danger", "En Progreso" => "warning text-dark", "Pausa" => "secondary", "Cerrado" => "success"];
    return '<span class="badge bg-' . ($colores[$estado] ?? "light text-dark") . '">' . e($estado) . '</span>';
}
