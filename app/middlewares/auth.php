<?php
// app/middlewares/auth.php
// Middleware simple para proteger vistas/entradas que pueden ser accedidas directamente.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no hay usuario autenticado, redirigimos al inicio/login
if (!isset($_SESSION['user_id'])) {
    // Redirigir al root del panel
    header('Location: /intranet/');
    exit;
}

// Opcional: puede añadirse aquí la comprobación de permisos por rol
?>
