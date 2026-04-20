<?php
// Usamos rutas absolutas y minúsculas para Plesk
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/models/OrdenModel.php';
require_once dirname(__DIR__) . '/models/PreventivoModel.php';
require_once dirname(__DIR__) . '/models/MovimientoModel.php';
require_once dirname(__DIR__) . '/models/User.php'; 

class PerfilController {
    private $db;
    private $ordenModel;
    private $preventivoModel;
    private $movimientoModel;
    private $userModel; 

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect(); 
        
        $this->ordenModel = new OrdenModel($this->db);
        $this->preventivoModel = new PreventivoModel($this->db);
        $this->movimientoModel = new MovimientoModel($this->db);
        $this->userModel = new User(); 
    }

    public function mi_perfil() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user_id = $_SESSION['user_id'] ?? 0;

        if ($user_id == 0) {
            header('Location: /login');
            exit;
        }

        // 1. Obtenemos los datos con el nuevo nombre
        $user_perfil = $this->userModel->getById($user_id);
        
        // 2. Plan B si falla el ID (Corregido: ahora usa user_perfil)
        if (!$user_perfil && isset($_SESSION['user_email'])) {
            $user_perfil = $this->userModel->getByEmail($_SESSION['user_email']);
        }

        // 3. Verificación final corregida
        if (!$user_perfil) {
            die("Error crítico: No se encontraron datos para el usuario ID: $user_id.");
        }

        $documentos = $this->userModel->obtenerDocumentos($user_id);
        $contactos_emergencia = $this->userModel->obtenerContactosEmergencia($user_id);
        
        // --- AQUÍ ESTABA EL ERROR: Solo 1 include, no 2 ---
        include dirname(dirname(__DIR__)) . '/views/perfil/mi_perfil.php';
    }

    public function mi_actividad() {
        $ordenes = $this->ordenModel->obtenerTodas();
        $preventivos = $this->preventivoModel->obtenerTodos();
        $movimientos = $this->movimientoModel->obtenerUltimos(15);
        include dirname(dirname(__DIR__)) . '/views/perfil/mi_actividad.php';
    }
}