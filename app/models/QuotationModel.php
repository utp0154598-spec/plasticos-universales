<?php
require_once __DIR__ . '/../config/database.php';

class QuotationModel {
    private $conn;
    private $table = 'quotations';
    private $hasActivoColumn = null;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        $this->ensureActivoColumn();
    }

    private function hasActivoColumn() {
        if ($this->hasActivoColumn !== null) {
            return $this->hasActivoColumn;
        }

        try {
            $stmt = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'activo'");
            $this->hasActivoColumn = (bool)$stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->hasActivoColumn = false;
        }

        return $this->hasActivoColumn;
    }

    private function ensureActivoColumn() {
        if ($this->hasActivoColumn()) {
            return;
        }

        try {
            $sql = "ALTER TABLE {$this->table} ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1";
            $this->conn->exec($sql);
            $this->hasActivoColumn = true;
        } catch (PDOException $e) {
            $this->hasActivoColumn = false;
            error_log('QuotationModel::ensureActivoColumn: ' . $e->getMessage());
        }
    }

    private function buildStatusWhereClause($status = 'active') {
        if (!$this->hasActivoColumn()) {
            return '1=1';
        }

        if ($status === 'inactive') {
            return 'q.activo = 0';
        }

        if ($status === 'all') {
            return '1=1';
        }

        return 'COALESCE(q.activo, 1) = 1';
    }

    /**
     * Obtener todas las cotizaciones
     */
    public function getAll($status = 'active') {
        try {
            $whereStatus = $this->buildStatusWhereClause($status);
            $sql = "SELECT q.*, c.nombre AS client_name FROM {$this->table} q LEFT JOIN customers c ON q.client_id = c.customer_id WHERE {$whereStatus} ORDER BY q.created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $quotations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Procesar cada cotización
            foreach ($quotations as &$q) {
                // Si tiene columna products (nueva), usarla
                if (!empty($q['products'])) {
                    $q['products'] = json_decode($q['products'], true);
                    // Reconstruir 'results' como agregado de todos los productos
                    $this->aggregateProductResults($q);
                } else {
                    // Cotización antigua con columnas individuales
                    $q['products'] = [];
                    $q['results'] = [
                        'weightPerBagGrams' => $q['weight_per_bag_grams'] ?? 0,
                        'weightPerBagKg' => $q['weight_per_bag_kg'] ?? 0,
                        'costPerBag' => $q['cost_per_bag'] ?? 0,
                        'costPerTotalBags' => $q['cost_per_total_bags'] ?? 0,
                        'totalWeightKg' => $q['total_weight_kg'] ?? 0
                    ];
                }
            }
            
            return $quotations;
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::getAll: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener cotización por ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT q.*, c.nombre AS client_name FROM {$this->table} q LEFT JOIN customers c ON q.client_id = c.customer_id WHERE q.id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $quotation = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($quotation) {
                // Si tiene columna products (nueva), usarla
                if (!empty($quotation['products'])) {
                    $quotation['products'] = json_decode($quotation['products'], true);
                    $this->aggregateProductResults($quotation);
                } else {
                    // Cotización antigua
                    $quotation['products'] = [];
                    $quotation['results'] = [
                        'weightPerBagGrams' => $quotation['weight_per_bag_grams'] ?? 0,
                        'weightPerBagKg' => $quotation['weight_per_bag_kg'] ?? 0,
                        'costPerBag' => $quotation['cost_per_bag'] ?? 0,
                        'costPerTotalBags' => $quotation['cost_per_total_bags'] ?? 0,
                        'totalWeightKg' => $quotation['total_weight_kg'] ?? 0
                    ];
                }
            }
            
            return $quotation;
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::getById: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Actualiza la ruta y nombre del PDF almacenado
     */
    public function updatePdfInfo($id, $pdfFile, $pdfPath) {
        try {
            $sql = "UPDATE {$this->table} SET pdf_file = :pdf_file, pdf_path = :pdf_path, updated_at = NOW() WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':pdf_file', $pdfFile, PDO::PARAM_STR);
            $stmt->bindParam(':pdf_path', $pdfPath, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::updatePdfInfo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener cotizaciones por cliente
     */
    public function getByClientId($clientId, $status = 'active') {
        try {
            $whereStatus = $this->buildStatusWhereClause($status);
            $sql = "SELECT q.*, c.nombre AS client_name FROM {$this->table} q LEFT JOIN customers c ON q.client_id = c.customer_id WHERE q.client_id = :client_id AND {$whereStatus} ORDER BY q.created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':client_id', $clientId, PDO::PARAM_INT);
            $stmt->execute();
            $quotations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Procesar cada cotización
            foreach ($quotations as &$q) {
                if (!empty($q['products'])) {
                    $q['products'] = json_decode($q['products'], true);
                    $this->aggregateProductResults($q);
                } else {
                    $q['products'] = [];
                    $q['results'] = [
                        'weightPerBagGrams' => $q['weight_per_bag_grams'] ?? 0,
                        'weightPerBagKg' => $q['weight_per_bag_kg'] ?? 0,
                        'costPerBag' => $q['cost_per_bag'] ?? 0,
                        'costPerTotalBags' => $q['cost_per_total_bags'] ?? 0,
                        'totalWeightKg' => $q['total_weight_kg'] ?? 0
                    ];
                }
            }
            
            return $quotations;
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::getByClientId: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Agregar resultados agregados de todos los productos
     */
    private function aggregateProductResults(&$quotation) {
        $totalWeightKg = 0;
        $totalCost = 0;
        
        foreach ($quotation['products'] as $product) {
            if (isset($product['results'])) {
                $totalWeightKg += $product['results']['totalWeightKg'] ?? 0;
                $totalCost += $product['results']['costPerTotalBags'] ?? 0;
            }
        }
        
        $quotation['results'] = [
            'totalWeightKg' => $totalWeightKg,
            'costPerTotalBags' => $totalCost,
            'weightPerBagGrams' => 0, // No aplicable para múltiples productos
            'weightPerBagKg' => 0,
            'costPerBag' => 0
        ];
    }

    /**
     * Crear nueva cotización con múltiples productos
     */
    public function create($clientId, $quoteNumber, $quoteNotes, $products) {
        try {
            // Convertir array de productos a JSON
            $productsJson = json_encode($products);
            
            $sql = "INSERT INTO {$this->table} 
                    (client_id, quote_number, quote_notes, products, created_at, updated_at)
                    VALUES (:client_id, :quote_number, :quote_notes, :products, NOW(), NOW())";
            
            $stmt = $this->conn->prepare($sql);
            
            $stmt->bindParam(':client_id', $clientId, PDO::PARAM_INT);
            $stmt->bindParam(':quote_number', $quoteNumber, PDO::PARAM_STR);
            $stmt->bindParam(':quote_notes', $quoteNotes, PDO::PARAM_STR);
            $stmt->bindParam(':products', $productsJson, PDO::PARAM_STR);
            
            if (!$stmt->execute()) {
                $errorInfo = $stmt->errorInfo();
                error_log("SQL Error al insertar cotización: " . json_encode($errorInfo));
                error_log("Datos que se intentaron insertar: clientId=$clientId, quoteNumber=$quoteNumber");
                return false;
            }
            
            return $this->conn->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::create - PDOException: " . $e->getMessage() . " | SQLSTATE: " . $e->getCode());
            error_log("Datos: clientId=$clientId, quoteNumber=$quoteNumber");
            return false;
        }
    }

    /**
     * Obtener el próximo número de cotización
     */
    public function getNextQuoteNumber() {
        try {
            $sql = "SELECT MAX(CAST(SUBSTRING(quote_number, 5) AS UNSIGNED)) as max_num FROM {$this->table} WHERE quote_number LIKE 'COT-%'";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $nextNum = ($result['max_num'] ?? 0) + 1;
            return 'COT-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::getNextQuoteNumber: " . $e->getMessage());
            return 'COT-001';
        }
    }

    /**
     * Eliminar cotización (soft delete)
     */
    public function delete($id) {
        try {
            if (!$this->hasActivoColumn()) {
                error_log('QuotationModel::delete: no existe columna activo para soft delete');
                return false;
            }

            $sql = "UPDATE {$this->table} SET activo = 0, updated_at = NOW() WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::delete: " . $e->getMessage());
            return false;
        }
    }

    public function activate($id) {
        try {
            if (!$this->hasActivoColumn()) {
                error_log('QuotationModel::activate: no existe columna activo');
                return false;
            }

            $sql = "UPDATE {$this->table} SET activo = 1, updated_at = NOW() WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::activate: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Duplicar cotización
     */
    public function duplicate($id) {
        try {
            // Obtener la cotización original
            $original = $this->getById($id);
            if (!$original) return false;

            // Crear nueva cotización con el mismo contenido pero nuevo número
            $nextQuote = $this->getNextQuoteNumber();
            
            // Si tiene productos (nueva estructura)
            if (!empty($original['products']) && is_array($original['products'])) {
                return $this->create(
                    $original['client_id'],
                    $nextQuote,
                    $original['quote_notes'],
                    $original['products']
                );
            } else {
                // Cotización antigua - duplicar con columnas individuales
                $sql = "INSERT INTO {$this->table} 
                        (client_id, quote_number, quote_notes, width, length, gauge, price, price_mode, unit_type, quantity, 
                         weight_per_bag_grams, weight_per_bag_kg, cost_per_bag, cost_per_total_bags, total_weight_kg, created_at, updated_at)
                        VALUES (:client_id, :quote_number, :quote_notes, :width, :length, :gauge, :price, :price_mode, :unit_type, :quantity, 
                                :weight_per_bag_grams, :weight_per_bag_kg, :cost_per_bag, :cost_per_total_bags, :total_weight_kg, NOW(), NOW())";
                
                $stmt = $this->conn->prepare($sql);
                
                // Extraer valores para evitar error de bindParam con expresiones
                $weightPerBagGrams = isset($original['weight_per_bag_grams']) ? $original['weight_per_bag_grams'] : 0;
                $weightPerBagKg = isset($original['weight_per_bag_kg']) ? $original['weight_per_bag_kg'] : 0;
                $costPerBag = isset($original['cost_per_bag']) ? $original['cost_per_bag'] : 0;
                $costPerTotalBags = isset($original['cost_per_total_bags']) ? $original['cost_per_total_bags'] : 0;
                $totalWeightKg = isset($original['total_weight_kg']) ? $original['total_weight_kg'] : 0;
                
                $stmt->bindParam(':client_id', $original['client_id'], PDO::PARAM_INT);
                $stmt->bindParam(':quote_number', $nextQuote, PDO::PARAM_STR);
                $stmt->bindParam(':quote_notes', $original['quote_notes'], PDO::PARAM_STR);
                $stmt->bindParam(':width', $original['width'], PDO::PARAM_STR);
                $stmt->bindParam(':length', $original['length'], PDO::PARAM_STR);
                $stmt->bindParam(':gauge', $original['gauge'], PDO::PARAM_STR);
                $stmt->bindParam(':price', $original['price'], PDO::PARAM_STR);
                $stmt->bindParam(':price_mode', $original['price_mode'], PDO::PARAM_STR);
                $stmt->bindParam(':unit_type', $original['unit_type'], PDO::PARAM_STR);
                $stmt->bindParam(':quantity', $original['quantity'], PDO::PARAM_INT);
                $stmt->bindValue(':weight_per_bag_grams', $weightPerBagGrams, PDO::PARAM_STR);
                $stmt->bindValue(':weight_per_bag_kg', $weightPerBagKg, PDO::PARAM_STR);
                $stmt->bindValue(':cost_per_bag', $costPerBag, PDO::PARAM_STR);
                $stmt->bindValue(':cost_per_total_bags', $costPerTotalBags, PDO::PARAM_STR);
                $stmt->bindValue(':total_weight_kg', $totalWeightKg, PDO::PARAM_STR);
                
                if ($stmt->execute()) {
                    return $this->conn->lastInsertId();
                }
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::duplicate: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar una cotización existente
     */
    public function update($id, $data) {
        try {
            $updateFields = [];
            $params = [':id' => [$id, PDO::PARAM_INT]];
            
            if (isset($data['client_id'])) {
                $updateFields[] = 'client_id = :client_id';
                $params[':client_id'] = [$data['client_id'], PDO::PARAM_INT];
            }
            
            if (isset($data['quote_number'])) {
                $updateFields[] = 'quote_number = :quote_number';
                $params[':quote_number'] = [$data['quote_number'], PDO::PARAM_STR];
            }
            
            if (isset($data['quote_notes'])) {
                $updateFields[] = 'quote_notes = :quote_notes';
                $params[':quote_notes'] = [$data['quote_notes'], PDO::PARAM_STR];
            }
            
            if (isset($data['products'])) {
                $updateFields[] = 'products = :products';
                $params[':products'] = [$data['products'], PDO::PARAM_STR];
            }
            
            if (empty($updateFields)) {
                return false;
            }
            
            $updateFields[] = 'updated_at = NOW()';
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $updateFields) . " WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value[0], $value[1]);
            }
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en QuotationModel::update: " . $e->getMessage());
            return false;
        }
    }
}
?>
