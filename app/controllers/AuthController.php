<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';

class AuthController {

    private static function getBasePath() {
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $basePath = str_replace('\\', '/', $scriptDir);
        $basePath = rtrim($basePath, '/');

        if ($basePath === '/' || $basePath === '.') {
            return '';
        }

        return $basePath;
    }
    
    /**
     * Método estático para manejar el login (usado por tu vista)
     */
    public static function login() {
        // Verificar estado de sesión sin iniciarla dos veces
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Si ya está logueado, redirigir
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . self::getBasePath() . '/dashboard');
            exit;
        }
        
        $error = '';
        
        // Procesar login si hay POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
            $error = self::processLogin($_POST['email'], $_POST['password']);
        }
        
        return $error;
    }
    
    /**
     * Procesar login (método estático privado)
     */
    private static function processLogin($email, $password) {
        // Validar campos
        if (empty($email) || empty($password)) {
            return 'Email y contraseña son requeridos';
        }
        
        // Crear instancia del modelo
        $userModel = new User();
        
        // Autenticar usuario
        $user = $userModel->authenticate($email, $password);
        
        if ($user) {
            // Login exitoso
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_apellido'] = $user['apellido'];
            $_SESSION['user_name'] = $user['nombre'] . ' ' . $user['apellido'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role_id'];
			$_SESSION['user_foto'] = $user['foto']; 
            
            // Redirigir al dashboard
            header('Location: ' . self::getBasePath() . '/dashboard');
            exit;
        } else {
            // Login fallido
            return 'Credenciales incorrectas o usuario inactivo';
        }
    }
    
    /**
     * Método estático para verificar sesión
     */
    public static function checkSession() {
        // Verificar estado de sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . self::getBasePath() . '/');
            exit;
        }
        
        // Verificar si el usuario sigue activo
        $userModel = new User();
        $user = $userModel->getById($_SESSION['user_id']);
        
        if (!$user || $user['estado'] !== 'activo') {
            session_destroy();
            header('Location: ' . self::getBasePath() . '/?error=inactive');
            exit;
        }
        
        return true;
    }
    
    /**
     * Método estático para cerrar sesión
     */
    public static function logout() {
        // Verificar estado de sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Destruir sesión completamente
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        header('Location: ' . self::getBasePath() . '/');
        exit;
    }
    
    /**
     * Método para el dashboard
     */
    public function dashboard() {
        self::checkSession(); // Verificar sesión
        
        require BASE_PATH . '/views/dashboard/index.php';
    }
}