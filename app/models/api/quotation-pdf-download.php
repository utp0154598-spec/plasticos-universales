<?php
/**
 * API: Descargar PDF de cotizacion (solo administrador)
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('html_errors', '0');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../middlewares/role.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo 'No autenticado';
    exit;
}

// Solo administrador (role_id == 1)
if (!has_role(1)) {
    http_response_code(403);
    echo 'No autorizado';
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/QuotationModel.php';

$quoteId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($quoteId <= 0) {
    http_response_code(400);
    echo 'ID requerido';
    exit;
}

$model = new QuotationModel();
$quote = $model->getById($quoteId);
if (!$quote || empty($quote['pdf_file'])) {
    http_response_code(404);
    echo 'No encontrado';
    exit;
}

$file = basename($quote['pdf_file']);
$baseDir = realpath(__DIR__ . '/../../../uploads/cotizaciones');
if (!$baseDir) {
    http_response_code(404);
    echo 'No encontrado';
    exit;
}

$fullPath = $baseDir . DIRECTORY_SEPARATOR . $file;
if (!file_exists($fullPath)) {
    http_response_code(404);
    echo 'No encontrado';
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $file . '"');
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
?>
