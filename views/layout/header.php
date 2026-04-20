<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Obtenemos los datos de la sesión (Asegúrate de que tu controlador de Login o Update guarde 'user_foto')
$nombre   = $_SESSION['user_nombre'] ?? $_SESSION['user_name'] ?? '';
$apellido = $_SESSION['user_apellido'] ?? '';
$email    = $_SESSION['user_email'] ?? '';
$foto     = $_SESSION['user_foto'] ?? ''; // <--- Nueva variable para la foto real

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

// Si solo tenemos user_name, separarlo en nombre y apellido
if (empty($nombre) && isset($_SESSION['user_name'])) {
    $parts = explode(' ', $_SESSION['user_name'], 2);
    $nombre = $parts[0] ?? '';
    $apellido = $parts[1] ?? '';
}

$usuario = trim($nombre . ' ' . $apellido);

$avatarFallback = 'https://ui-avatars.com/api/?name=' . urlencode($usuario ?: 'Usuario') . '&background=00D094&color=fff&size=48&font-size=0.35&bold=true';

$logoWebp = $basePath . '/assets/img/logos/logo_plasticos_universales.webp';
$logoPng = $basePath . '/assets/img/logos/logo_plasticos_universales.png';

$foto = trim((string)$foto);
$fotoPublicUrl = '';
if ($foto !== '') {
    if (filter_var($foto, FILTER_VALIDATE_URL)) {
        $fotoPublicUrl = $foto;
    } else {
        $foto = ltrim(str_replace('\\', '/', $foto), '/');
        if ($foto === '') {
            $fotoPublicUrl = '';
        } elseif (strpos($foto, 'assets/') === 0 || strpos($foto, 'uploads/') === 0) {
            $fotoPublicUrl = $basePath . '/' . $foto;
        } elseif (strpos($foto, 'user_') === 0) {
            $fotoPublicUrl = $basePath . '/assets/uploads/usuarios/' . $foto;
        } else {
            $fotoPublicUrl = $basePath . '/' . $foto;
        }
    }
}
?>

<header class="app-header">
    <div class="header-container">
        <!-- Logo -->
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/dashboard" class="logo-container">
            <img src="<?= htmlspecialchars($logoWebp, ENT_QUOTES, 'UTF-8') ?>" class="logo-img" alt="Plásticos Universales" onerror="this.onerror=null;this.src='<?= htmlspecialchars($logoPng, ENT_QUOTES, 'UTF-8') ?>';">
            <div class="brand-text">
                <span class="brand-main">Plásticos</span>
                <span class="brand-sub">Universales</span>
            </div>
        </a>
        
        <!-- User Profile -->
        <div class="user-profile" onclick="toggleProfileMenu(event)">
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($usuario ?: 'Usuario'); ?></span>
                <span class="user-email"><?php echo htmlspecialchars($email ?: 'Sin Correo'); ?></span>
            </div>
            
            <div class="avatar-wrapper">
                <?php if (!empty($fotoPublicUrl)): ?>
                    <!-- Si el usuario tiene una foto registrada, la mostramos -->
                    <img src="<?= htmlspecialchars($fotoPublicUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Usuario" class="user-avatar" onerror="this.onerror=null;this.src='<?= htmlspecialchars($avatarFallback, ENT_QUOTES, 'UTF-8') ?>';">
                <?php else: ?>
                    <!-- Si no tiene foto, usamos el avatar generado por iniciales (Tu lógica actual) -->
                    <img src="<?= htmlspecialchars($avatarFallback, ENT_QUOTES, 'UTF-8') ?>" alt="Usuario" class="user-avatar">
                <?php endif; ?>
                <div class="status-indicator"></div>
            </div>
            
            <div class="profile-dropdown" id="profileDropdown">
                <div class="dropdown-header"><strong>Mi Cuenta</strong></div>
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Perfil&action=mi_perfil"> <i data-lucide="user"></i> Mi Perfil</a>
                <a href="#"> <i data-lucide="settings"></i> Configuración</a>
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Perfil&action=mi_actividad"> <i data-lucide="activity"></i> Mi Actividad</a>
                <div class="dropdown-divider"></div>
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/logout" class="logout-link"> <i data-lucide="log-out"></i> Salir</a>
            </div>
        </div>
    </div>
</header>

<style>
/* Se mantienen todos tus estilos Mint Premium exactamente iguales */
:root { 
    --mint: #00D094;
    --mint-soft: #F0FFF9;
    --dark-text: #1A202C;
    --muted-text: #718096;
    --header-bg: #ffffff;
}
.app-header { 
    background: var(--header-bg); 
    padding: 0.6rem 2.5rem; 
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); 
    position: sticky; 
    top: 0; 
    z-index: 1000; 
    width: 100%;
    border-top: 4px solid var(--mint);
    box-sizing: border-box;
}
.header-container { max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; width: 100%; }
.logo-container { display: flex; align-items: center; gap: 12px; text-decoration: none; }
.brand-text { display: flex; flex-direction: column; line-height: 1; }
.brand-main { font-size: 1.4rem; font-weight: 800; color: var(--dark-text); letter-spacing: -0.5px; }
.brand-sub { font-size: 0.9rem; font-weight: 600; color: var(--mint); text-transform: uppercase; letter-spacing: 2px; }
.logo-img { height: 50px; width: auto; }
.user-profile { display: flex; align-items: center; gap: 1rem; position: relative; cursor: pointer; padding: 0.4rem 0.8rem; border-radius: 50px; transition: all 0.3s ease; border: 1px solid transparent; }
.user-profile:hover { background-color: var(--mint-soft); border-color: rgba(0, 208, 148, 0.1); }
.user-info { display: flex; flex-direction: column; align-items: flex-end; }
.user-name { font-weight: 800; font-size: 0.9rem; color: var(--dark-text); }
.user-email { font-size: 0.75rem; color: var(--muted-text); }
.avatar-wrapper { position: relative; }
.user-avatar { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 0 0 2px var(--mint); background: #eee; }
.status-indicator { position: absolute; bottom: 2px; right: 2px; width: 12px; height: 12px; background: #48BB78; border: 2px solid white; border-radius: 50%; }
.profile-dropdown { position: absolute; top: calc(100% + 12px); right: 0; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); min-width: 220px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.12); padding: 0.8rem; display: none; z-index: 1001; border: 1px solid rgba(0,0,0,0.05); overflow: hidden; }
.dropdown-header { padding: 0.5rem 1.2rem; font-size: 0.7rem; text-transform: uppercase; color: var(--muted-text); letter-spacing: 1px; }
.profile-dropdown.active { display: block; animation: slideDown 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
.profile-dropdown a { display: flex; align-items: center; gap: 12px; padding: 0.7rem 1.2rem; color: var(--dark-text); text-decoration: none; font-size: 0.9rem; font-weight: 600; border-radius: 12px; transition: all 0.2s; }
.profile-dropdown a:hover { background-color: var(--mint); color: white; }
.dropdown-divider { height: 1px; background: #f1f5f9; margin: 0.5rem 0; }
.logout-link:hover { background-color: #FEE2E2 !important; color: #DC2626 !important; }
@keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 768px) { .user-info, .brand-text { display: none; } .logo-img { height: 40px; } }
</style>

<script>
// Mismo script que pasaste para el toggle
function toggleProfileMenu(e) {
    e.stopPropagation();
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('active');
}
document.addEventListener('click', function(event) {
    if (!event.target.closest('.user-profile')) {
        const dropdown = document.getElementById('profileDropdown');
        if (dropdown && dropdown.classList.contains('active')) {
            dropdown.classList.remove('active');
        }
    }
});
</script>