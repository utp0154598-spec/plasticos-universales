<?php
require_once __DIR__ . '/../../app/middlewares/auth.php';

if (!isset($usuarios)) { $usuarios = []; }
if (!isset($rolesDb)) { $rolesDb = [ 1 => 'Administrador', 3 => 'Operador' ]; }

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
if ($basePath === '/' || $basePath === '\\') { $basePath = ''; }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Gestión de Usuarios - Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    /* 1. MANTENEMOS TODO TU DISEÑO ORIGINAL EXACTO */
    :root {
        --mint: #00D094;
        --mint-soft: #F0FFF9;
        --mint-dark: #00B386;
        --bg-body: #F8FAFB;
        --text-main: #1A202C;
        --text-muted: #718096;
        --radius-pill: 50px;
        --radius-lg: 28px;
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    }

    body {
        background-color: var(--bg-body) !important;
        font-family: 'Inter', sans-serif;
        color: var(--text-main);
        margin: 0;
        padding-bottom: 50px;
    }

    .main-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2.5rem 1.5rem;
    }

    .module-header {
        margin-bottom: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .title-pill {
        background: var(--mint-soft);
        color: var(--mint);
        padding: 0.5rem 1.2rem;
        border-radius: var(--radius-pill);
        font-weight: 800;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.8rem;
        display: inline-block;
    }

    .module-title h1 {
        font-size: 2.4rem;
        font-weight: 800;
        margin: 0;
        letter-spacing: -1px;
    }

    .module-title p {
        color: var(--text-muted);
        margin: 0.4rem 0 0;
        font-size: 1.1rem;
    }

    .header-actions { display: flex; gap: 10px; }
    
    .btn-premium {
        padding: 0.8rem 1.5rem;
        border-radius: var(--radius-pill);
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-mint {
        background: var(--mint);
        color: white;
        box-shadow: 0 8px 20px rgba(0, 208, 148, 0.25);
    }

    .btn-mint:hover { background: var(--mint-dark); transform: translateY(-3px); }

    .btn-back {
        background: white;
        color: var(--text-muted);
        border: 1px solid #E2E8F0;
    }

    .btn-back:hover { background: #F7FAFC; color: var(--text-main); }

    .alert-success { background: #DCFCE7; color: #166534; padding: 1rem 1.5rem; border-radius: 15px; margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; font-weight: 600; border: 1px solid #BBF7D0; }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: white;
        padding: 1.8rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        border: 1px solid rgba(0,0,0,0.02);
        position: relative;
        transition: transform 0.3s ease;
    }

    .stat-card:hover { transform: translateY(-5px); }

    .stat-icon {
        width: 45px;
        height: 45px;
        background: var(--mint-soft);
        color: var(--mint);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 1rem;
    }

    .stat-number { font-size: 2.2rem; font-weight: 800; line-height: 1; }
    .stat-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 600; margin-top: 0.3rem; }

    .filters-bar {
        background: white;
        padding: 1.2rem 2rem;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow);
    }

    .search-box { flex: 1; position: relative; }
    .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
    .search-box input {
        width: 100%;
        padding: 0.8rem 1rem 0.8rem 45px;
        border: 1px solid #E2E8F0;
        border-radius: var(--radius-pill);
        background: #F8FAFB;
        outline: none;
        transition: all 0.3s;
    }

    .search-box input:focus { border-color: var(--mint); background: white; box-shadow: 0 0 0 4px var(--mint-soft); }

    .filter-select {
        padding: 0.8rem 1.5rem;
        border-radius: var(--radius-pill);
        border: 1px solid #E2E8F0;
        background: #F8FAFB;
        outline: none;
        min-width: 180px;
    }

    .table-container {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.02);
    }

    table { width: 100%; border-collapse: collapse; }
    th { 
        padding: 1.5rem 2rem; 
        text-align: left; 
        background: #FBFDFD; 
        color: var(--text-muted); 
        font-size: 0.8rem; 
        text-transform: uppercase; 
        letter-spacing: 1px;
        border-bottom: 1px solid #F0F4F8; 
    }
    td { padding: 1.5rem 2rem; border-bottom: 1px solid #F0F4F8; vertical-align: middle; }

    .user-cell { display: flex; align-items: center; gap: 1rem; cursor: pointer; }
    .user-avatar-small { 
        width: 42px; height: 42px; border-radius: 50%; 
        background: var(--mint-soft); color: var(--mint);
        display: flex; align-items: center; justify-content: center; font-weight: 800;
        border: 2px solid white; box-shadow: 0 0 0 2px var(--mint);
        overflow: hidden;
    }

    .user-name-cell { font-weight: 800; color: var(--text-dark); font-size: 1rem; line-height: 1.2; }
    .user-email-cell { font-size: 0.85rem; color: var(--text-muted); }

    .badge { padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.75rem; font-weight: 800; display: inline-flex; align-items: center; gap: 5px; }
    .badge-active { background: #DCFCE7; color: #166534; }
    .badge-inactive { background: #FEE2E2; color: #991B1B; }
    .badge-role { background: #EBF4FF; color: #1E40AF; }

    .action-btns { display: flex; gap: 12px; }
    .action-btn { 
        width: 35px; height: 35px; border-radius: 10px; 
        display: flex; align-items: center; justify-content: center;
        border: none; cursor: pointer; transition: all 0.2s;
        text-decoration: none; font-size: 0.9rem;
    }
    .btn-view { background: #F0FFF9; color: var(--mint); }
    .btn-edit { background: #F0F4F8; color: #556987; }
    .btn-edit:hover { background: #E2E8F0; color: var(--text-main); }
    .btn-status { background: #FFFBEB; color: #D97706; }
    .btn-delete { background: #FEE2E2; color: #EF4444; }
    .btn-delete:hover { background: #FECACA; }

    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 32, 44, 0.35); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center; }
    .modal { background: white; border-radius: var(--radius-lg); width: 90%; max-width: 800px; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
    .modal-header { padding: 2rem; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center; background: white; }
    .modal-header h2 { margin: 0; font-weight: 800; font-size: 1.5rem; display: flex; align-items: center; gap: 12px; }
    .close-modal { background: #F1F5F9; border: none; font-size: 1.2rem; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; color: #64748B; font-weight: 800; }
    .modal-body { padding: 2.5rem; }

    /* ------------------------------------------------------------- */
    /* 2. AQUÍ ESTÁ EL ÚNICO CAMBIO: MEDIA QUERIES PARA RESPONSIVIDAD */
    /* ------------------------------------------------------------- */
    @media (max-width: 850px) {
        .main-wrapper { padding: 1rem; }
        
        /* Ajustar Header */
        .module-header { flex-direction: column; align-items: center; text-align: center; }
        .header-actions { width: 100%; justify-content: center; }
        .module-title h1 { font-size: 1.8rem; }

        /* Ajustar Filtros */
        .filters-bar { flex-direction: column; padding: 1rem; }
        .filter-select { width: 100%; }

        /* Ajustar Tabla (Permite scroll lateral para no cortar botones) */
        .table-container { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { min-width: 800px; } /* Evita que las columnas se aplasten */

        /* Ajustar Modal para que no se salga */
        .modal { width: 95%; height: auto; margin: 10px; }
        #modalContent > div { grid-template-columns: 1fr !important; } /* Colapsar cuadrícula del modal a 1 columna */
    }

    @media (max-width: 480px) {
        /* En pantallas muy pequeñas, los botones de acción del header se apilan */
        .header-actions { flex-direction: column; width: 100%; }
        .btn-premium { width: 100%; justify-content: center; }
    }
</style>

</head>

<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <div class="main-wrapper">
        <!-- HEADER -->
        <div class="module-header">
            <div class="module-title">
                <span class="title-pill">Gestión de Personal</span>
                <h1><i class="fas fa-users" style="color: var(--mint); margin-right: 12px;"></i> Gestión de Usuarios</h1>
                <p>Administra accesos y perfiles de Plásticos Universales</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo $basePath; ?>/dashboard" class="btn-premium btn-back"><i data-lucide="arrow-left"></i> Regresar</a>
                <?php if (isset($_SESSION['user_role']) && intval($_SESSION['user_role']) === 1): ?>
                    <a href="<?php echo $basePath; ?>/usuarios/create" class="btn-premium btn-mint"><i data-lucide="user-plus"></i> Nuevo Usuario</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="content">
            <?php if (isset($_GET['success']) || isset($_SESSION['success'])): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> Acción completada correctamente.
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- STATS (4 TARJETAS) -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#F0F4F8; color:#1866A2;"><i class="fas fa-users"></i></div>
                    <div class="stat-number"><?php echo count($usuarios); ?></div>
                    <div class="stat-label">Total Usuarios</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#F0FFF9; color:var(--mint);"><i class="fas fa-user-check"></i></div>
                    <div class="stat-number"><?php echo count(array_filter($usuarios, fn($u) => (($u['estado'] ?? '') === 'activo'))); ?></div>
                    <div class="stat-label">Activos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#EFF6FF; color:#3B82F6;"><i class="fas fa-shield-alt"></i></div>
                    <div class="stat-number"><?php echo count(array_filter($usuarios, fn($u) => (int)($u['role_id'] ?? 0) === 1)); ?></div>
                    <div class="stat-label">Administradores</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#FFF5F5; color:#F56565;"><i class="fas fa-user-clock"></i></div>
                    <div class="stat-number"><?php echo count(array_filter($usuarios, fn($u) => (($u['estado'] ?? '') === 'inactivo'))); ?></div>
                    <div class="stat-label">Inactivos</div>
                </div>
            </div>

            <!-- FILTROS -->
            <div class="filters-bar">
                <div class="search-box">
                    <i data-lucide="search"></i>
                    <input type="text" id="searchInput" placeholder="Buscar por nombre o email...">
                </div>
                <select class="filter-select" id="statusFilter">
                    <option value="">Todos los Estados</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>

            <!-- TABLA -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario):
                            $rolNombre = $rolesDb[$usuario['role_id']] ?? 'Usuario';
                            $iniciales = strtoupper(substr((string)($usuario['nombre'] ?? ''), 0, 1) . substr((string)($usuario['apellido'] ?? ''), 0, 1));
                            $nombreCompleto = trim((string)($usuario['nombre'] ?? '') . ' ' . (string)($usuario['apellido'] ?? ''));
                            $estado = (string)($usuario['estado'] ?? 'inactivo');
                            $estadoBadge = $estado === 'activo' ? 'active' : 'inactive';
                            $fotoUsuario = trim((string)($usuario['foto'] ?? ''));
                            $fotoUrl = '';
                            if ($fotoUsuario !== '') {
                                $fotoLimpia = ltrim($fotoUsuario, '/');
                                $fotoUrl = (stripos($fotoUsuario, 'http://') === 0 || stripos($fotoUsuario, 'https://') === 0) ? $fotoUsuario : $basePath . '/' . $fotoLimpia;
                            }
                        ?>
                        <tr class="user-row" data-name="<?php echo htmlspecialchars(strtolower($nombreCompleto . ' ' . (string)($usuario['email'] ?? ''))); ?>" data-status="<?php echo htmlspecialchars($estado); ?>">
                            <td>
                                <div class="user-cell" onclick="viewUserDetails(<?php echo (int)$usuario['user_id']; ?>)">
                                    <div class="user-avatar-small">
                                        <?php if ($fotoUrl !== ''): ?>
                                            <img src="<?php echo htmlspecialchars($fotoUrl); ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <?php endif; ?>
                                        <span style="<?php echo $fotoUrl !== '' ? 'display:none;' : 'display:flex;'; ?>"><?php echo htmlspecialchars($iniciales); ?></span>
                                    </div>
                                    <div>
                                        <div class="user-name-cell"><?php echo htmlspecialchars($nombreCompleto); ?></div>
                                        <div class="user-email-cell"><?php echo htmlspecialchars((string)($usuario['email'] ?? '')); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-role"><?php echo htmlspecialchars($rolNombre); ?></span></td>
                            <td><span class="badge badge-<?php echo $estadoBadge; ?>"><?php echo htmlspecialchars(ucfirst($estado)); ?></span></td>
                            <td>
                                <div class="action-btns">
                                    <!-- Ver Detalles -->
                                    <button type="button" onclick="viewUserDetails(<?php echo (int)$usuario['user_id']; ?>)" class="action-btn btn-view" title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <!-- Editar -->
                                    <a href="<?php echo $basePath; ?>/usuarios/edit?id=<?php echo (int)$usuario['user_id']; ?>" class="action-btn btn-edit" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <!-- Toggle Estado -->
                                    <?php if (isset($_SESSION['user_role']) && intval($_SESSION['user_role']) === 1): ?>
                                        <?php $accionToggle = ($estado === 'activo') ? 'desactivar' : 'activar'; ?>
                                        <?php $iconoToggle = ($estado === 'activo') ? 'fa-user-slash' : 'fa-user-check'; ?>
                                        <button type="button" onclick="toggleUserStatus(<?php echo (int)$usuario['user_id']; ?>, '<?php echo $accionToggle; ?>', '<?php echo htmlspecialchars($nombreCompleto, ENT_QUOTES); ?>')" class="action-btn btn-status" title="<?php echo ucfirst($accionToggle); ?>">
                                            <i class="fas <?php echo $iconoToggle; ?>"></i>
                                        </button>
                                    <?php endif; ?>

                                    <!-- Eliminar -->
                                    <button type="button" onclick="showDeleteConfirm(<?php echo (int)$usuario['user_id']; ?>, '<?php echo htmlspecialchars((string)($usuario['nombre'] ?? ''), ENT_QUOTES); ?>')" class="action-btn btn-delete" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div class="modal-overlay" id="userModal">
        <div class="modal">
            <div class="modal-header">
                <h2><i class="fas fa-user-circle" style="color:var(--mint);"></i> Detalles del Usuario</h2>
                <button class="close-modal" type="button" onclick="closeModal()">×</button>
            </div>
            <div class="modal-body">
                <div id="modalContent"></div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        const BASE_PATH = <?php echo json_encode($basePath); ?>;
        const rolesDisponibles = <?php echo json_encode($rolesDb); ?>;

        async function viewUserDetails(userId) {
            try {
                const response = await fetch(BASE_PATH + '/usuarios/view?id=' + userId);
                if (!response.ok) throw new Error('No se pudo obtener el detalle del usuario');
                const usuario = await response.json();
                mostrarModalUsuario(usuario);
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('modalContent').innerHTML = '<p>No fue posible cargar los detalles del usuario.</p>';
                document.getElementById('userModal').style.display = 'flex';
            }
        }

        function escapeHtml(value) {
            return String(value || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        function mostrarModalUsuario(usuario) {
            const documentos = Array.isArray(usuario.documentos) ? usuario.documentos : [];
            const contactos = Array.isArray(usuario.contactos_emergencia) ? usuario.contactos_emergencia : [];
            
            const documentosHtml = documentos.length
                ? '<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:15px; margin-top:15px;">' + documentos.map(doc => {
                    return `<div style="padding:15px; background:#F8FAFB; border-radius:12px; border:1px solid #E2E8F0;">
                        <div style="font-weight:700; color:var(--mint); font-size:0.75rem; text-transform:uppercase;">${escapeHtml(doc.tipo_documento || 'Documento')}</div>
                        <div style="margin:5px 0 10px; font-size:0.9rem;">${escapeHtml(doc.nombre_archivo)}</div>
                        <a href="${normalizePhotoUrl(doc.ruta_archivo)}" target="_blank" style="color:var(--mint); text-decoration:none; font-weight:700; font-size:0.85rem;"><i class="fas fa-external-link-alt"></i> Ver</a>
                    </div>`;
                }).join('') + '</div>'
                : '<p style="color:var(--text-muted); font-style:italic;">Sin documentos registrados.</p>';

            const contactosHtml = contactos.length
                ? '<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:15px; margin-top:15px;">' + contactos.map(c => {
                    return `<div style="padding:15px; background:#F0FFF9; border-radius:12px; border:1px solid #BBF7D0;">
                        <div style="font-weight:800;">${escapeHtml(c.nombre_contacto)}</div>
                        <div style="font-size:0.8rem; color:#166534; font-weight:700;">${escapeHtml(c.relacion)}</div>
                        <div style="margin-top:8px; font-size:0.85rem;"><i class="fas fa-phone"></i> ${escapeHtml(c.telefono)}</div>
                    </div>`;
                }).join('') + '</div>'
                : '<p style="color:var(--text-muted); font-style:italic;">Sin contactos de emergencia.</p>';

            const iniciales = ((usuario.nombre || '').substring(0, 1) + (usuario.apellido || '').substring(0, 1)).toUpperCase();
            const fotoUrl = normalizePhotoUrl(usuario.foto);
            const rol = rolesDisponibles[usuario.role_id] || 'Usuario';

            document.getElementById('modalContent').innerHTML = `
                <div style="display:flex; align-items:center; gap:20px; margin-bottom:25px;">
                    <div style="width:70px; height:70px; border-radius:50%; background:var(--mint-soft); color:var(--mint); display:flex; align-items:center; justify-content:center; font-weight:800; font-size:1.5rem; border:3px solid white; box-shadow:0 0 0 2px var(--mint); overflow:hidden;">
                        ${fotoUrl ? `<img src="${fotoUrl}" style="width:100%; height:100%; object-fit:cover;">` : iniciales}
                    </div>
                    <div>
                        <h3 style="margin:0; font-size:1.4rem;">${escapeHtml(usuario.nombre)} ${escapeHtml(usuario.apellido)}</h3>
                        <span class="badge badge-role" style="margin-top:5px;">${escapeHtml(rol)}</span>
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:25px;">
                    <div style="background:#F8FAFB; padding:12px 15px; border-radius:12px;"><strong>Email:</strong><br>${escapeHtml(usuario.email)}</div>
                    <div style="background:#F8FAFB; padding:12px 15px; border-radius:12px;"><strong>Estado:</strong><br><span class="badge ${usuario.estado === 'activo' ? 'badge-active' : 'badge-inactive'}">${usuario.estado}</span></div>
                    <div style="grid-column: span 2; background:#F8FAFB; padding:12px 15px; border-radius:12px;"><strong>Dirección:</strong><br>${escapeHtml(usuario.direccion || 'No registrada')}</div>
                </div>
                <h4 style="border-left:4px solid var(--mint); padding-left:12px; margin:25px 0 10px; font-weight:800;">Documentación</h4> ${documentosHtml}
                <h4 style="border-left:4px solid var(--mint); padding-left:12px; margin:25px 0 10px; font-weight:800;">Emergencias</h4> ${contactosHtml}
            `;
            document.getElementById('userModal').style.display = 'flex';
        }

        function closeModal() { document.getElementById('userModal').style.display = 'none'; }

        function normalizePhotoUrl(path) {
            const val = String(path || '').trim();
            if(!val) return '';
            if(val.startsWith('http')) return val;
            return BASE_PATH + '/' + val.replace(/^\/+/, '');
        }

        function showDeleteConfirm(id, name) {
            if (confirm('¿Eliminar definitivamente a ' + name + '?')) window.location.href = BASE_PATH + '/usuarios/delete?id=' + id;
        }

        function toggleUserStatus(id, accion, name) {
            const t = accion === 'desactivar' ? 'desactivar' : 'activar';
            if (confirm('¿Desea ' + t + ' a ' + name + '?')) window.location.href = BASE_PATH + '/usuarios/toggle?id=' + id + '&accion=' + accion;
        }

        function aplicarFiltros() {
            const term = (document.getElementById('searchInput').value || '').toLowerCase();
            const status = document.getElementById('statusFilter').value;
            document.querySelectorAll('.user-row').forEach(row => {
                const name = row.dataset.name || '';
                const rowStatus = row.dataset.status || '';
                row.style.display = (name.includes(term) && (!status || rowStatus === status)) ? '' : 'none';
            });
        }
    </script>

    <?php include __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>