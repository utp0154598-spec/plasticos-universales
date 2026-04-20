<?php
// views/auth/login.php
require_once __DIR__ . '/../../app/controllers/AuthController.php';

// Usar el controlador para manejar TODO el proceso de login
$error = AuthController::login();

// Si llegamos aquí, es porque:
// 1. No hay POST (primer acceso)
// 2. Hubo un error en el login (credenciales incorrectas)
// 3. Ya hay redirección en el controlador si login es exitoso
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Plásticos Universales - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* ====== RESET Y CONFIGURACIÓN GLOBAL ====== */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    :root {
      --primary-color: #33515e;
      --secondary-color: #2ecc71;
      --accent-color: #3498db;
      --light-color: #ffffff;
      --dark-color: #021b0d;
      --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      --transition: all 0.3s ease;
    }

    body {
      min-height: 100vh;
      margin: 0;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, var(--primary-color), #62cf8f);
      overflow-x: hidden;
      padding: 20px;
      position: relative;
    }

    /* ====== BLOBS DE FONDO ====== */
    .blobs-container {
      position: fixed;
      width: 100%;
      height: 100%;
      z-index: 0;
      overflow: hidden;
    }

    .blob {
      position: absolute;
      width: clamp(200px, 40vw, 500px);
      height: clamp(200px, 40vw, 500px);
      background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.05));
      border-radius: 50%;
      animation: float 15s infinite ease-in-out;
      filter: blur(40px);
    }

    .blob:nth-child(1) { 
      top: -20%; 
      left: -15%; 
    }
    
    .blob:nth-child(2) { 
      bottom: -25%; 
      right: -15%; 
      animation-delay: 5s; 
      background: radial-gradient(circle at 70% 70%, rgba(46, 204, 113, 0.2), rgba(46, 204, 113, 0.05));
    }

    .blob:nth-child(3) { 
      top: 50%; 
      left: 70%; 
      animation-delay: 10s; 
      width: clamp(150px, 30vw, 350px);
      height: clamp(150px, 30vw, 350px);
    }

    @keyframes float {
      0% { transform: translateY(0) translateX(0) scale(1); }
      33% { transform: translateY(-40px) translateX(40px) scale(1.05); }
      66% { transform: translateY(20px) translateX(-20px) scale(0.95); }
      100% { transform: translateY(0) translateX(0) scale(1); }
    }

    /* ====== ENCABEZADO SUPERIOR ====== */
    .header {
      text-align: center;
      margin-bottom: clamp(15px, 4vw, 30px);
      z-index: 2;
      max-width: 90%;
    }

    .header img {
      width: clamp(80px, 18vw, 150px);
      height: auto;
      margin-bottom: clamp(5px, 2vw, 15px);
      filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
      transition: var(--transition);
    }

    .header h1 {
      color: var(--light-color);
      font-size: clamp(22px, 5.5vw, 36px);
      margin: 0;
      letter-spacing: 0.5px;
      text-shadow: 0 5px 15px rgba(0,0,0,0.3);
      font-weight: 600;
      line-height: 1.2;
    }

    .header p {
      color: rgba(255, 255, 255, 0.85);
      font-size: clamp(14px, 3.5vw, 18px);
      margin-top: 5px;
      max-width: 600px;
      font-weight: 300;
    }

    /* ====== TARJETA DE LOGIN ====== */
    .login-card {
      position: relative;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      padding: clamp(25px, 6vw, 45px);
      border-radius: 24px;
      width: 100%;
      max-width: 420px;
      color: var(--light-color);
      box-shadow: var(--shadow);
      animation: fadeIn 1s ease;
      z-index: 2;
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: var(--transition);
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-card h2 {
      text-align: center;
      margin-bottom: clamp(20px, 5vw, 30px);
      font-size: clamp(22px, 5vw, 28px);
      font-weight: 600;
      color: var(--light-color);
    }

    /* ====== GRUPOS DE INPUT ====== */
    .input-group {
    position: relative;
    margin-bottom: clamp(18px, 4vw, 24px);
    }

    .password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: rgba(255, 255, 255, 0.5);
    transition: var(--transition);
    z-index: 2;
    background: rgba(255, 255, 255, 0.1);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

.password-toggle:hover {
    color: var(--light-color);
    background: rgba(255, 255, 255, 0.15);
    transform: translateY(-50%) scale(1.1);
}

.password-toggle:active {
    transform: translateY(-50%) scale(0.95);
}

/* Ajustar padding del input para que no se superponga con el ícono */
.input-group input[type="password"],
.input-group input[type="text"] {
    padding-right: 60px; /* Espacio para el ícono */
}


    .input-group input {
      width: 100%;
      padding: clamp(14px, 3.5vw, 18px) 15px;
      background: rgba(255, 255, 255, 0.1);
      border: 1.5px solid rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      outline: none;
      color: var(--light-color);
      font-size: clamp(15px, 4vw, 17px);
      transition: var(--transition);
    }

    .input-group input:focus {
      border-color: rgba(255, 255, 255, 0.6);
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
    }

    .input-group input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .input-group label {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.7);
      font-size: clamp(14px, 3.5vw, 16px);
      pointer-events: none;
      transition: var(--transition);
      background: transparent;
      padding: 0 5px;
    }

    .input-group input:focus + label,
    .input-group input:not(:placeholder-shown) + label {
      top: 0;
      font-size: clamp(12px, 3vw, 14px);
      color: var(--light-color);
      background: rgba(2, 27, 13, 0.4);
      padding: 0 8px;
      border-radius: 4px;
    }

    /* ====== BOTÓN ====== */
    .login-btn {
      width: 100%;
      padding: clamp(14px, 3.5vw, 18px);
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      color: var(--light-color);
      font-size: clamp(15px, 4vw, 17px);
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-top: 10px;
      box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
    }

    .login-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }

    .login-btn:active {
      transform: translateY(-1px);
    }

    .login-btn i {
      font-size: 18px;
    }

    /* ====== MENSAJES ====== */
    .message {
      text-align: center;
      margin-top: 20px;
      font-size: clamp(14px, 3.5vw, 16px);
      opacity: 0;
      transition: opacity 0.4s ease;
      padding: 12px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.1);
    }

    .message.show {
      opacity: 1;
    }

    /* ====== FOOTER ====== */
    .footer {
      text-align: center;
      margin-top: clamp(25px, 6vw, 40px);
      color: rgba(255, 255, 255, 0.7);
      font-size: clamp(12px, 3vw, 14px);
      z-index: 2;
      width: 100%;
      max-width: 500px;
    }

    .footer a {
      color: var(--light-color);
      text-decoration: none;
      transition: var(--transition);
    }

    .footer a:hover {
      text-decoration: underline;
    }

    /* ====== MEDIA QUERIES ====== */
    @media (min-width: 768px) and (max-width: 1024px) {
      .login-card {
        max-width: 450px;
      }
      
      .header h1 {
        font-size: 40px;
      }
    }

    @media (max-height: 600px) and (orientation: landscape) {
      body {
        padding: 10px;
        justify-content: flex-start;
      }
      
      .header {
        margin-bottom: 15px;
      }
      
      .header img {
        width: 60px;
      }
      
      .header h1 {
        font-size: 24px;
      }
      
      .login-card {
        max-width: 400px;
        padding: 20px;
      }
    }

    @media (max-width: 360px) {
      .login-card {
        padding: 20px 18px;
      }
      
      .header h1 {
        font-size: 20px;
      }
      
      .header p {
        font-size: 14px;
      }
    }

    @media (min-width: 1200px) {
      .login-card {
        max-width: 480px;
      }
      
      .header h1 {
        font-size: 42px;
      }
    }

    /* ====== ACCESIBILIDAD ====== */
    @media (prefers-reduced-motion: reduce) {
      .blob, .login-card, button, .input-group input {
        animation: none;
        transition: none;
      }
    }
  </style>
</head>
<body>
  <!-- BLOBS DE FONDO -->
  <div class="blobs-container">
    <div class="blob"></div>
    <div class="blob"></div>
    <div class="blob"></div>
  </div>

  <!-- ENCABEZADO -->
  <div class="header">
    <img src="/intranet/assets/img/logos/logo_plasticos_universales.webp" alt="Logo de Plásticos Universales">
    <h1>Plásticos Universales</h1>
    <p>Sistema de gestión de inventario y ventas</p>
  </div>

  <!-- TARJETA DE LOGIN -->
  <div class="login-card">
    <h2>Iniciar Sesión</h2>

    <form method="POST" action="">
      <div class="input-group">
        <input type="email" name="email" id="email" required placeholder=" " autofocus>
        <label for="email">Email</label>
      </div>

      <div class="input-group">
          <input type="password" name="password" id="password" required placeholder=" ">
          <label for="password">Contraseña</label>
          <span class="password-toggle" onclick="togglePasswordVisibility()">
              <i class="fas fa-eye" id="password-eye"></i>
          </span>
      </div>

      <button type="submit" class="login-btn">
        <i class="fas fa-sign-in-alt"></i>
        <span>Entrar al sistema</span>
      </button>
    </form>

    <?php if (!empty($error)): ?>
      <div id="msg" class="message show" style="color: #e74c3c; background: rgba(231, 76, 60, 0.1);">
        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- FOOTER -->
  <div class="footer">
    <p>© <?php echo date('Y'); ?> Plásticos Universales · Sistema Interno</p>
    <p style="margin-top: 5px; font-size: 12px;">Versión 1.0.0</p>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const inputs = document.querySelectorAll('input');
      inputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
          if (e.key === 'Enter') {
            this.form.submit();
          }
        });
      });

      // Si hay un error, mantenerlo visible por 5 segundos
      const errorMsg = document.getElementById('msg');
      if (errorMsg) {
        setTimeout(() => {
          errorMsg.style.opacity = '0.5';
        }, 5000);
      }
    });

    // ====== FUNCIÓN PARA MOSTRAR/OCULTAR CONTRASEÑA ======
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const passwordEye = document.getElementById('password-eye');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordEye.classList.remove('fa-eye');
        passwordEye.classList.add('fa-eye-slash');
        passwordEye.title = 'Ocultar contraseña';
    } else {
        passwordInput.type = 'password';
        passwordEye.classList.remove('fa-eye-slash');
        passwordEye.classList.add('fa-eye');
        passwordEye.title = 'Mostrar contraseña';
    }
}

// También puedes agregar funcionalidad con tecla Enter
document.getElementById('password').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        // Si quieres que al presionar Enter se envíe el formulario
        this.form.submit();
    }
});
  </script>
</body>
</html>