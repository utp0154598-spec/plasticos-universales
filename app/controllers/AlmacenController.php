<?php
require_once 'app/models/ProductoModel.php';
require_once 'app/models/MovimientoModel.php';

class AlmacenController
{
    private $productoModel;
    private $movimientoModel;
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
        $this->productoModel = new ProductoModel($this->db);
        $this->movimientoModel = new MovimientoModel($this->db);
    }

    // ==========================================
    // --- MUNDO ALMACÉN GENERAL (Refacciones) ---
    // ==========================================
    
    public function index() { 
        $tipo = $_GET['tipo'] ?? 'Refacción'; 
        include 'views/almacen/index.php'; 
    }

    public function agregar() {
        $tipo = $_GET['tipo'] ?? 'Refacción';
        include 'views/almacen/agregar.php';
    }
	
        // Esta es la función que faltaba para procesar el formulario de agregar.php
    public function procesarAgregar() {
        try {
            // Generamos un código QR único para el producto
            $prefijo = ($_POST['tipo_inventario'] === 'Materia Prima') ? 'MP-' : 'REF-';
            $codigo_qr = $prefijo . strtoupper(uniqid());

            // Capturamos los datos del POST
            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $categoria = $_POST['categoria'] ?? '';
            $stock_actual = $_POST['stock_actual'] ?? 0;
            $stock_minimo = $_POST['stock_minimo'] ?? 0;
            $tipo_inventario = $_POST['tipo_inventario'] ?? 'Refacción';

            // Llamamos al modelo para guardar
            $id = $this->productoModel->agregar(
                $nombre, 
                $descripcion, 
                $categoria, 
                $stock_actual, 
                $stock_minimo, 
                $codigo_qr, 
                $tipo_inventario
            );

            if ($id) {
                // Si se guardó, vamos al inventario con mensaje de éxito
                header("Location: index.php?controller=Almacen&action=index&success=1");
            } else {
                throw new Exception("No se pudo insertar el registro en la base de datos.");
            }
        } catch (Exception $e) {
            // Si hay error, regresamos con el mensaje de error
            header("Location: index.php?controller=Almacen&action=agregar&error=" . urlencode($e->getMessage()));
        }
        exit();
    }

    public function movimientos() { 
		$tipo = $_GET['tipo'] ?? 'Refacción';
		include 'views/almacen/movimientos.php'; 
	}
	
    public function historial() {
		$tipo = $_GET['tipo'] ?? 'Refacción';
        include 'views/almacen/historial.php'; 
    }

    // ==========================================
    // --- MUNDO HERRAMIENTAS (Separado) ---
    // ==========================================
    
    public function agregarHerramienta() {
        require_once __DIR__ . '/../../views/mantenimiento/agregar_herramienta.php';
    }

    // Esta es la función que pediste para el enlace de herramientas
    public function historial_herramientas() {
        include 'views/mantenimiento/historial_herramientas.php';
    }

    public function movimientos_herramienta() {
        // Asumiendo que crearás este archivo o usarás el unificado
        include 'views/mantenimiento/movimientos_herramienta.php';
    }

    // ==========================================
    // --- APIS DE DATOS (JSON) ---
    // ==========================================

   public function apiObtenerProductos() {
        ob_clean(); 
        header("Content-Type: application/json");
        
        $tipo = $_GET['tipo'] ?? null;
        if ($tipo === 'Refacción') {
            // Si el contexto es Refacción, traemos TODO lo del almacén general (Refacciones + Materia Prima)
            echo json_encode($this->productoModel->obtenerAlmacenGeneral());
        } elseif ($tipo === 'Herramienta') {
            echo json_encode($this->productoModel->obtenerPorTipo('Herramienta'));
        } else {
            // Si no hay tipo, traemos todo (aunque lo ideal es usar los filtros anteriores)
            echo json_encode($this->productoModel->obtenerTodos());
        }
    }

    public function apiGuardarProducto() {
        if (ob_get_length()) {
            ob_clean();
        }

        header("Content-Type: application/json");

        try {
            $tipoInventario = $_POST['tipo_inventario'] ?? 'Refacción';
            $prefijo = $tipoInventario === 'Materia Prima' ? 'MP-' : 'REF-';
            $codigoQr = $prefijo . strtoupper(uniqid());

            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $stockActual = (int) ($_POST['stock_actual'] ?? 0);
            $stockMinimo = (int) ($_POST['stock_minimo'] ?? 0);

            if ($nombre === '' || $categoria === '') {
                throw new Exception('Nombre y categoría son obligatorios');
            }

            $id = $this->productoModel->agregar(
                $nombre,
                $descripcion,
                $categoria,
                $stockActual,
                $stockMinimo,
                $codigoQr,
                $tipoInventario
            );

            if (!$id) {
                throw new Exception('No se pudo guardar el producto');
            }

            echo json_encode([
                'success' => true,
                'id' => $id,
                'codigo_qr' => $codigoQr
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }

        exit;
    }

    // API específica para que el historial de herramientas no se mezcle
    public function apiObtenerHerramientas() {
        ob_clean(); 
        header("Content-Type: application/json");
        echo json_encode($this->productoModel->obtenerPorTipo('Herramienta'));
    }

        public function apiGuardarHerramienta() {
        header("Content-Type: application/json");
        try {
            $qr = 'TOOL-' . strtoupper(uniqid());
            
            // 1. Extraemos los datos del POST
            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $categoria = $_POST['categoria'] ?? '';
            $stock_actual = $_POST['stock_actual'] ?? 1;
            $stock_minimo = $_POST['stock_minimo'] ?? 1;
            
            $marca = $_POST['marca'] ?? '';
            $modelo = $_POST['modelo'] ?? '';
            $serie = $_POST['serie'] ?? '';
            $ubicacion_exacta = $_POST['ubicacion_exacta'] ?? '';

            // 2. Usamos la función agregarHerramienta() que SÍ acepta los nuevos campos
            // Pasándole los parámetros sueltos exactamente como los pide el modelo
            $id = $this->productoModel->agregarHerramienta(
                $nombre, 
                $descripcion, 
                $categoria, 
                $stock_actual, 
                $stock_minimo, 
                $qr, 
                $marca, 
                $modelo, 
                $serie, 
                $ubicacion_exacta
            );
            
            if (!$id) throw new Exception('Error al insertar en la base de datos');
            
            echo json_encode(['success' => true, 'id' => $id, 'qr' => $qr]);
            
        } catch (Exception $e) { 
            echo json_encode(['success' => false, 'error' => $e->getMessage()]); 
        }
    }

    public function apiProcesarMovimientoHerramienta()
    {
        header("Content-Type: application/json");
        try {
            $id = (int)$_POST['producto_id']; 
            $tipo = $_POST['tipo']; 
            $cant = (int)$_POST['cantidad'];
            $operador = $_POST['operador'] ?? '';
            $obs = $_POST['observaciones'] ?? '';

            $p = $this->productoModel->obtenerPorId($id);
            
            if ($p['tipo_inventario'] === 'Herramienta' && $tipo === 'salida') {
                if (empty($operador)) throw new Exception('Debes indicar quién retira la herramienta');
                $obs = "[PRÉSTAMO A: ".strtoupper($operador)."] ".$obs;
            } else { 
                $obs = "[DEVOLUCIÓN / ENTRADA] ".$obs; 
            }

            $nuevo_stock = ($tipo === 'entrada') ? (int)$p['stock_actual'] + $cant : (int)$p['stock_actual'] - $cant;
            
            $this->movimientoModel->registrar($id, $tipo, $cant, $obs);
            $this->productoModel->actualizarStock($id, $nuevo_stock);
            
            echo json_encode(['success' => true, 'nuevo_stock' => $nuevo_stock]);
        } catch (Exception $e) { 
            echo json_encode(['success' => false, 'error' => $e->getMessage()]); 
        }
    }

    public function apiActualizarProducto() {
        header("Content-Type: application/json");
        try {
            $id = $_POST['id'];
            $datos = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'categoria' => $_POST['categoria'],
                'stock_minimo' => $_POST['stock_minimo'],
                'tipo_inventario' => $_POST['tipo_inventario'],
                'marca' => $_POST['marca'] ?? null,
                'modelo' => $_POST['modelo'] ?? null,
                'serie' => $_POST['serie'] ?? null,
                'ubicacion_exacta' => $_POST['ubicacion_exacta'] ?? null,
                'estado_herramienta' => $_POST['estado_herramienta'] ?? 'Disponible'
            ];
            
            $res = $this->productoModel->actualizar($id, $datos);
            echo json_encode(['success' => $res]);
        } catch (Exception $e) { 
            echo json_encode(['success' => false, 'error' => $e->getMessage()]); 
        }
    }

    // Funciones comunes
    public function apiObtenerPorQR() {
        ob_clean(); header("Content-Type: application/json");
        try {
            $codigo_qr = isset($_POST['codigo_qr']) ? trim($_POST['codigo_qr']) : null;
            $producto = $this->productoModel->obtenerPorQR($codigo_qr);
            if ($producto) {
                $producto['id'] = (int)$producto['id_producto'];
                $producto['success'] = true;
                echo json_encode($producto);
            } else { 
                echo json_encode(['success' => false, 'error' => 'No registrado']); 
            }
        } catch (Exception $e) { 
            echo json_encode(['success' => false, 'error' => $e->getMessage()]); 
        }
    }

    public function apiHistorialMovimiento() {
        header("Content-Type: application/json");
        try {
            $movs = $this->movimientoModel->obtenerPorProducto((int)$_GET['producto_id']);
            echo json_encode(['success' => true, 'data' => $movs]);
        } catch (Exception $e) { 
            echo json_encode(['success' => false, 'error' => $e->getMessage()]); 
        }
    }
	
	    public function apiProcesarMovimiento()
    {
        ob_clean(); // Limpiamos cualquier salida previa para asegurar un JSON puro
        header("Content-Type: application/json");
        try {
            $id = (int)$_POST['producto_id']; 
            $tipo = $_POST['tipo'] ?? ''; // 'entrada' o 'salida'
            $cant = (int)$_POST['cantidad'];
            $obs = $_POST['observaciones'] ?? '';

            if (!$id) throw new Exception('ID de producto no válido');
            if (empty($tipo)) throw new Exception('Debes indicar si es entrada o salida');
            if ($cant <= 0) throw new Exception('La cantidad debe ser mayor a 0');

            // Buscamos el producto
            $p = $this->productoModel->obtenerPorId($id);
            if (!$p) throw new Exception('El producto no existe en la base de datos');

            // Calculamos el nuevo stock
            if ($tipo === 'entrada') {
                $nuevo_stock = (int)$p['stock_actual'] + $cant;
            } else {
                $nuevo_stock = (int)$p['stock_actual'] - $cant;
                if ($nuevo_stock < 0) throw new Exception('Stock insuficiente para realizar esta salida');
            }

            // Registramos el movimiento en la tabla de movimientos
            $this->movimientoModel->registrar($id, $tipo, $cant, $obs);
            
            // Actualizamos el stock en la tabla de productos
            $this->productoModel->actualizarStock($id, $nuevo_stock);
            
            echo json_encode([
                'success' => true, 
                'nuevo_stock' => $nuevo_stock,
                'mensaje' => 'Movimiento registrado correctamente'
            ]);

        } catch (Exception $e) { 
            echo json_encode(['success' => false, 'error' => $e->getMessage()]); 
        }
        exit;
    }

}