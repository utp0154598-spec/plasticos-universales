<?php

// views/usuarios/create.php - CON DISEÑO DEL LOGO Y SIN SCROLL

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar permisos
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) {
    header('Location: /dashboard?error=no_permission');
    exit;
}

// Cargar modelos
require_once __DIR__ . '/../../app/models/User.php';

// Inicializar variables
$error = '';
$success = '';

// Crear instancia del modelo
$userModel = new User();

// Obtener roles desde la base de datos
$roles = $userModel->getAllRoles();

// Si no hay roles, puedes mostrar un mensaje o redirigir
if (empty($roles)) {
    $error = "No hay roles disponibles en el sistema. Contacta al administrador.";
}

// Verificar si hay mensajes de éxito/error desde GET
$errorGet = $_GET['error'] ?? '';
$successGet = $_GET['success'] ?? '';

// Mapear errores a mensajes legibles
$errorMessages = [
    'email_existe' => 'El email ya está registrado',
    'rol_invalido' => 'Rol no válido',
    'campos_requeridos' => 'Por favor complete todos los campos requeridos',
    'error_servidor' => 'Error del servidor, intente nuevamente'
];

$successMessages = [
    'usuario_creado' => 'Usuario creado exitosamente'
];

if ($errorGet && isset($errorMessages[$errorGet])) {
    $error = $errorMessages[$errorGet];
}

if ($successGet && isset($successMessages[$successGet])) {
    $success = $successMessages[$successGet];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Crear Usuario - Plásticos Universales</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        /* Forzar uso de variables del tema para colores clave */
        body { background: var(--bg-body) !important; color: var(--color-dark) !important; }
        .container { background: var(--bg-card) !important; border: 1px solid var(--border-color) !important; }
        /* Make the module header white with dark text */
        .header { background: var(--bg-card) !important; color: var(--color-dark) !important; border-bottom-color: var(--border-color) !important; }
        .header h1, .header p { color: var(--color-dark) !important; }
        .btn-primary, .btn { background: var(--color-primary) !important; color: #fff !important; box-shadow: 0 6px 12px rgba(24,102,162,0.18) !important; }
        .btn-primary:hover, .btn:hover { background: #135589 !important; }
        .stat-card { border-top: 4px solid var(--color-primary) !important; }
    </style>
    <style>
        :root {
            /* Colores basados en el logo de Plásticos Universales */
            --primary-dark: #2C3E50;    /* Azul oscuro - Color principal del logo */
            --primary-light: #ECF0F1;   /* Gris claro - Fondo del logo */
            --accent-blue: #3498DB;     /* Azul acento - Para elementos interactivos */
            --accent-green: #27AE60;    /* Verde - Para acciones positivas */
            --accent-red: #E74C3C;      /* Rojo - Para errores/alertas */
            --accent-orange: #F39C12;   /* Naranja - Para advertencias */
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
            --light-gray: #F8F9FA;
            --medium-gray: #E9ECEF;
            --shadow: 0 20px 60px rgba(44, 62, 80, 0.15);
            --transition: all 0.3s ease;
            --border-radius: 20px;
        }

        /* Ensure module header is visible and styled */
        .header { display: block !important; background: var(--bg-card) !important; color: var(--color-dark) !important; }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #34495E 100%);
            min-height: 100vh;
            padding: 30px;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            overflow-y: auto;
        }

        /* Contenedor expandido sin scroll interno */
        .container {
            width: 100%;
            max-width: 1000px; /* Más ancho */
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: visible; /* Cambiado de hidden a visible */
            animation: fadeIn 0.5s ease;
            border: 1px solid rgba(44, 62, 80, 0.1);
            margin: 0 auto;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Header expandido */
        .header {
            background: linear-gradient(135deg, var(--primary-dark), #34495E);
            color: var(--primary-light);
            padding: clamp(30px, 6vw, 50px);
            text-align: center;
            border-bottom: 6px solid var(--accent-blue);
            position: relative;
            overflow: hidden;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -30%;
            width: 300px;
            height: 300px;
            background: rgba(52, 152, 219, 0.1);
            border-radius: 50%;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -20%;
            width: 250px;
            height: 250px;
            background: rgba(236, 240, 241, 0.05);
            border-radius: 50%;
        }

        .logo-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .logo-icon {
            font-size: clamp(32px, 6vw, 48px);
            color: var(--accent-blue);
            background: var(--primary-light);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .logo-text {
            font-family: 'Arial Black', sans-serif;
            text-align: left;
            line-height: 1;
            z-index: 1;
        }

        .logo-text-top {
            color: var(--primary-light);
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 800;
            letter-spacing: 1.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .logo-text-bottom {
            color: var(--accent-blue);
            font-size: clamp(28px, 5.5vw, 36px);
            font-weight: 900;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: clamp(26px, 5vw, 36px);
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--primary-light);
            position: relative;
            z-index: 1;
        }

        .header p {
            font-size: clamp(16px, 3.5vw, 18px);
            color: #BDC3C7;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            line-height: 1.6;
        }

        /* Contenido expandido */
        .content {
            padding: clamp(30px, 6vw, 50px);
            background: var(--light-gray);
            min-height: auto;
            overflow: visible;
        }

        .message {
            padding: clamp(15px, 3vw, 20px) clamp(20px, 4vw, 25px);
            border-radius: 15px;
            margin-bottom: 30px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
            font-size: clamp(14px, 3vw, 16px);
        }

        .message::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 6px;
        }

        .message.success {
            background: #E8F6EF;
            color: var(--accent-green);
            border-color: #A3E4D7;
        }

        .message.success::before {
            background: var(--accent-green);
        }

        .message.error {
            background: #FDEDEC;
            color: var(--accent-red);
            border-color: #F5B7B1;
        }

        .message.error::before {
            background: var(--accent-red);
        }

        .form-group {
            margin-bottom: clamp(25px, 5vw, 35px);
        }

        .form-label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: clamp(15px, 3.5vw, 17px);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label.required::after {
            content: " *";
            color: var(--accent-red);
            font-weight: bold;
            font-size: 18px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: clamp(14px, 3.5vw, 18px) clamp(16px, 4vw, 20px);
            border: 2px solid #D6DBDF;
            border-radius: 15px;
            font-size: clamp(15px, 3.5vw, 17px);
            transition: var(--transition);
            background: white;
            color: var(--text-dark);
            height: auto;
            min-height: 56px;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.15);
            background: white;
            transform: translateY(-2px);
        }

        /* Estilos expandidos para upload de foto */
        .photo-upload-container {
            margin-top: 15px;
        }

        .photo-upload {
            border: 3px dashed #AAB7B8;
            border-radius: 18px;
            padding: 40px 30px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            background: white;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .photo-upload:hover {
            border-color: var(--accent-blue);
            background: #F0F9FF;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.15);
        }

        .photo-upload.dragover {
            border-color: var(--accent-green);
            background: #F0FDF4;
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 56px;
            color: var(--text-light);
            margin-bottom: 20px;
            transition: var(--transition);
        }

        .photo-upload:hover .upload-icon {
            color: var(--accent-blue);
            transform: scale(1.2);
        }

        .photo-preview {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 5px solid white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            display: none;
        }

        .photo-preview.show {
            display: block;
            animation: fadeIn 0.4s ease;
        }

        .upload-text {
            font-size: 16px;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .upload-hint {
            font-size: 14px;
            color: var(--text-light);
            opacity: 0.9;
            max-width: 400px;
            line-height: 1.5;
        }

        .file-info {
            font-size: 14px;
            color: var(--accent-blue);
            margin-top: 15px;
            padding: 12px 16px;
            background: #F0F9FF;
            border-radius: 10px;
            display: none;
            border: 1px solid #D6EAF8;
            width: 100%;
            max-width: 400px;
        }

        .file-info.show {
            display: block;
        }

        /* Botones expandidos */
        .btn-group {
            display: flex;
            gap: clamp(15px, 4vw, 20px);
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: clamp(16px, 4vw, 20px) clamp(25px, 5vw, 35px);
            border-radius: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
            font-size: clamp(16px, 3.5vw, 18px);
            flex: 1;
            min-width: 160px;
            min-height: 60px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: var(--transition);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-blue), #2980B9);
            color: white;
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
            border-color: var(--accent-blue);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(52, 152, 219, 0.4);
            background: linear-gradient(135deg, #2980B9, var(--accent-blue));
        }

        .btn-secondary {
            background: white;
            color: var(--text-dark);
            border: 2px solid var(--text-light);
            box-shadow: 0 5px 15px rgba(44, 62, 80, 0.1);
        }

        .btn-secondary:hover {
            background: var(--medium-gray);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(44, 62, 80, 0.15);
            border-color: var(--accent-blue);
        }

        .btn-danger {
            background: white;
            color: var(--accent-red);
            border: 2px solid var(--accent-red);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.1);
        }

        .btn-danger:hover {
            background: #FDEDEC;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.15);
        }

        /* Form row mejorado */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(20px, 4vw, 30px);
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .btn-group {
                flex-direction: column;
            }
            .btn {
                width: 100%;
                min-width: 100%;
            }
            .logo-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }

        /* Vista previa expandida */
        .user-preview {
            background: white;
            padding: clamp(25px, 5vw, 35px);
            border-radius: 18px;
            margin-bottom: 35px;
            display: none;
            border: 2px solid #D6DBDF;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .user-preview.show {
            display: block;
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .preview-header {
            display: flex;
            align-items: center;
            gap: clamp(20px, 4vw, 30px);
            margin-bottom: 20px;
        }

        .preview-avatar {
            width: clamp(80px, 15vw, 100px);
            height: clamp(80px, 15vw, 100px);
            background: linear-gradient(135deg, var(--primary-dark), var(--accent-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: clamp(24px, 5vw, 32px);
            overflow: hidden;
            border: 4px solid white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .preview-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-details h3 {
            font-size: clamp(22px, 4.5vw, 28px);
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 700;
            line-height: 1.3;
        }

        .preview-details p {
            color: var(--text-light);
            font-size: clamp(15px, 3.5vw, 17px);
            margin-bottom: 5px;
            line-height: 1.5;
        }

        /* Select personalizado */
        .form-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' fill='%232C3E50' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 20px;
            padding-right: 55px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            cursor: pointer;
        }

        /* Placeholder */
        .form-input::placeholder {
            color: #95A5A6;
            opacity: 0.8;
            font-size: clamp(14px, 3vw, 16px);
        }

        /* Iconos en labels */
        .form-label i {
            color: var(--accent-blue);
            width: 24px;
            text-align: center;
            font-size: 18px;
        }

        /* Spinner */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        /* Para pantallas muy grandes */
        @media (min-width: 1400px) {
            .container {
                max-width: 1200px;
            }
            
            .content {
                padding: 60px;
            }
            
            .header {
                padding: 60px;
            }
        }

        /* Mejoras en responsive */
        @media (max-height: 800px) {
            body {
                padding: 20px;
                align-items: flex-start;
            }
            
            .container {
                margin-top: 20px;
                margin-bottom: 20px;
            }
        }
    </style>
    <style>
        /* Refresh visual layer: keep behavior and structure, modernize look */
        body {
            background: radial-gradient(1200px 500px at 10% -20%, rgba(24, 102, 162, 0.25), transparent 60%),
                        radial-gradient(900px 400px at 90% 0%, rgba(39, 174, 96, 0.22), transparent 60%),
                        #eef3f8 !important;
            padding: 0;
            display: block !important;
        }

        .users-form-wrap {
            padding: 22px;
        }

        .container {
            border-radius: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.14);
            border: 1px solid #dbe7f3;
        }

        .header {
            background: linear-gradient(115deg, #0f3d66 0%, #1866a2 55%, #1f8f58 100%) !important;
            border-bottom: 0;
            color: #fff !important;
            text-align: left;
            padding: clamp(24px, 5vw, 36px);
        }

        .header h1,
        .header p {
            color: #fff !important;
            text-shadow: none !important;
        }

        .content {
            background: linear-gradient(180deg, #f7fbff 0%, #f3f7fb 100%);
            padding: clamp(24px, 5vw, 36px);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-input,
        .form-select {
            min-height: 50px;
            border: 1px solid #c9d8e7;
            border-radius: 12px;
            font-size: 15px;
            padding: 12px 14px;
            box-shadow: inset 0 1px 1px rgba(15, 23, 42, 0.03);
            transition: box-shadow 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .form-input:focus,
        .form-select:focus {
            border-color: #1866a2;
            box-shadow: 0 0 0 3px rgba(24, 102, 162, 0.14);
            transform: none;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-input {
            padding-right: 48px;
        }

        .toggle-password-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .toggle-password-btn:hover {
            color: #0f4e80;
            background-color: #e8f2fb;
        }

        .toggle-password-btn:focus-visible {
            outline: 2px solid rgba(24, 102, 162, 0.4);
            outline-offset: 2px;
        }

        .btn-group {
            gap: 12px;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1866a2 0%, #0f4e80 100%) !important;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #fff !important;
            border: 1px solid #c9d8e7 !important;
            color: #334155 !important;
        }

        .photo-upload {
            border: 2px dashed #b8cce0;
            border-radius: 14px;
            min-height: 190px;
            background: #f8fcff;
        }

        .user-preview {
            border-radius: 14px;
            border: 1px solid #dbe7f3;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
        }

        @media (max-width: 768px) {
            body {
                padding: 0;
                display: block;
            }

            .users-form-wrap {
                padding: 12px;
            }

            .container {
                border-radius: 14px;
            }

            .header,
            .content {
                padding: 20px 16px;
            }

            .logo-header {
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }

            .logo-text {
                text-align: center;
            }

            .preview-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .preview-details {
                width: 100%;
            }

            .photo-upload {
                padding: 24px 16px;
                min-height: 160px;
            }

            .upload-icon {
                font-size: 40px;
                margin-bottom: 14px;
            }

            .photo-preview {
                width: 110px;
                height: 110px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .users-form-wrap {
                padding: 8px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .header p,
            .preview-details p,
            .upload-hint {
                font-size: 0.9rem;
            }

            .form-label {
                font-size: 0.95rem;
            }
        }
    </style>
</head>


<body>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="users-form-wrap">
<div class="container">
    <!-- Header expandido -->
    <div class="header">
        <div class="logo-header">
            <div class="logo-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="logo-text">
                <div class="logo-text-top">PLÁSTICOS</div>
                <div class="logo-text-bottom">UNIVERSALES</div>
            </div>
        </div>
        <h1>Crear Nuevo Usuario</h1>
        <p>Agrega un nuevo usuario al sistema de Plásticos Universales. Completa todos los campos requeridos para registrar un nuevo miembro en la plataforma.</p>
    </div>

    <!-- Contenido expandido -->
    <div class="content">
        <!-- Mensajes de estado -->
        <?php if (!empty($success)): ?>
            <div class="message success">
                <i class="fas fa-check-circle fa-lg"></i> 
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle fa-lg"></i> 
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <!-- Vista previa expandida -->
        <div class="user-preview" id="userPreview">
            <div class="preview-header">
                <div class="preview-avatar" id="previewAvatar">
                    <div id="previewAvatarText">?</div>
                    <img id="previewAvatarImg" class="preview-avatar-img" style="display: none;">
                </div>
                <div class="preview-details">
                    <h3 id="previewName">Nombre del Usuario</h3>
                    <p id="previewEmail">email@ejemplo.com</p>
                            <p id="previewRole">Usuario</p>
                            <p id="previewDireccion">Dirección: -</p>
                            <p id="previewTelefono">Teléfono: -</p>
                </div>
            </div>
        </div>

        <!-- Formulario expandido -->
        <form action="/usuarios/store" method="POST" enctype="multipart/form-data" id="userForm" onsubmit="return validateForm()">
            <div class="form-row">
                <div class="form-group">
                    <label for="nombre" class="form-label required">
                        <i class="fas fa-user"></i> Nombre:
                    </label>
                    <input type="text" 
                           id="nombre" 
                           name="nombre" 
                           class="form-input" 
                           placeholder="Ej: Juan Carlos"
                           required
                           value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
                           oninput="updatePreview()">
                </div>
                
                <div class="form-group">
                    <label for="apellido" class="form-label">
                        <i class="fas fa-user-tag"></i> Apellido:
                    </label>
                    <input type="text" 
                           id="apellido" 
                           name="apellido" 
                           class="form-input" 
                           placeholder="Ej: Pérez Rodríguez"
                           value="<?php echo htmlspecialchars($_POST['apellido'] ?? ''); ?>"
                           oninput="updatePreview()">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label required">
                    <i class="fas fa-envelope"></i> Email:
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-input" 
                       placeholder="usuario@plasticosuniversales.com"
                       required
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                       oninput="updatePreview()">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label required">
                    <i class="fas fa-lock"></i> Contraseña:
                </label>
                <div class="password-wrapper">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-input" 
                           placeholder="Mínimo 6 caracteres (recomendado: 8+ con números y letras)"
                           required
                           minlength="6">
                    <button type="button" class="toggle-password-btn" id="togglePasswordBtn" aria-label="Mostrar contraseña" onclick="togglePasswordVisibility()">
                        <i class="fas fa-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Foto de perfil expandida -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-camera"></i> Foto de Perfil (Opcional):
                </label>
                <div class="photo-upload-container">
                    <div class="photo-upload" id="photoUpload" onclick="document.getElementById('foto_perfil').click()">
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <img id="photoPreview" class="photo-preview" src="" alt="Vista previa">
                        <p class="upload-text" id="uploadText">Haz clic o arrastra una imagen aquí</p>
                        <p class="upload-hint">Formatos aceptados: JPG, PNG, GIF, WEBP (Tamaño máximo: 5MB)</p>
                    </div>
                    <div class="file-info" id="fileInfo"></div>
                </div>
                <input type="file" 
                       id="foto_perfil" 
                       name="foto_perfil" 
                       accept="image/*" 
                       style="display: none;"
                       onchange="previewPhoto(event)">
            </div>
            
            <div class="form-group">
                <label for="role_id" class="form-label required">
                    <i class="fas fa-user-shield"></i> Rol del Usuario:
                </label>
                <select id="role_id" name="role_id" class="form-select" required onchange="updatePreview()">
                    <option value="">Seleccione un rol de usuario</option>
                    <?php if (!empty($roles)): ?>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role['role_id']; ?>"
                                    <?php echo ($_POST['role_id'] ?? '') == $role['role_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($role['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <?php if (empty($roles)): ?>
                    <p style="color: var(--accent-red); margin-top: 10px; font-size: 14px;">
                        <i class="fas fa-exclamation-triangle"></i> No hay roles disponibles en el sistema.
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="direccion" class="form-label">
                        <i class="fas fa-map-marker-alt"></i> Dirección:
                    </label>
                    <input type="text"
                           id="direccion"
                           name="direccion"
                           class="form-input"
                           placeholder="Dirección del usuario"
                           value="<?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?>"
                           oninput="updatePreview()">
                </div>

                <div class="form-group">
                    <label for="telefono" class="form-label">
                        <i class="fas fa-phone"></i> Teléfono:
                    </label>
                    <input type="text"
                           id="telefono"
                           name="telefono"
                           class="form-input"
                           placeholder="Teléfono de contacto"
                           value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>"
                           oninput="updatePreview()">
                </div>
            </div>

            <!-- Sección de Documentos -->
            <div style="margin-top: 40px; padding-top: 30px; border-top: 3px solid var(--medium-gray);">
                <h2 style="color: var(--primary-dark); margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-folder-open" style="color: var(--accent-blue);"></i>
                    Documentación del Usuario
                </h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="doc_expediente" class="form-label">
                            <i class="fas fa-file-alt"></i> Expediente:
                        </label>
                        <input type="file" 
                               id="doc_expediente" 
                               name="doc_expediente" 
                               class="form-input" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               onchange="mostrarNombreArchivo(this, 'info_expediente')">
                        <small id="info_expediente" style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;"></small>
                    </div>

                    <div class="form-group">
                        <label for="doc_acta_nacimiento" class="form-label">
                            <i class="fas fa-file-alt"></i> Acta de Nacimiento:
                        </label>
                        <input type="file" 
                               id="doc_acta_nacimiento" 
                               name="doc_acta_nacimiento" 
                               class="form-input" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               onchange="mostrarNombreArchivo(this, 'info_acta')">
                        <small id="info_acta" style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;"></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="doc_ine" class="form-label">
                            <i class="fas fa-id-card"></i> INE:
                        </label>
                        <input type="file" 
                               id="doc_ine" 
                               name="doc_ine" 
                               class="form-input" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               onchange="mostrarNombreArchivo(this, 'info_ine')">
                        <small id="info_ine" style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;"></small>
                    </div>

                    <div class="form-group">
                        <label for="doc_curp" class="form-label">
                            <i class="fas fa-file-alt"></i> CURP:
                        </label>
                        <input type="file" 
                               id="doc_curp" 
                               name="doc_curp" 
                               class="form-input" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               onchange="mostrarNombreArchivo(this, 'info_curp')">
                        <small id="info_curp" style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;"></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="doc_comprobante_domicilio" class="form-label">
                            <i class="fas fa-home"></i> Comprobante de Domicilio:
                        </label>
                        <input type="file" 
                               id="doc_comprobante_domicilio" 
                               name="doc_comprobante_domicilio" 
                               class="form-input" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               onchange="mostrarNombreArchivo(this, 'info_comprobante')">
                        <small id="info_comprobante" style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;"></small>
                    </div>

                    <div class="form-group">
                        <label for="doc_no_antecedentes" class="form-label">
                            <i class="fas fa-certificate"></i> No Antecedentes Penales:
                        </label>
                        <input type="file" 
                               id="doc_no_antecedentes" 
                               name="doc_no_antecedentes" 
                               class="form-input" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               onchange="mostrarNombreArchivo(this, 'info_antecedentes')">
                        <small id="info_antecedentes" style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;"></small>
                    </div>
                </div>
            </div>

            <!-- Sección de Contactos de Emergencia -->
            <div style="margin-top: 40px; padding-top: 30px; border-top: 3px solid var(--medium-gray);">
                <h2 style="color: var(--primary-dark); margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-user-friends" style="color: var(--accent-blue);"></i>
                    Contactos de Emergencia
                </h2>

                <!-- Contacto 1 -->
                <div style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 25px; border: 2px solid var(--medium-gray);">
                    <h3 style="color: var(--accent-blue); margin-bottom: 20px; font-size: 18px;">
                        <i class="fas fa-user"></i> Contacto de Emergencia #1
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contacto1_nombre" class="form-label">
                                <i class="fas fa-user"></i> Nombre Completo:
                            </label>
                            <input type="text" 
                                   id="contacto1_nombre" 
                                   name="contacto1_nombre" 
                                   class="form-input" 
                                   placeholder="Nombre del contacto de emergencia">
                        </div>

                        <div class="form-group">
                            <label for="contacto1_telefono" class="form-label">
                                <i class="fas fa-phone"></i> Teléfono:
                            </label>
                            <input type="tel" 
                                   id="contacto1_telefono" 
                                   name="contacto1_telefono" 
                                   class="form-input" 
                                   placeholder="Teléfono principal">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contacto1_relacion" class="form-label">
                                <i class="fas fa-users"></i> Relación:
                            </label>
                            <select id="contacto1_relacion" name="contacto1_relacion" class="form-select">
                                <option value="">Seleccione la relación</option>
                                <option value="Padre">Padre</option>
                                <option value="Madre">Madre</option>
                                <option value="Hermano/a">Hermano/a</option>
                                <option value="Hijo/a">Hijo/a</option>
                                <option value="Esposo/a">Esposo/a</option>
                                <option value="Pareja">Pareja</option>
                                <option value="Amigo/a">Amigo/a</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contacto1_telefono_alt" class="form-label">
                                <i class="fas fa-mobile-alt"></i> Teléfono Alternativo:
                            </label>
                            <input type="tel" 
                                   id="contacto1_telefono_alt" 
                                   name="contacto1_telefono_alt" 
                                   class="form-input" 
                                   placeholder="Teléfono alternativo (opcional)">
                        </div>
                    </div>
                </div>

                <!-- Contacto 2 -->
                <div style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 25px; border: 2px solid var(--medium-gray);">
                    <h3 style="color: var(--accent-blue); margin-bottom: 20px; font-size: 18px;">
                        <i class="fas fa-user"></i> Contacto de Emergencia #2
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contacto2_nombre" class="form-label">
                                <i class="fas fa-user"></i> Nombre Completo:
                            </label>
                            <input type="text" 
                                   id="contacto2_nombre" 
                                   name="contacto2_nombre" 
                                   class="form-input" 
                                   placeholder="Nombre del contacto de emergencia">
                        </div>

                        <div class="form-group">
                            <label for="contacto2_telefono" class="form-label">
                                <i class="fas fa-phone"></i> Teléfono:
                            </label>
                            <input type="tel" 
                                   id="contacto2_telefono" 
                                   name="contacto2_telefono" 
                                   class="form-input" 
                                   placeholder="Teléfono principal">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contacto2_relacion" class="form-label">
                                <i class="fas fa-users"></i> Relación:
                            </label>
                            <select id="contacto2_relacion" name="contacto2_relacion" class="form-select">
                                <option value="">Seleccione la relación</option>
                                <option value="Padre">Padre</option>
                                <option value="Madre">Madre</option>
                                <option value="Hermano/a">Hermano/a</option>
                                <option value="Hijo/a">Hijo/a</option>
                                <option value="Esposo/a">Esposo/a</option>
                                <option value="Pareja">Pareja</option>
                                <option value="Amigo/a">Amigo/a</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contacto2_telefono_alt" class="form-label">
                                <i class="fas fa-mobile-alt"></i> Teléfono Alternativo:
                            </label>
                            <input type="tel" 
                                   id="contacto2_telefono_alt" 
                                   name="contacto2_telefono_alt" 
                                   class="form-input" 
                                   placeholder="Teléfono alternativo (opcional)">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Usuario
                </button>
                <a href="/usuarios" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a Usuarios
                </a>
                <button type="button" class="btn btn-danger" onclick="resetForm()">
                    <i class="fas fa-broom"></i> Limpiar Formulario
                </button>
            </div>
        </form>
    </div>
</div>
</div>

<script>
    // Roles obtenidos desde PHP
    const roles = <?php echo !empty($roles) ? json_encode(array_column($roles, 'nombre', 'role_id')) : '{}'; ?>;
    
    // Mostrar nombre de archivo seleccionado
    function mostrarNombreArchivo(input, infoId) {
        const infoElement = document.getElementById(infoId);
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const fileSize = (file.size / (1024 * 1024)).toFixed(2);
            const fileType = file.name.split('.').pop().toUpperCase();
            infoElement.innerHTML = `<i class="fas fa-check-circle" style="color: var(--accent-green);"></i> ${file.name} (${fileType} • ${fileSize} MB)`;
            infoElement.style.color = 'var(--accent-green)';
        } else {
            infoElement.innerHTML = '';
        }
    }
    
    // Actualizar vista previa
    function updatePreview() {
        const nombre = document.getElementById('nombre').value.trim();
        const apellido = document.getElementById('apellido').value.trim();
        const email = document.getElementById('email').value.trim();
        const roleSelect = document.getElementById('role_id');
        const roleId = roleSelect.value;
        
        // Actualizar avatar
        if (nombre) {
            const inicialNombre = nombre.charAt(0).toUpperCase();
            const inicialApellido = apellido ? apellido.charAt(0).toUpperCase() : '';
            document.getElementById('previewAvatarText').textContent = inicialNombre + inicialApellido;
        }
        
        // Actualizar nombre
        const nombreCompleto = nombre + (apellido ? ' ' + apellido : '');
        document.getElementById('previewName').textContent = nombreCompleto || 'Nombre del Usuario';
        
        // Actualizar email
        document.getElementById('previewEmail').textContent = email || 'email@ejemplo.com';
        
        // Actualizar rol
        const roleName = roles[roleId] || 'Seleccione un rol';
        document.getElementById('previewRole').textContent = roleName;

        // Actualizar dirección y teléfono
        const direccion = document.getElementById('direccion') ? document.getElementById('direccion').value.trim() : '';
        const telefono = document.getElementById('telefono') ? document.getElementById('telefono').value.trim() : '';
        document.getElementById('previewDireccion').textContent = direccion ? ('Dirección: ' + direccion) : 'Dirección: -';
        document.getElementById('previewTelefono').textContent = telefono ? ('Teléfono: ' + telefono) : 'Teléfono: -';
        
        // Mostrar preview si hay datos
        const preview = document.getElementById('userPreview');
        if (nombre || email || roleId) {
            preview.classList.add('show');
        } else {
            preview.classList.remove('show');
        }
    }

    // Vista previa de la foto
    function previewPhoto(event) {
        const input = event.target;
        const photoUpload = document.getElementById('photoUpload');
        const photoPreview = document.getElementById('photoPreview');
        const uploadText = document.getElementById('uploadText');
        const fileInfo = document.getElementById('fileInfo');
        const previewAvatarImg = document.getElementById('previewAvatarImg');
        const previewAvatarText = document.getElementById('previewAvatarText');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            
            // Mostrar información del archivo
            const fileSize = (file.size / (1024 * 1024)).toFixed(2);
            const fileType = file.name.split('.').pop().toUpperCase();
            fileInfo.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-file-image" style="font-size: 18px;"></i>
                    <div>
                        <div style="font-weight: 600;">${file.name}</div>
                        <div style="font-size: 12px; color: #7F8C8D;">${fileType} • ${fileSize} MB</div>
                    </div>
                </div>
            `;
            fileInfo.classList.add('show');
            
            reader.onload = function(e) {
                // Mostrar imagen en el upload
                photoPreview.src = e.target.result;
                photoPreview.classList.add('show');
                photoUpload.classList.add('dragover');
                uploadText.textContent = 'Cambiar imagen';
                uploadText.style.fontWeight = '600';
                
                // Mostrar imagen en la vista previa
                previewAvatarImg.src = e.target.result;
                previewAvatarImg.style.display = 'block';
                previewAvatarText.style.display = 'none';
            }
            
            reader.readAsDataURL(file);
        }
    }

    // Validar formulario
    function validateForm() {
        let isValid = true;
        const form = document.getElementById('userForm');
        
        // Resetear bordes
        const inputs = form.querySelectorAll('.form-input, .form-select');
        inputs.forEach(input => input.style.borderColor = '');
        
        // Validar nombre
        const nombre = document.getElementById('nombre');
        if (!nombre.value.trim()) {
            nombre.style.borderColor = 'var(--accent-red)';
            isValid = false;
        }
        
        // Validar email
        const email = document.getElementById('email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value)) {
            email.style.borderColor = 'var(--accent-red)';
            isValid = false;
        }
        
        // Validar contraseña
        const password = document.getElementById('password');
        if (password.value.length < 6) {
            password.style.borderColor = 'var(--accent-red)';
            isValid = false;
        }
        
        // Validar rol
        const role_id = document.getElementById('role_id');
        if (!role_id.value) {
            role_id.style.borderColor = 'var(--accent-red)';
            isValid = false;
        }
        
        if (!isValid) {
            // Scroll al primer error
            const firstError = form.querySelector('[style*="border-color: var(--accent-red)"]');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            
            alert('Por favor, complete todos los campos requeridos correctamente.');
            return false;
        }
        
        // Validar tamaño de imagen (si se seleccionó una)
        const fotoInput = document.getElementById('foto_perfil');
        if (fotoInput.files.length > 0) {
            const file = fotoInput.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            if (file.size > maxSize) {
                alert('La imagen no puede superar los 5MB');
                fotoInput.value = '';
                return false;
            }
        }
        
        // Mostrar carga
        const submitBtn = form.querySelector('.btn-primary');
        const originalHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando usuario...';
        submitBtn.disabled = true;
        
        // Deshabilitar otros botones
        const otherBtns = form.querySelectorAll('.btn-secondary, .btn-danger');
        otherBtns.forEach(btn => btn.disabled = true);
        
        return true;
    }

    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');
        const toggleBtn = document.getElementById('togglePasswordBtn');

        if (!passwordInput || !toggleIcon || !toggleBtn) {
            return;
        }

        const showingPassword = passwordInput.type === 'text';
        passwordInput.type = showingPassword ? 'password' : 'text';

        toggleIcon.classList.toggle('fa-eye', showingPassword);
        toggleIcon.classList.toggle('fa-eye-slash', !showingPassword);
        toggleBtn.setAttribute('aria-label', showingPassword ? 'Mostrar contraseña' : 'Ocultar contraseña');
    }

    // Limpiar formulario
    function resetForm() {
        if (confirm('¿Estás seguro de que deseas limpiar todos los campos?\n\nSe perderán todos los datos ingresados.')) {
            const form = document.getElementById('userForm');
            form.reset();
            
            // Resetear vista previa
            document.getElementById('userPreview').classList.remove('show');
            
            // Resetear foto
            document.getElementById('photoPreview').classList.remove('show');
            document.getElementById('photoUpload').classList.remove('dragover');
            document.getElementById('uploadText').textContent = 'Haz clic o arrastra una imagen aquí';
            document.getElementById('uploadText').style.fontWeight = '600';
            document.getElementById('fileInfo').classList.remove('show');
            document.getElementById('previewAvatarImg').style.display = 'none';
            document.getElementById('previewAvatarText').style.display = 'block';
            
            // Resetear estilos de validación
            const inputs = form.querySelectorAll('.form-input, .form-select');
            inputs.forEach(input => input.style.borderColor = '');
        }
    }

    // Inicializar
    document.addEventListener('DOMContentLoaded', function() {
        updatePreview();
        
        // Configurar drag & drop para la foto
        const photoUpload = document.getElementById('photoUpload');
        const fileInput = document.getElementById('foto_perfil');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            photoUpload.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            photoUpload.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            photoUpload.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            photoUpload.classList.add('dragover');
        }
        
        function unhighlight() {
            photoUpload.classList.remove('dragover');
        }
        
        photoUpload.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                
                // Disparar evento change para procesar el archivo
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        }
        
        // Prevenir envío con Enter en campos individuales
        const formInputs = document.querySelectorAll('.form-input');
        formInputs.forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && e.target.type !== 'submit') {
                    e.preventDefault();
                }
            });
        });
        
        // Mejorar accesibilidad
        document.querySelectorAll('.form-label').forEach(label => {
            const inputId = label.getAttribute('for');
            if (inputId) {
                const input = document.getElementById(inputId);
                if (input) {
                    label.style.cursor = 'pointer';
                }
            }
        });
    });
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>