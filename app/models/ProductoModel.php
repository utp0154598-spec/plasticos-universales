<?php
class ProductoModel {
    private $conn;
    private $table = 'productos';
    private $engine = null; 

    public function __construct($db) {
        $this->conn = $db;
        if (is_object($db)) {
            $className = get_class($db);
            $this->engine = (strpos($className, 'mysqli') !== false) ? 'mysqli' : 'pdo';
        }
    }

    private function query($sql, $params = []) {
        try {
            if ($this->engine === 'mysqli') {
                if (empty($params)) {
                    $res = $this->conn->query($sql);
                    $data = [];
                    if ($res) while ($row = $res->fetch_assoc()) $data[] = $row;
                    return $data;
                } else {
                    $stmt = $this->conn->prepare($sql);
                    $types = str_repeat('s', count($params)); 
                    $stmt->bind_param($types, ...$params);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $data = [];
                    if ($res) while ($row = $res->fetch_assoc()) $data[] = $row;
                    return $data;
                }
            } else {
                $stmt = $this->conn->prepare($sql);
                $stmt->execute($params);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) { return []; }
    }

    public function obtenerTodos() {
        return $this->query("SELECT * FROM " . $this->table . " ORDER BY id_producto DESC");
    }

    public function obtenerPorId($id) {
        $res = $this->query("SELECT * FROM " . $this->table . " WHERE id_producto = ?", [$id]);
        return $res[0] ?? null;
    }
	
	public function obtenerPorTipo($tipo) {
    // Usamos tipo_inventario para filtrar
    $sql = "SELECT * FROM " . $this->table . " WHERE tipo_inventario = ? ORDER BY nombre ASC";
    if ($this->engine === 'mysqli') {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $tipo);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while($row = $res->fetch_assoc()) $data[] = $row;
        return $data;
    } else {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tipo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

    /**
     * FUNCIÓN PARA AGREGAR PRODUCTOS GENERALES (Materia Prima / Refacción)
     */
    public function agregar($nombre, $descripcion, $categoria, $stock_actual, $stock_minimo, $codigo_qr, $tipo_inventario = 'Refacción') {
        $query = "INSERT INTO " . $this->table . " (nombre, descripcion, categoria, stock_actual, stock_minimo, codigo_qr, tipo_inventario) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stock_actual = (int)$stock_actual;
        $stock_minimo = (int)$stock_minimo;
        
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("sssiiss", $nombre, $descripcion, $categoria, $stock_actual, $stock_minimo, $codigo_qr, $tipo_inventario);
            if ($stmt->execute()) return $this->conn->insert_id;
        } else {
            if ($stmt->execute([$nombre, $descripcion, $categoria, $stock_actual, $stock_minimo, $codigo_qr, $tipo_inventario])) return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * FUNCIÓN NUEVA: AGREGAR HERRAMIENTA (Soporta Marca, Modelo, Serie y Ubicación)
     */
    public function agregarHerramienta($nombre, $descripcion, $categoria, $stock_actual, $stock_minimo, $codigo_qr, $marca, $modelo, $serie, $ubicacion) {
        $query = "INSERT INTO " . $this->table . " 
                 (nombre, descripcion, categoria, stock_actual, stock_minimo, codigo_qr, tipo_inventario, marca, modelo, serie, ubicacion_exacta) 
                 VALUES (?, ?, ?, ?, ?, ?, 'Herramienta', ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stock_actual = (int)$stock_actual;
        $stock_minimo = (int)$stock_minimo;

        if ($this->engine === 'mysqli') {
            $stmt->bind_param("sssiissssss", $nombre, $descripcion, $categoria, $stock_actual, $stock_minimo, $codigo_qr, $marca, $modelo, $serie, $ubicacion);
            if ($stmt->execute()) return $this->conn->insert_id;
        } else {
            if ($stmt->execute([$nombre, $descripcion, $categoria, $stock_actual, $stock_minimo, $codigo_qr, $marca, $modelo, $serie, $ubicacion])) return $this->conn->lastInsertId();
        }
        return false;
    }
	
    public function actualizarStock($id, $nuevo_stock) {
        $query = "UPDATE " . $this->table . " SET stock_actual = ? WHERE id_producto = ?";
        $stmt = $this->conn->prepare($query);
        $nuevo_stock = (int)$nuevo_stock;
        $id = (int)$id;

        if ($this->engine === 'mysqli') {
            $stmt->bind_param("ii", $nuevo_stock, $id);
            $result = $stmt->execute();
        } else {
            $result = $stmt->execute([$nuevo_stock, $id]);
        }
        
        // Ejecutar alerta
        $this->verificarYAlertarStock($id, $nuevo_stock);
        return $result;
    }

        // Busca la función actualizar y reemplázala por esta versión que acepta Array
    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->table . " SET 
                  nombre = ?, 
                  descripcion = ?, 
                  categoria = ?, 
                  stock_minimo = ?, 
                  tipo_inventario = ?,
                  marca = ?,
                  modelo = ?,
                  serie = ?,
                  ubicacion_exacta = ?,
                  estado_herramienta = ?
                  WHERE id_producto = ?";
        
        $stmt = $this->conn->prepare($query);
        $params = [
            $datos['nombre'],
            $datos['descripcion'],
            $datos['categoria'],
            $datos['stock_minimo'],
            $datos['tipo_inventario'],
            $datos['marca'] ?? null,
            $datos['modelo'] ?? null,
            $datos['serie'] ?? null,
            $datos['ubicacion_exacta'] ?? null,
            $datos['estado_herramienta'] ?? 'Disponible',
            $id
        ];

        if ($this->engine === 'mysqli') {
            $stmt->bind_param("sssissssssi", ...$params);
            return $stmt->execute();
        } else {
            return $stmt->execute($params);
        }
    }

    public function obtenerPorQR($codigo_qr) {
        $codigo_qr = trim($codigo_qr);
        // El SELECT * garantiza que si obtienes una herramienta, traerá Marca/Modelo automágicamente
        $row = $this->query("SELECT * FROM " . $this->table . " WHERE codigo_qr = ?", [$codigo_qr])[0] ?? null;
        if ($row) return $row;
        if (is_numeric($codigo_qr)) {
            $row = $this->query("SELECT * FROM " . $this->table . " WHERE id_producto = ?", [$codigo_qr])[0] ?? null;
        }
        return $row;
    }

    private function verificarYAlertarStock($id_producto, $nuevo_stock) {
        $prod = $this->obtenerPorId($id_producto);
        if ($prod && strcasecmp($prod['tipo_inventario'] ?? '', 'Refacción') == 0) {
            if ($nuevo_stock <= (int)$prod['stock_minimo']) {
                $this->enviarAlertaWhatsApp($prod['nombre'], $nuevo_stock, $prod['stock_minimo']);
            }
        }
    }
	
	    // Esta función permite traer todo lo que NO sea una herramienta
    public function obtenerAlmacenGeneral() {
        $sql = "SELECT * FROM " . $this->table . " 
                WHERE tipo_inventario != 'Herramienta' 
                OR tipo_inventario IS NULL 
                ORDER BY nombre ASC";
        
        return $this->query($sql);
    }

    private function enviarAlertaWhatsApp($nombre_producto, $stock_actual, $stock_minimo) {
        $telefono = "5215639264976"; 
        $apikey = "7280345"; 

        if (empty($telefono) || $telefono === "521XXXXXXXXXX") return; 

        $mensaje = "⚠️ *ALERTA DE STOCK BAJO*\n\n";
        $mensaje .= "La refaccion: *{$nombre_producto}* tiene stock bajo.\n";
        $mensaje .= "Stock actual: {$stock_actual} (Minimo: {$stock_minimo})\n\n";
        $mensaje .= "Almacen - Plasticos Universales";

        $url = "https://api.callmebot.com/whatsapp.php?phone=" . urlencode($telefono) . "&text=" . urlencode($mensaje) . "&apikey=" . urlencode($apikey);
        
        try {
            $context = stream_context_create(['http' => ['timeout' => 5]]);
            @file_get_contents($url, false, $context);
        } catch (Exception $e) {}
    }
}