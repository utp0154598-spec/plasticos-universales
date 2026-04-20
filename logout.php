<?php
/**
 * logout.php - Archivo de redirección para logout
 * Redirige a la ruta correcta /intranet/logout manejada por web.php
 */

// Redirigir a la ruta correcta manejada por el router
$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$basePath = $scriptDir === '/' || $scriptDir === '.' ? '' : rtrim(str_replace('\\', '/', $scriptDir), '/');

header('Location: ' . $basePath . '/logout');
exit;
