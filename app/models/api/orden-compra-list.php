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
    if (empty($_SESSION['user_id'])) {
        ob_clean();
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'No autenticado']);
        ob_end_flush();
        exit;
    }

    $baseDir = realpath(__DIR__ . '/../../');
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }

    require_once $baseDir . '/config/app.php';
    require_once $baseDir . '/config/database.php';
    require_once __DIR__ . '/../OrdenCompraModel.php';

    $model = new OrdenCompraModel();
    $orders = $model->getAll();
    $orders = array_slice($orders, 0, 5);

    ob_clean();
    echo json_encode(['ok' => true, 'orders' => $orders], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    error_log('Error en orden-compra-list.php: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor']);
}

ob_end_flush();