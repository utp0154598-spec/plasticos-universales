<?php
require_once __DIR__ . '/../models/PlanningModel.php';

class PlanningController {

    public function guardarPlaneacion() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Método no permitido');
        }

        // Capturar datos del formulario
        $codigo = trim($_POST['codigo'] ?? '');
        $bag_code_id = $_POST['bag_code_id'] ?? '';
        $cantidad = $_POST['cantidad_planeada'] ?? '';
        $tipo_proceso = $_POST['tipo_proceso'] ?? '';
        $prioridad = $_POST['prioridad'] ?? 1;

        // Validar datos obligatorios
        if (empty($bag_code_id) || empty($cantidad) || empty($tipo_proceso)) {
            $_SESSION['flash_error'] = 'Faltan datos obligatorios: código de bolsa, cantidad y tipo de proceso';
            header("Location: index.php?action=crear");
            exit;
        }

        // Generar código automáticamente si no se proporciona
        if (empty($codigo)) {
            $codigo = 'ORD-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -4));
        }

        // Obtener descripción del producto del bag_code_id
        require_once __DIR__ . '/../models/BagCodeModel.php';
        $bagModel = new BagCodeModel();
        $bagCode = $bagModel->getById($bag_code_id);
        if (!$bagCode) {
            $_SESSION['flash_error'] = 'Código de bolsa inválido';
            header("Location: index.php?action=crear");
            exit;
        }
        $producto = $bagCode['codigo'] . ' - ' . $bagCode['descripcion'];

        // Convertir tipo_proceso en array de procesos
        $procesos = [];
        if ($tipo_proceso === 'EXTRUSION' || $tipo_proceso === 'AMBOS') {
            $procesos[] = 'EXTRUSION';
        }
        if ($tipo_proceso === 'SELLADO' || $tipo_proceso === 'AMBOS') {
            $procesos[] = 'SELLADO';
        }

        if (empty($procesos)) {
            $_SESSION['flash_error'] = 'Debes seleccionar al menos un tipo de proceso';
            header("Location: index.php?action=crear");
            exit;
        }

        try {
            $model = new PlanningModel();
            $work_order_id = $model->crearPlaneacion(
                $codigo,
                $producto,
                intval($cantidad),
                intval($prioridad),
                $procesos
            );

            $_SESSION['flash_success'] = 'Planeación creada exitosamente (ID: ' . $work_order_id . ', Código: ' . $codigo . ')';
            header("Location: index.php?action=planeacion");
            exit;
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Error al guardar planeación: ' . $e->getMessage();
            header("Location: index.php?action=crear");
            exit;
        }
    }
}
