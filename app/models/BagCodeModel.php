<?php
require_once __DIR__ . '/../config/database.php';

class BagCodeModel {
    private $conn;
    private $hasMaterialInventoryTable;
    private $bagCodesInventoryColumns;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    private function hasMaterialInventoryTable() {
        if ($this->hasMaterialInventoryTable !== null) {
            return $this->hasMaterialInventoryTable;
        }

        try {
            $stmt = $this->conn->query("SHOW TABLES LIKE 'material_inventory'");
            $this->hasMaterialInventoryTable = (bool) $stmt->fetch(PDO::FETCH_NUM);
        } catch (Exception $e) {
            $this->hasMaterialInventoryTable = false;
        }

        return $this->hasMaterialInventoryTable;
    }

    private function hasBagCodesInventoryColumns() {
        if ($this->bagCodesInventoryColumns !== null) {
            return $this->bagCodesInventoryColumns;
        }

        try {
            $stmt = $this->conn->query("SHOW COLUMNS FROM bag_codes LIKE 'cantidad_disponible'");
            $hasDisponible = (bool) $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $this->conn->query("SHOW COLUMNS FROM bag_codes LIKE 'cantidad_reservada'");
            $hasReservada = (bool) $stmt->fetch(PDO::FETCH_ASSOC);

            $this->bagCodesInventoryColumns = $hasDisponible && $hasReservada;
        } catch (Exception $e) {
            $this->bagCodesInventoryColumns = false;
        }

        return $this->bagCodesInventoryColumns;
    }

    public function getAll() {
        $sql = "SELECT * FROM bag_codes WHERE activo = 1 ORDER BY codigo ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($bag_code_id) {
        $sql = "SELECT * FROM bag_codes WHERE bag_code_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $bag_code_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByCodigo($codigo) {
        $sql = "SELECT * FROM bag_codes WHERE codigo = :codigo AND activo = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($codigo, $descripcion, $tipo_bolsa, $medida, $ancho, $calibre, $espesor, $cantidad, $aditivos, $tipo_proceso, $unidad_medida = 'PIEZAS', $tipo_material = null, $largo = null, $peso_kg = null, $peso_unitario_g = null, $porcentaje_aditivo = null, $color = null, $porcentaje_color = null, $tipo_uso = null, $fuelle = null) {
        // Normalizar valores numéricos: convertir strings vacíos a NULL
        $ancho = ($ancho === '' || $ancho === null) ? null : floatval($ancho);
        $calibre = ($calibre === '' || $calibre === null) ? null : floatval($calibre);
        $espesor = ($espesor === '' || $espesor === null) ? null : floatval($espesor);
        $cantidad = ($cantidad === '' || $cantidad === null) ? null : intval($cantidad);
        $largo = ($largo === '' || $largo === null) ? null : floatval($largo);
        $peso_kg = ($peso_kg === '' || $peso_kg === null) ? null : floatval($peso_kg);
        $peso_unitario_g = ($peso_unitario_g === '' || $peso_unitario_g === null) ? null : floatval($peso_unitario_g);
        $porcentaje_aditivo = ($porcentaje_aditivo === '' || $porcentaje_aditivo === null) ? null : floatval($porcentaje_aditivo);
        $porcentaje_color = ($porcentaje_color === '' || $porcentaje_color === null) ? null : floatval($porcentaje_color);
        $fuelle = ($fuelle === '' || $fuelle === null) ? null : floatval($fuelle);
        
        $sql = "INSERT INTO bag_codes(codigo, descripcion, tipo_bolsa, medida, ancho, calibre, espesor, cantidad, aditivos, tipo_proceso, unidad_medida, tipo_material, largo, peso_kg, peso_unitario_g, porcentaje_aditivo, color, porcentaje_color, tipo_uso, fuelle) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt->execute([$codigo, $descripcion, $tipo_bolsa, $medida, $ancho, $calibre, $espesor, $cantidad, $aditivos, $tipo_proceso, $unidad_medida, $tipo_material, $largo, $peso_kg, $peso_unitario_g, $porcentaje_aditivo, $color, $porcentaje_color, $tipo_uso, $fuelle])) {
            $id = $this->conn->lastInsertId();
            if ($this->hasMaterialInventoryTable()) {
                try {
                    $this->conn->prepare("INSERT INTO material_inventory(bag_code_id, cantidad_disponible) VALUES (?, ?)")
                        ->execute([$id, $cantidad]);
                } catch (Exception $e) {
                    $this->hasMaterialInventoryTable = false;
                    if ($this->hasBagCodesInventoryColumns()) {
                        $this->updateInventory($id, $cantidad, 0);
                    }
                }
            } elseif ($this->hasBagCodesInventoryColumns()) {
                $this->updateInventory($id, $cantidad, 0);
            }
            return $id;
        }
        return false;
    }

    public function update($bag_code_id, $codigo, $descripcion, $tipo_bolsa, $medida, $ancho, $calibre, $espesor, $cantidad, $aditivos, $tipo_proceso, $unidad_medida = 'PIEZAS', $tipo_material = null, $largo = null, $peso_kg = null, $peso_unitario_g = null, $porcentaje_aditivo = null, $color = null, $porcentaje_color = null, $tipo_uso = null, $fuelle = null) {
        // Normalizar valores numéricos: convertir strings vacíos a NULL
        $ancho = ($ancho === '' || $ancho === null) ? null : floatval($ancho);
        $calibre = ($calibre === '' || $calibre === null) ? null : floatval($calibre);
        $espesor = ($espesor === '' || $espesor === null) ? null : floatval($espesor);
        $cantidad = ($cantidad === '' || $cantidad === null) ? null : intval($cantidad);
        $largo = ($largo === '' || $largo === null) ? null : floatval($largo);
        $peso_kg = ($peso_kg === '' || $peso_kg === null) ? null : floatval($peso_kg);
        $peso_unitario_g = ($peso_unitario_g === '' || $peso_unitario_g === null) ? null : floatval($peso_unitario_g);
        $porcentaje_aditivo = ($porcentaje_aditivo === '' || $porcentaje_aditivo === null) ? null : floatval($porcentaje_aditivo);
        $porcentaje_color = ($porcentaje_color === '' || $porcentaje_color === null) ? null : floatval($porcentaje_color);
        $fuelle = ($fuelle === '' || $fuelle === null) ? null : floatval($fuelle);
        
        $sql = "UPDATE bag_codes SET codigo=?, descripcion=?, tipo_bolsa=?, medida=?, ancho=?, calibre=?, espesor=?, cantidad=?, aditivos=?, tipo_proceso=?, unidad_medida=?, tipo_material=?, largo=?, peso_kg=?, peso_unitario_g=?, porcentaje_aditivo=?, color=?, porcentaje_color=?, tipo_uso=?, fuelle=? 
                WHERE bag_code_id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$codigo, $descripcion, $tipo_bolsa, $medida, $ancho, $calibre, $espesor, $cantidad, $aditivos, $tipo_proceso, $unidad_medida, $tipo_material, $largo, $peso_kg, $peso_unitario_g, $porcentaje_aditivo, $color, $porcentaje_color, $tipo_uso, $fuelle, $bag_code_id]);
    }

    public function delete($bag_code_id) {
        $sql = "UPDATE bag_codes SET activo = 0 WHERE bag_code_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$bag_code_id]);
    }

    public function getInventory($bag_code_id) {
        if ($this->hasMaterialInventoryTable()) {
            try {
                $sql = "SELECT * FROM material_inventory WHERE bag_code_id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(':id', $bag_code_id, PDO::PARAM_INT);
                $stmt->execute();
                $inventory = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($inventory) {
                    return $inventory;
                }
            } catch (Exception $e) {
                $this->hasMaterialInventoryTable = false;
            }
        }

        if ($this->hasBagCodesInventoryColumns()) {
            $sql = "SELECT bag_code_id, cantidad_disponible, cantidad_reservada FROM bag_codes WHERE bag_code_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $bag_code_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $bagCode = $this->getById($bag_code_id);
        if (!$bagCode) {
            return false;
        }

        return [
            'bag_code_id' => (int) $bag_code_id,
            'cantidad_disponible' => (int) ($bagCode['cantidad'] ?? 0),
            'cantidad_reservada' => 0,
        ];
    }

    public function updateInventory($bag_code_id, $cantidad_disponible, $cantidad_reservada = null) {
        if ($this->hasMaterialInventoryTable()) {
            try {
                if ($cantidad_reservada !== null) {
                    $sql = "UPDATE material_inventory SET cantidad_disponible = ?, cantidad_reservada = ? WHERE bag_code_id = ?";
                    $stmt = $this->conn->prepare($sql);
                    return $stmt->execute([$cantidad_disponible, $cantidad_reservada, $bag_code_id]);
                }

                $sql = "UPDATE material_inventory SET cantidad_disponible = ? WHERE bag_code_id = ?";
                $stmt = $this->conn->prepare($sql);
                return $stmt->execute([$cantidad_disponible, $bag_code_id]);
            } catch (Exception $e) {
                $this->hasMaterialInventoryTable = false;
            }
        }

        if ($this->hasBagCodesInventoryColumns()) {
            if ($cantidad_reservada !== null) {
                $sql = "UPDATE bag_codes SET cantidad_disponible = ?, cantidad_reservada = ? WHERE bag_code_id = ?";
                $stmt = $this->conn->prepare($sql);
                return $stmt->execute([$cantidad_disponible, $cantidad_reservada, $bag_code_id]);
            }

            $sql = "UPDATE bag_codes SET cantidad_disponible = ? WHERE bag_code_id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$cantidad_disponible, $bag_code_id]);
        }

        return false;
    }

    public function reserveMaterial($bag_code_id, $cantidad) {
        $inv = $this->getInventory($bag_code_id);
        if ($inv && $inv['cantidad_disponible'] >= $cantidad) {
            $nueva_disponible = $inv['cantidad_disponible'] - $cantidad;
            $nueva_reservada = $inv['cantidad_reservada'] + $cantidad;
            return $this->updateInventory($bag_code_id, $nueva_disponible, $nueva_reservada);
        }
        return false;
    }

    public function releaseMaterial($bag_code_id, $cantidad) {
        $inv = $this->getInventory($bag_code_id);
        if ($inv) {
            $nueva_disponible = $inv['cantidad_disponible'] + $cantidad;
            $nueva_reservada = max(0, $inv['cantidad_reservada'] - $cantidad);
            return $this->updateInventory($bag_code_id, $nueva_disponible, $nueva_reservada);
        }
        return false;
    }

    public function consumeReserved($bag_code_id, $cantidad) {
        // Consumir la reserva: disminuir solo cantidad_reservada (material ya tomado)
        $inv = $this->getInventory($bag_code_id);
        if ($inv && $inv['cantidad_reservada'] > 0) {
            $consumir = min($cantidad, $inv['cantidad_reservada']);
            $nueva_reservada = max(0, $inv['cantidad_reservada'] - $consumir);
            // No aumentamos cantidad_disponible al consumir
            return $this->updateInventory($bag_code_id, $inv['cantidad_disponible'], $nueva_reservada);
        }
        return false;
    }
}
