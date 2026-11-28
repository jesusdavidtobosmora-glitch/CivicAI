<?php
// Entrada del proyecto: si hay sesión va al panel de su rol; si no, al login.
session_start();
header("Location: " . (isset($_SESSION["id_usuario"]) ? "dashboard.php" : "pages/auth/login.php"));
exit;
