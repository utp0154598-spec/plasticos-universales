<?php
/**
 * API: Guardar cliente
 */
// Evitar que PHP imprima warnings/notices que rompan JSON
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Iniciar buffer para evitar salidas antes del header
ob_start();

session_start();

header('Content-Type: application/json; charset=utf-8');

try {
    $baseDir = realpath(__DIR__ . '/../../');
    
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }
    
    require_once $baseDir . '/config/app.php';
    require_once $baseDir . '/config/database.php';
    require_once $baseDir . '/models/CustomerModel.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        ob_end_flush();
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    // Normalizar nombres de campos (JavaScript envía en inglés, convertir a español)
    $nombre = $input['name'] ?? $input['nombre'] ?? '';
    $email = $input['email'] ?? '';
    $telefono = $input['phone'] ?? $input['telefono'] ?? '';
    $direccion = $input['address'] ?? $input['direccion'] ?? '';
    $company = $input['company'] ?? $input['empresa'] ?? null;
    $contactName = $input['contactName'] ?? $input['nombre_contacto'] ?? $input['contacto'] ?? null;
    $notes = $input['notes'] ?? $input['notas'] ?? null;

    if (empty($nombre)) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Nombre requerido']);
        ob_end_flush();
        exit;
    }

    $model = new CustomerModel();

    ob_clean();
    
    if (isset($input['id']) && $input['id']) {
        // Actualizar cliente existente
        $success = $model->update(
            $input['id'],
            $nombre,
            $email,
            $telefono,
            $direccion,
            $contactName
        );
        
        if ($success) {
            $customer = $model->getById($input['id']);
            echo json_encode([
                'ok' => true,
                'client' => $customer,
                'message' => 'Cliente actualizado'
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error al actualizar']);
        }
    } else {
        // NUEVO: Crear cliente SOLO SI NO EXISTE POR EMAIL (evita duplicados)
        $customerId = $model->createIfNotExists(
            $nombre,
            $email,
            $telefono,
            $direccion,
            $company,
            $contactName,
            $notes
        );
        
        if ($customerId) {
            $customer = $model->getById($customerId);
            echo json_encode([
                'ok' => true,
                'client' => $customer,
                'message' => 'Cliente guardado (creado o existente)'
            ]);
        } else {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Error al crear cliente: datos incompletos']);
        }
    }
    
} catch (Exception $e) {
    error_log("Error en client-save.php: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
}

ob_end_flush();
?>
