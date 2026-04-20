<?php
/**
 * Configuración general de la intranet
 */

// Nombre de la aplicación
define('APP_NAME', 'Intranet Plásticos Universales');

// Detectar protocolo
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

// Host (localhost o dominio)
$host = $_SERVER['HTTP_HOST'];

// Carpeta base (local /intranet, prod vacío)
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$basePath = $scriptDir === '/' ? '' : $scriptDir;

// URL base final
define('APP_URL', $protocol . '://' . $host . $basePath);

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Configuración de errores (solo desarrollo)
ini_set('display_errors', 1);
error_reporting(E_ALL);
