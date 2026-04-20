<?php
/**
 * API: Actualizar una cotización
 */
// Evitar que PHP imprima warnings/notices que rompan JSON
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('html_errors', '0');

// Iniciar buffer para evitar salidas antes del header
ob_start();

// Convertir warnings/notices en excepciones para responder JSON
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
    require_once $baseDir . '/models/QuotationModel.php';
    require_once $baseDir . '/models/CustomerModel.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        ob_end_flush();
        exit;
    }

    $rawInput = file_get_contents('php://input');
    
    if (empty($rawInput)) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'No se recibieron datos']);
        ob_end_flush();
        exit;
    }
    
    $input = json_decode($rawInput, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'JSON inválido: ' . json_last_error_msg()]);
        ob_end_flush();
        exit;
    }
    
    if (!isset($input['id']) || !isset($input['products']) || empty($input['products'])) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'ID y productos son requeridos']);
        ob_end_flush();
        exit;
    }

    ob_clean();

    $quotationModel = new QuotationModel();
    $customerModel = new CustomerModel();
    
    // Obtener cotización original
    $existingQuotation = $quotationModel->getById($input['id']);
    if (!$existingQuotation) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Cotización no encontrada']);
        ob_end_flush();
        exit;
    }
    
    // Procesar productos
    $processedProducts = [];
    foreach ($input['products'] as $idx => $product) {
        $bagType = trim((string)($product['bagType'] ?? ''));
        if ($bagType === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'El tipo de bolsa es obligatorio en todos los productos']);
            ob_end_flush();
            exit;
        }

        $processedProducts[] = [
            'width' => (float)($product['width'] ?? 0),
            'length' => (float)($product['length'] ?? 0),
            'gauge' => (int)($product['gauge'] ?? 0),
            'price' => (float)($product['price'] ?? 0),
            'priceMode' => $product['priceMode'] ?? 'kg',
            'unitType' => $product['unitType'] ?? 'cm',
            'measureMode' => $product['measureMode'] ?? 'standard',
            'quantity' => (int)($product['quantity'] ?? 1),
            'fuelle' => (float)($product['fuelle'] ?? 0),
            'bagType' => $bagType,
            'results' => $product['results'] ?? []
        ];
    }
    
    // Actualizar cotización
    $updated = $quotationModel->update($input['id'], [
        'client_id' => $input['clientId'] ?? $existingQuotation['client_id'],
        'quote_number' => $input['quoteNumber'] ?? $existingQuotation['quote_number'],
        'quote_notes' => $input['quoteNotes'] ?? '',
        'products' => json_encode($processedProducts)
    ]);
    
    if (!$updated) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Error al actualizar cotización']);
        ob_end_flush();
        exit;
    }
    
    // Obtener cotización actualizada
    $updatedQuotation = $quotationModel->getById($input['id']);
    $client = $customerModel->getById($updatedQuotation['client_id']);
    
    // Calcular totales
    $totalWeightKg = 0;
    $totalCost = 0;
    foreach ($processedProducts as $product) {
        if (isset($product['results'])) {
            $totalWeightKg += $product['results']['totalWeightKg'] ?? 0;
            $totalCost += $product['results']['costPerTotalBags'] ?? 0;
        }
    }
    
    $response = [
        'ok' => true,
        'quotation' => [
            'id' => $updatedQuotation['id'],
            'client_id' => $updatedQuotation['client_id'],
            'client_name' => $client['nombre'] ?? 'N/A',
            'client_email' => $client['email'] ?? '',
            'client_phone' => $client['telefono'] ?? '',
            'client_company' => $client['company'] ?? '',
            'quote_number' => $updatedQuotation['quote_number'],
            'quote_notes' => $updatedQuotation['quote_notes'],
            'products' => $processedProducts,
            'results' => [
                'totalWeightKg' => $totalWeightKg,
                'costPerTotalBags' => $totalCost,
                'weightPerBagGrams' => 0,
                'weightPerBagKg' => 0,
                'costPerBag' => 0
            ],
            'date' => date('d/m/Y H:i', strtotime($updatedQuotation['created_at'])),
            'created_at' => $updatedQuotation['created_at']
        ],
        'message' => 'Cotización actualizada exitosamente'
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Error en quotation-update.php: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

ob_end_flush();
?>
