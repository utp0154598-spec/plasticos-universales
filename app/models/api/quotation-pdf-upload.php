<?php
/**
 * API: Guardar PDF de cotizacion
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('html_errors', '0');

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_SESSION['user_id'])) {
        ob_clean();
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'No autenticado']);
        ob_end_flush();
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Metodo no permitido']);
        ob_end_flush();
        exit;
    }

    if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Archivo PDF requerido']);
        ob_end_flush();
        exit;
    }

    $quoteId = isset($_POST['quoteId']) ? intval($_POST['quoteId']) : 0;
    if ($quoteId <= 0) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'quoteId requerido']);
        ob_end_flush();
        exit;
    }

    $fileName = $_POST['fileName'] ?? $_FILES['pdf']['name'] ?? '';
    $fileName = basename($fileName);
    $fileName = preg_replace('/[^A-Za-z0-9_.-]/', '_', $fileName);
    if (strtolower(substr($fileName, -4)) !== '.pdf') {
        $fileName .= '.pdf';
    }

    $uploadsDir = realpath(__DIR__ . '/../../../uploads/cotizaciones');
    if (!$uploadsDir) {
        $uploadsDir = __DIR__ . '/../../../uploads/cotizaciones';
        if (!is_dir($uploadsDir)) {
            if (!mkdir($uploadsDir, 0775, true)) {
                throw new Exception('No se pudo crear la carpeta de PDFs');
            }
        }
    }

    $destination = rtrim($uploadsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;
    if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $destination)) {
        throw new Exception('No se pudo guardar el PDF');
    }

    $baseDir = realpath(__DIR__ . '/../../');
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }
    require_once $baseDir . '/config/database.php';
    require_once $baseDir . '/models/QuotationModel.php';

    $model = new QuotationModel();
    $relativePath = '/intranet/uploads/cotizaciones/' . $fileName;
    $updated = $model->updatePdfInfo($quoteId, $fileName, $relativePath);
    if (!$updated) {
        throw new Exception('No se pudo actualizar la cotizacion con el PDF');
    }

    ob_clean();
    echo json_encode([
        'ok' => true,
        'fileName' => $fileName,
        'path' => '/intranet/uploads/cotizaciones/' . $fileName
    ]);

} catch (Exception $e) {
    error_log('Error en quotation-pdf-upload.php: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
}

ob_end_flush();
?>
