<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/QuotationModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';

class QuotationController {
    private $quotationModel;
    private $customerModel;

    public function __construct() {
        $this->quotationModel = new QuotationModel();
        $this->customerModel = new CustomerModel();
    }

    /**
     * Vista principal de cotizaciones
     */
    public function index() {
        // Obtener todas las cotizaciones
        $quotations = $this->quotationModel->getAll();
        
        // Enriquecer cotizaciones con datos de clientes
        foreach ($quotations as &$q) {
            $client = $this->customerModel->getById($q['client_id']);
            $q['client_name'] = $client['nombre'] ?? 'Cliente desconocido';
            $q['client_email'] = $client['email'] ?? '';
            $q['client_phone'] = $client['telefono'] ?? '';
            $q['client_company'] = $client['company'] ?? '';
            // results ya es un array reconstruido desde el modelo, no necesita json_decode
            // $q['results'] ya viene como array desde QuotationModel
            $q['date'] = date('d/m/Y H:i', strtotime($q['created_at']));
        }

        // Obtener próximo número de cotización
        $nextQuoteNumber = $this->quotationModel->getNextQuoteNumber();

        // Obtener clientes para el búsqueda
        $clients = $this->customerModel->getAll();
        $clientsJson = json_encode($clients);
        $quotationsJson = json_encode($quotations);

        // Cargar vista
        require __DIR__ . '/../../views/cotizaciones/index.php';
    }

    /**
     * API: Guardar cotización con múltiples productos
     */
    public function saveQuotation() {
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
                return;
            }

            // Leer JSON del input con mejor manejo de errores
            $rawInput = file_get_contents('php://input');
            
            if (empty($rawInput)) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'No se recibieron datos']);
                return;
            }
            
            $input = json_decode($rawInput, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'JSON inválido: ' . json_last_error_msg()]);
                return;
            }
            
            // Validar datos básicos
            if (!isset($input['quoteNumber'])) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'El número de cotización es requerido']);
                return;
            }
            
            // Validar que exista el array de productos
            if (!isset($input['products']) || !is_array($input['products']) || empty($input['products'])) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'Debe incluir al menos un producto']);
                return;
            }

            // LÓGICA MEJORADA: Buscar o crear cliente
            $clientId = null;
            $client = null;

            // Si se proporciona clientId, usarlo
            if (isset($input['clientId']) && !empty($input['clientId'])) {
                $client = $this->customerModel->getById($input['clientId']);
                if ($client) {
                    $clientId = $input['clientId'];
                }
            }

            // Si no se encontró cliente, intentar buscar o crear por datos de entrada
            if (!$clientId && isset($input['clientData'])) {
                $clientData = $input['clientData'];
                
                // Validar datos del cliente mínimos
                if (empty($clientData['nombre']) && empty($clientData['email'])) {
                    http_response_code(400);
                    echo json_encode(['ok' => false, 'error' => 'Se requiere al menos el nombre o email del cliente']);
                    return;
                }

                // Crear o buscar cliente existente
                $clientId = $this->customerModel->createIfNotExists(
                    $clientData['nombre'] ?? '',
                    $clientData['email'] ?? '',
                    $clientData['telefono'] ?? '',
                    $clientData['direccion'] ?? '',
                    $clientData['company'] ?? null,
                    $clientData['contactName'] ?? ($clientData['nombre_contacto'] ?? null),
                    $clientData['notes'] ?? null
                );

                if (!$clientId) {
                    http_response_code(400);
                    echo json_encode(['ok' => false, 'error' => 'Error al crear o validar cliente: datos incompletos']);
                    return;
                }

                $client = $this->customerModel->getById($clientId);
            }

            // Validar que finalmente tengamos un cliente
            if (!$clientId || !$client) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'No se proporcionó información válida del cliente']);
                return;
            }

            // Procesar cada producto
            $processedProducts = [];
            foreach ($input['products'] as $idx => $product) {
                // Validar que sea un array
                if (!is_array($product)) {
                    http_response_code(400);
                    echo json_encode(['ok' => false, 'error' => "Producto $idx no es un array válido"]);
                    return;
                }
                
                // Validar campos del producto
                $requiredFields = ['width', 'length', 'gauge', 'price', 'quantity', 'priceMode', 'unitType', 'bagType'];
                foreach ($requiredFields as $field) {
                    if (!isset($product[$field]) || $product[$field] === '' || $product[$field] === null) {
                        http_response_code(400);
                        echo json_encode(['ok' => false, 'error' => "Campo requerido faltante en producto: $field"]);
                        return;
                    }
                }

                $bagType = trim((string)($product['bagType'] ?? ''));
                if ($bagType === '') {
                    http_response_code(400);
                    echo json_encode(['ok' => false, 'error' => 'El tipo de bolsa es obligatorio en todos los productos']);
                    return;
                }
                
                // Calcular resultados para este producto
                try {
                    $results = $this->calculateBagResults(
                        $product['width'],
                        $product['length'],
                        $product['gauge'],
                        $product['price'],
                        $product['priceMode'],
                        $product['unitType'],
                        $product['quantity'],
                        $product['fuelle'] ?? 0  // NUEVO: pasar fuelle
                    );
                    
                    $processedProducts[] = [
                        'width' => $product['width'],
                        'length' => $product['length'],
                        'gauge' => $product['gauge'],
                        'price' => $product['price'],
                        'priceMode' => $product['priceMode'],
                        'unitType' => $product['unitType'],
                        'measureMode' => $product['measureMode'] ?? 'standard',
                        'quantity' => $product['quantity'],
                        'fuelle' => $product['fuelle'] ?? 0,
                        'bagType' => $bagType,
                        'results' => $results
                    ];
                } catch (Exception $calcException) {
                    http_response_code(400);
                    echo json_encode(['ok' => false, 'error' => 'Error al calcular resultados: ' . $calcException->getMessage()]);
                    return;
                }
            }

            // Guardar cotización con productos
            $quotationId = $this->quotationModel->create(
                $clientId,
                $input['quoteNumber'],
                $input['quoteNotes'] ?? '',
                $processedProducts
            );

            if (!$quotationId) {
                http_response_code(500);
                echo json_encode(['ok' => false, 'error' => 'Error al guardar cotización en la base de datos']);
                return;
            }

            // Calcular totales agregados
            $totalWeightKg = 0;
            $totalCost = 0;
            foreach ($processedProducts as $product) {
                if (isset($product['results'])) {
                    $totalWeightKg += $product['results']['totalWeightKg'] ?? 0;
                    $totalCost += $product['results']['costPerTotalBags'] ?? 0;
                }
            }

            // Construir respuesta
            $quotation = [
                'id' => $quotationId,
                'client_id' => $clientId,
                'client_name' => $client['nombre'],
                'client_email' => $client['email'],
                'client_phone' => $client['telefono'],
                'client_company' => $client['company'],
                'quote_number' => $input['quoteNumber'],
                'quote_notes' => $input['quoteNotes'] ?? '',
                'products' => $processedProducts,
                'results' => [
                    'totalWeightKg' => $totalWeightKg,
                    'costPerTotalBags' => $totalCost,
                    'weightPerBagGrams' => 0,
                    'weightPerBagKg' => 0,
                    'costPerBag' => 0
                ],
                'date' => date('d/m/Y H:i'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            echo json_encode([
                'ok' => true,
                'quotation' => $quotation,
                'message' => 'Cotización guardada exitosamente'
            ]);
        } catch (Exception $e) {
            error_log("Error en saveQuotation: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Desactivar cotización
     */
    public function deleteQuotation() {
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['id'])) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'ID requerido']);
                return;
            }

            $success = $this->quotationModel->delete($input['id']);

            echo json_encode([
                'ok' => $success,
                'message' => $success ? 'Cotización desactivada' : 'Error al desactivar'
            ]);
        } catch (Exception $e) {
            error_log("Error en deleteQuotation: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Activar cotización
     */
    public function activateQuotation() {
        header('Content-Type: application/json');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);

            if (!isset($input['id'])) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'ID requerido']);
                return;
            }

            $success = $this->quotationModel->activate($input['id']);

            echo json_encode([
                'ok' => $success,
                'message' => $success ? 'Cotización activada' : 'Error al activar'
            ]);
        } catch (Exception $e) {
            error_log("Error en activateQuotation: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Duplicar cotización
     */
    public function duplicateQuotation() {
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['id'])) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'ID requerido']);
                return;
            }

            $newId = $this->quotationModel->duplicate($input['id']);

            if (!$newId) {
                http_response_code(500);
                echo json_encode(['ok' => false, 'error' => 'Error al duplicar']);
                return;
            }

            $newQuotation = $this->quotationModel->getById($newId);
            $client = $this->customerModel->getById($newQuotation['client_id']);
            $newQuotation['client_name'] = $client['nombre'];
            $newQuotation['client_email'] = $client['email'];
            $newQuotation['client_phone'] = $client['telefono'];
            $newQuotation['client_company'] = $client['company'];
            // results ya viene como array desde el modelo, no necesita json_decode
            $newQuotation['date'] = date('d/m/Y H:i', strtotime($newQuotation['created_at']));

            echo json_encode([
                'ok' => true,
                'quotation' => $newQuotation,
                'message' => 'Cotización duplicada'
            ]);
        } catch (Exception $e) {
            error_log("Error en duplicateQuotation: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Buscar clientes por query
     */
    public function searchClients() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
            return;
        }

        $query = isset($_GET['q']) ? trim($_GET['q']) : '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

        try {
            $clients = $this->customerModel->searchByQuery($query, $limit);
            
            echo json_encode([
                'ok' => true,
                'clients' => $clients
            ]);
        } catch (Exception $e) {
            error_log("Error en QuotationController::searchClients: " . $e->getMessage());
            echo json_encode([
                'ok' => false,
                'error' => 'Error al buscar clientes',
                'clients' => []
            ]);
        }
    }

    /**
     * Función auxiliar: Calcular resultados de bolsa CON SOPORTE PARA FUELLE
     * 
     * @param float $width Ancho del plástico
     * @param float $length Largo del plástico
     * @param float $gauge Calibre en unidades de 0.00001 pulgadas (diezmilésimas)
     * @param float $price Precio por kg o por unidad
     * @param string $priceMode 'kg' o 'unit'
     * @param string $unitType 'cm', 'mm', 'in', 'ft'
     * @param int|float $quantity Cantidad: kilos si priceMode='kg', piezas si priceMode='unit'
     * @param float $fuelle Fuelle opcional en cm
     * @return array Resultados de cálculo
     */
    private function calculateBagResults($width, $length, $gauge, $price, $priceMode, $unitType, $quantity, $fuelle = 0) {
        // Constantes
        $INCH_TO_CM = 2.54;
        $GAUGE_TO_INCHES = 0.00001; // 1 unidad de gauge = 0.00001 pulgadas
        $GRAMS_PER_KG = 1000;
        $DENSITY = 0.92; // g/cm³ densidad del plástico
        
        // Tabla de conversión a cm
        $unitConversion = [
            'cm' => 1,
            'mm' => 0.1,
            'in' => 2.54,
            'ft' => 30.48
        ];

        // Convertir dimensiones a cm
        $widthCm = $width * $unitConversion[$unitType];
        $lengthCm = $length * $unitConversion[$unitType];
        $fuelleInCm = $fuelle * $unitConversion[$unitType]; // Convertir fuelle a cm si está en otra unidad

        // Convertir calibre a cm
        $gaugeInInches = $gauge * $GAUGE_TO_INCHES;
        $gaugeInCm = $gaugeInInches * $INCH_TO_CM;

        // Calcular volumen CON FUELLE OPCIONAL
        // volumen = ancho × (largo + fuelle) × 2 (dos caras) × espesor
        $volume = $widthCm * ($lengthCm + $fuelleInCm) * 2 * $gaugeInCm; // cm³

        // Calcular peso por bolsa: volumen × densidad
        $weightPerBagGrams = $volume * $DENSITY; // gramos
        $weightPerBagKg = $weightPerBagGrams / $GRAMS_PER_KG; // kilogramos

        // Calcular bolsas por kilogramo
        $bagsPerKg = ($weightPerBagGrams > 0) ? $GRAMS_PER_KG / $weightPerBagGrams : 0;

        // Calcular costo según el modo de precio
        // Si es por kilo: quantity es directamente kilos, total = kilos × precio por kilo
        // Si es por pieza: quantity es piezas, total = piezas × precio por pieza
        if ($priceMode === 'kg') {
            // quantity está en kilos, price es precio por kilo
            $costPerBag = $weightPerBagKg * $price;  // Precio de una bolsa (para referencia)
            $costPerTotalBags = $quantity * $price;  // Total: kilos × precio por kilo
            $totalWeightKg = $quantity;  // Directamente los kilos
        } else {
            // priceMode = 'unit', quantity es piezas
            $costPerBag = $price;  // Precio por pieza
            $costPerTotalBags = $quantity * $price;  // Total: piezas × precio por pieza
            $totalWeightKg = $weightPerBagKg * $quantity;  // Peso total de las piezas
        }

        return [
            'widthCm' => round($widthCm, 4),
            'lengthCm' => round($lengthCm, 4),
            'gaugeInInches' => round($gaugeInInches, 8),
            'gaugeInCm' => round($gaugeInCm, 8),
            'volume' => round($volume, 2),
            'weightPerBagGrams' => round($weightPerBagGrams, 4),
            'weightPerBagKg' => round($weightPerBagKg, 6),
            'bagsPerKg' => round($bagsPerKg, 2),
            'costPerBag' => round($costPerBag, 4),
            'costPerTotalBags' => round($costPerTotalBags, 2),
            'totalWeightKg' => round($totalWeightKg, 2)
        ];
    }
}
?>
