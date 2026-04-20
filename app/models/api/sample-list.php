<?php
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('html_errors', '0');

ob_start();

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    $baseDir = realpath(__DIR__ . '/../../');
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }

    require_once $baseDir . '/config/app.php';
    require_once $baseDir . '/config/database.php';
    require_once $baseDir . '/models/SampleModel.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Metodo no permitido']);
        ob_end_flush();
        exit;
    }

    $model = new SampleModel();
    $samples = $model->getAll();

    ob_clean();
    echo json_encode([
        'ok' => true,
        'samples' => $samples
    ]);
} catch (Exception $e) {
    error_log('Error en sample-list.php: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

ob_end_flush();
