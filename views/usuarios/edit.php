<?php
// views/usuarios/edit.php — DISEÑO MINT PREMIUM CON LÓGICA 100% ORIGINAL PRESERVADA
if (session_status() === PHP_SESSION_NONE) session_start();

// permisos
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) {
    header('Location: /dashboard?error=no_permission');
    exit;
}

// El controlador debe pasar $usuario y $roles
if (!isset($usuario) || !is_array($usuario)) {
    header('Location: /usuarios?error=usuario_no_encontrado');
    exit;
}

$error = $_GET['error'] ?? ($_SESSION['error'] ?? '');
$success = $_GET['success'] ?? ($_SESSION['success'] ?? '');
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Editar Usuario - Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --mint-dark: #00B386;
            --bg-body: #F8FAFB;
            --text-main: #1A202C;
            --text-muted: #718096;
            --radius-lg: 28px;
            --radius-pill: 50px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        body { background: var(--bg-body) !important; font-family: 'Inter', sans-serif; color: var(--text-main); margin: 0; padding: 0; }
        .main-container { max-width: 1000px; margin: 2rem auto; padding: 0 1.5rem; }

        /* HEADER MODERNO */
        .module-header { padding: 2.5rem; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow); margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; border: 1px solid rgba(0,0,0,0.02); }
        .header-info h1 { font-size: 1.8rem; font-weight: 800; margin: 0; color: #2D3748; }

        /* CREDENCIAL DINÁMICA (PREVIEW) */
        .user-preview-card {
            background: linear-gradient(135deg, #1A202C 0%, #2D3748 100%);
            padding: 2.5rem; border-radius: var(--radius-lg); color: white;
            display: flex; align-items: center; gap: 2.5rem; margin-bottom: 2.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15); position: relative; overflow: hidden;
        }
        .preview-avatar {
            width: 130px; height: 130px; border-radius: 35px; background: rgba(255,255,255,0.05);
            border: 3px solid var(--mint); display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem; font-weight: 800; overflow: hidden; flex-shrink: 0;
        }
        .preview-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .preview-info h3 { font-size: 2.2rem; margin: 0; font-weight: 800; color: white; }
        .preview-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px; color: #A0AEC0; font-size: 0.95rem; }
        .preview-meta i { color: var(--mint); margin-right: 8px; }
        .preview-badge { background: var(--mint); color: #1A202C; padding: 5px 15px; border-radius: 50px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; margin-top: 15px; display: inline-block; }

        /* FORMULARIO */
        .form-section { background: white; padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow); margin-bottom: 2rem; }
        .section-title { font-size: 1.3rem; font-weight: 800; margin-bottom: 2rem; display: flex; align-items: center; gap: 12px; color: #2D3748; border-bottom: 2px solid #F7FAFC; padding-bottom: 12px; }
        .section-title i { color: var(--mint); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 1.5rem; }
        .form-label { display: block; font-weight: 700; margin-bottom: 10px; font-size: 0.95rem; color: #4A5568; }
        .form-input, .form-select { width: 100%; padding: 0.9rem 1.2rem; border-radius: 15px; border: 2px solid #EDF2F7; background: #F8FAFB; outline: none; transition: all 0.3s; font-size: 1rem; box-sizing: border-box; }
        .form-input:focus, .form-select:focus { border-color: var(--mint); background: white; box-shadow: 0 0 0 5px var(--mint-soft); }

        /* ESTILOS DOCUMENTOS EXISTENTES */
        .doc-item { background: #F8FAFB; padding: 15px; border-radius: 15px; border: 1px solid #EDF2F7; display: flex; align-items: center; gap: 15px; margin-bottom: 10px; }
        .doc-icon { width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--mint); font-size: 1.2rem; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .btn-view { background: var(--mint); color: white; padding: 8px 15px; border-radius: 10px; text-decoration: none; font-size: 0.8rem; font-weight: 700; }
        .btn-delete { background: #FFF5F5; color: #F56565; padding: 8px 15px; border-radius: 10px; border: none; cursor: pointer; font-size: 0.8rem; font-weight: 700; }

        /* BOTONES */
        .btn-main { padding: 1rem 2.5rem; border-radius: var(--radius-pill); font-weight: 800; border: none; cursor: pointer; display: flex; align-items: center; gap: 10px; font-size: 1rem; text-decoration: none; transition: all 0.3s; }
        .btn-save { background: var(--mint); color: white; box-shadow: 0 10px 20px rgba(0, 208, 148, 0.2); }
        .btn-save:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0, 208, 148, 0.3); }

        @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } .preview-meta { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php $__usuarioEdit = $usuario; require_once __DIR__ . '/../layout/header.php'; $usuario = $__usuarioEdit; ?>

    <div class="main-container">
        <!-- HEADER -->
        <div class="module-header">
            <div class="header-info">
                <h1>Editar Perfil de Usuario</h1>
                <p>Modifica los datos del sistema para: <?= htmlspecialchars($usuario['nombre']) ?></p>
            </div>
            <a href="/usuarios" class="btn-main" style="background:white; color:var(--text-muted); border:2px solid #EDF2F7;">Regresar</a>
        </div>

        <?php if (!empty($success)): ?><div style="background:#DCFCE7; color:#166534; padding:1.2rem; border-radius:15px; margin-bottom:1.5rem; font-weight:700;"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div style="background:#FEE2E2; color:#991B1B; padding:1.2rem; border-radius:15px; margin-bottom:1.5rem; font-weight:700;"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <!-- CREDENCIAL DINÁMICA -->
        <div class="user-preview-card" id="userPreview">
            <div class="preview-avatar" id="previewAvatar">
                <?php if (!empty($usuario['foto'])): ?>
                    <img id="previewAvatarImg" src="<?= htmlspecialchars('/' . ltrim($usuario['foto'], '/')) ?>">
                    <div id="previewAvatarText" style="display:none;">?</div>
                <?php else: ?>
                    <div id="previewAvatarText">?</div>
                    <img id="previewAvatarImg" style="display:none;">
                <?php endif; ?>
            </div>
            <div class="preview-info">
                <h3 id="previewName"><?= htmlspecialchars(($usuario['nombre'] ?? '') . ' ' . ($usuario['apellido'] ?? '')) ?></h3>
                <div class="preview-meta">
                    <span id="previewEmail"><i class="fas fa-envelope"></i> <?= htmlspecialchars($usuario['email'] ?? '') ?></span>
                    <span id="previewTelefono"><i class="fas fa-phone"></i> Teléfono: <?= htmlspecialchars($usuario['telefono'] ?? '-') ?></span>
                    <span id="previewDireccion" style="grid-column: span 2;"><i class="fas fa-map-marker-alt"></i> Dirección: <?= htmlspecialchars($usuario['direccion'] ?? '-') ?></span>
                </div>
                <div>
                    <span class="preview-badge" id="previewRole"><?= htmlspecialchars($roles[array_search($usuario['role_id'], array_column($roles, 'role_id'))]['nombre'] ?? 'Usuario') ?></span>
                    <span class="preview-badge" style="background:rgba(255,255,255,0.1); color:white;"><?= strtoupper($usuario['estado'] ?? 'ACTIVO') ?></span>
                </div>
            </div>
        </div>

        <form action="/usuarios/update" method="POST" enctype="multipart/form-data" id="editForm" onsubmit="return validateForm()">
            <!-- CAMPOS OCULTOS (LÓGICA ORIGINAL) -->
            <?php if (!empty($user_token)): ?>
                <input type="hidden" name="user_token" value="<?= htmlspecialchars($user_token) ?>">
            <?php else: ?>
                <input type="hidden" name="user_id" value="<?= intval($usuario['user_id'] ?? 0) ?>">
            <?php endif; ?>
            <?php if (!empty($csrf_token)): ?>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <?php endif; ?>

            <!-- DATOS BÁSICOS -->
            <div class="form-section">
                <h2 class="section-title"><i data-lucide="user"></i> Información Personal</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-user"></i> Nombre(s) *</label>
                        <input type="text" name="nombre" id="nombre" class="form-input" required value="<?= htmlspecialchars($_POST['nombre'] ?? $usuario['nombre'] ?? '') ?>" oninput="updatePreview()">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-user-tag"></i> Apellido(s)</label>
                        <input type="text" name="apellido" id="apellido" class="form-input" value="<?= htmlspecialchars($_POST['apellido'] ?? $usuario['apellido'] ?? '') ?>" oninput="updatePreview()">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-envelope"></i> Email *</label>
                        <input type="email" name="email" id="email" class="form-input" required value="<?= htmlspecialchars($_POST['email'] ?? $usuario['email'] ?? '') ?>" oninput="updatePreview()">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-phone"></i> Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-input" value="<?= htmlspecialchars($_POST['telefono'] ?? $usuario['telefono'] ?? '') ?>" oninput="updatePreview()">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-map-marker-alt"></i> Dirección Particular</label>
                    <input type="text" name="direccion" id="direccion" class="form-input" value="<?= htmlspecialchars($_POST['direccion'] ?? $usuario['direccion'] ?? '') ?>" oninput="updatePreview()">
                </div>
            </div>

            <!-- SEGURIDAD -->
            <div class="form-section">
                <h2 class="section-title"><i data-lucide="shield"></i> Seguridad y Rol</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Rol del Usuario *</label>
                        <select name="role_id" id="role_id" class="form-select" required onchange="updatePreview()">
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['role_id'] ?>" <?= (intval($usuario['role_id'] ?? 0) === intval($role['role_id'])) ? 'selected' : '' ?>><?= $role['nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Estado de Cuenta</label>
                        <select name="estado" id="estado" class="form-select" required>
                            <option value="activo" <?= ($usuario['estado'] ?? '') === 'activo' ? 'selected' : '' ?>>Activo</option>
                            <option value="inactivo" <?= ($usuario['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Contraseña (Vacío para no cambiar)</label>
                    <input type="password" name="password" id="password" class="form-input" placeholder="Nueva contraseña si desea cambiarla">
                </div>

                <div class="form-group" style="padding: 12px; border: 1px solid #EDF2F7; border-radius: 15px; background: #F8FAFB;">
                    <label style="display:flex; align-items:center; gap:10px; font-weight:700; color:#2D3748; margin:0;">
                        <input
                            type="checkbox"
                            name="whatsapp_stock_alerts"
                            value="1"
                            <?= !empty($usuario['whatsapp_stock_alerts']) ? 'checked' : '' ?>
                        >
                        Recibir alertas de inventario por WhatsApp
                    </label>
                    <div style="margin-top:6px; font-size:0.82rem; color:var(--text-muted);">
                        Solo los usuarios marcados aqui recibiran mensajes automáticos de inventario bajo.
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto de Perfil</label>
                    <input type="file" name="foto_perfil" id="foto_perfil" class="form-input" accept="image/*" onchange="previewPhoto(event)">
                    <?php if (!empty($usuario['foto'])): ?>
                        <div style="margin-top:10px; color:var(--text-muted); font-size:0.85rem;">Foto actual: <img src="<?= htmlspecialchars('/' . ltrim($usuario['foto'], '/')) ?>" style="height:35px; border-radius:5px; margin-left:10px; vertical-align:middle;"></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- DOCUMENTACIÓN -->
            <div class="form-section">
                <h2 class="section-title"><i data-lucide="folder-open"></i> Documentación del Usuario</h2>
                
                <?php if (!empty($documentos)): ?>
                    <div style="margin-bottom:2rem;">
                        <h4 style="margin-bottom:15px; font-size:0.9rem; color:var(--text-muted);">DOCUMENTOS EXISTENTES:</h4>
                        <?php 
                        $tiposDoc = [
                            'expediente' => ['n' => 'Expediente', 'i' => 'fa-file-alt'],
                            'acta_nacimiento' => ['n' => 'Acta de Nacimiento', 'i' => 'fa-file-alt'],
                            'ine' => ['n' => 'INE', 'i' => 'fa-id-card'],
                            'curp' => ['n' => 'CURP', 'i' => 'fa-file-alt'],
                            'comprobante_domicilio' => ['n' => 'Comprobante de Domicilio', 'i' => 'fa-home'],
                            'no_antecedentes_penales' => ['n' => 'No Antecedentes Penales', 'i' => 'fa-certificate']
                        ];
                        foreach ($documentos as $doc): 
                            $t = $tiposDoc[$doc['tipo_documento']] ?? ['n' => $doc['tipo_documento'], 'i' => 'fa-file'];
                        ?>
                            <div class="doc-item" id="doc-<?= $doc['documento_id'] ?>">
                                <div class="doc-icon"><i class="fas <?= $t['i'] ?>"></i></div>
                                <div style="flex:1">
                                    <div style="font-weight:800; font-size:0.9rem"><?= $t['n'] ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted)"><?= $doc['nombre_archivo'] ?></div>
                                </div>
                                <a href="/<?= ltrim($doc['ruta_archivo'], '/') ?>" target="_blank" class="btn-view">VER</a>
                                <button type="button" onclick="eliminarDocumento(<?= $doc['documento_id'] ?>)" class="btn-delete">BORRAR</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <h4 style="margin-bottom:15px; font-size:0.9rem; color:var(--text-muted);">SUBIR O REEMPLAZAR:</h4>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Expediente</label><input type="file" name="doc_expediente" class="form-input" onchange="mostrarNombreArchivo(this, 'info_expediente')"><small id="info_expediente"></small></div>
                    <div class="form-group"><label class="form-label">Acta de Nacimiento</label><input type="file" name="doc_acta_nacimiento" class="form-input" onchange="mostrarNombreArchivo(this, 'info_acta')"><small id="info_acta"></small></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">INE / Identificación</label><input type="file" name="doc_ine" class="form-input" onchange="mostrarNombreArchivo(this, 'info_ine')"><small id="info_ine"></small></div>
                    <div class="form-group"><label class="form-label">CURP</label><input type="file" name="doc_curp" class="form-input" onchange="mostrarNombreArchivo(this, 'info_curp')"><small id="info_curp"></small></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Comprobante Domicilio</label><input type="file" name="doc_comprobante_domicilio" class="form-input" onchange="mostrarNombreArchivo(this, 'info_comprobante')"><small id="info_comprobante"></small></div>
                    <div class="form-group"><label class="form-label">No Antecedentes Penales</label><input type="file" name="doc_no_antecedentes" class="form-input" onchange="mostrarNombreArchivo(this, 'info_antecedentes')"><small id="info_antecedentes"></small></div>
                </div>
            </div>

            <!-- CONTACTOS DE EMERGENCIA -->
            <div class="form-section">
                <h2 class="section-title"><i data-lucide="phone-call"></i> Contactos de Emergencia</h2>
                <?php $contacto1 = $contactos_emergencia[0] ?? null; $contacto2 = $contactos_emergencia[1] ?? null; ?>
                
                <div style="background:#FBFDFF; border:1px solid #EDF2F7; padding:2rem; border-radius:18px; margin-bottom:2rem; position:relative;">
                    <h4 style="margin:0 0 1.5rem; color:var(--mint);">Contacto Principal</h4>
                    <?php if ($contacto1): ?>
                        <input type="hidden" name="contacto1_id" value="<?= $contacto1['contacto_id'] ?>">
                        <button type="button" onclick="eliminarContacto(<?= $contacto1['contacto_id'] ?>)" class="btn-delete" style="position:absolute; top:20px; right:20px;">Eliminar</button>
                    <?php endif; ?>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Nombre Completo</label><input type="text" name="contacto1_nombre" class="form-input" value="<?= htmlspecialchars($contacto1['nombre_contacto'] ?? '') ?>"></div>
                        <div class="form-group"><label class="form-label">Relación</label>
                            <select name="contacto1_relacion" class="form-select">
                                <option value="">Seleccione...</option>
                                <?php foreach (['Padre','Madre','Hermano/a','Hijo/a','Esposo/a','Pareja','Amigo/a','Otro'] as $rel): ?>
                                    <option value="<?= $rel ?>" <?= ($contacto1['relacion'] ?? '') === $rel ? 'selected' : '' ?>><?= $rel ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Teléfono Principal</label><input type="tel" name="contacto1_telefono" class="form-input" value="<?= htmlspecialchars($contacto1['telefono'] ?? '') ?>"></div>
                        <div class="form-group"><label class="form-label">Teléfono Alternativo</label><input type="tel" name="contacto1_telefono_alt" class="form-input" value="<?= htmlspecialchars($contacto1['telefono_alternativo'] ?? '') ?>"></div>
                    </div>
                </div>

                <div style="background:#FBFDFF; border:1px solid #EDF2F7; padding:2rem; border-radius:18px; position:relative;">
                    <h4 style="margin:0 0 1.5rem; color:var(--mint);">Contacto Secundario</h4>
                    <?php if ($contacto2): ?>
                        <input type="hidden" name="contacto2_id" value="<?= $contacto2['contacto_id'] ?>">
                        <button type="button" onclick="eliminarContacto(<?= $contacto2['contacto_id'] ?>)" class="btn-delete" style="position:absolute; top:20px; right:20px;">Eliminar</button>
                    <?php endif; ?>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Nombre Completo</label><input type="text" name="contacto2_nombre" class="form-input" value="<?= htmlspecialchars($contacto2['nombre_contacto'] ?? '') ?>"></div>
                        <div class="form-group"><label class="form-label">Relación</label>
                            <select name="contacto2_relacion" class="form-select">
                                <option value="">Seleccione...</option>
                                <?php foreach (['Padre','Madre','Hermano/a','Hijo/a','Esposo/a','Pareja','Amigo/a','Otro'] as $rel): ?>
                                    <option value="<?= $rel ?>" <?= ($contacto2['relacion'] ?? '') === $rel ? 'selected' : '' ?>><?= $rel ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Teléfono Principal</label><input type="tel" name="contacto2_telefono" class="form-input" value="<?= htmlspecialchars($contacto2['telefono'] ?? '') ?>"></div>
                        <div class="form-group"><label class="form-label">Teléfono Alternativo</label><input type="tel" name="contacto2_telefono_alt" class="form-input" value="<?= htmlspecialchars($contacto2['telefono_alternativo'] ?? '') ?>"></div>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:15px; margin-top:30px;">
                <button type="submit" class="btn-main btn-save"><i data-lucide="save"></i> GUARDAR CAMBIOS</button>
                <a href="/usuarios" class="btn-main" style="background:white; color:var(--text-main); border:2px solid #EDF2F7;">CANCELAR</a>
            </div>
        </form>
    </div>

    <script>
        lucide.createIcons();
        const rolesMap = <?= json_encode(array_column($roles ?? [], 'nombre', 'role_id')) ?>;

        function mostrarNombreArchivo(input, infoId) {
            const el = document.getElementById(infoId);
            if (input.files[0]) {
                const size = (input.files[0].size / 1024 / 1024).toFixed(2);
                el.innerHTML = `<i class="fas fa-check"></i> ${input.files[0].name} (${size}MB)`;
                el.style.color = "var(--mint)";
            }
        }

        async function eliminarDocumento(id) {
            if (!confirm('¿Deseas eliminar este documento permanentemente?')) return;
            try {
                const res = await fetch(`/usuarios/deleteDocument?id=${id}`);
                const data = await res.json();
                if (data.success) {
                    document.getElementById(`doc-${id}`).style.opacity = '0';
                    setTimeout(() => document.getElementById(`doc-${id}`).remove(), 300);
                } else alert('Error: ' + data.message);
            } catch (e) { alert('Error de conexión'); }
        }

        async function eliminarContacto(id) {
            if (!confirm('¿Eliminar este contacto?')) return;
            try {
                const res = await fetch(`/usuarios/deleteContact?id=${id}`);
                const data = await res.json();
                if (data.success) location.reload();
                else alert('Error: ' + data.message);
            } catch (e) { alert('Error de conexión'); }
        }

        function updatePreview() {
            const n = document.getElementById('nombre').value;
            const a = document.getElementById('apellido').value;
            const e = document.getElementById('email').value;
            const t = document.getElementById('telefono').value;
            const d = document.getElementById('direccion').value;
            const r = document.getElementById('role_id').value;

            document.getElementById('previewName').innerText = (n + ' ' + a).trim() || 'Nombre del Usuario';
            document.getElementById('previewEmail').innerHTML = '<i class="fas fa-envelope"></i> ' + (e || 'email@ejemplo.com');
            document.getElementById('previewTelefono').innerHTML = '<i class="fas fa-phone"></i> Teléfono: ' + (t || '-');
            document.getElementById('previewDireccion').innerHTML = '<i class="fas fa-map-marker-alt"></i> Dirección: ' + (d || '-');
            document.getElementById('previewRole').innerText = rolesMap[r] || 'Usuario';

            if(n) document.getElementById('previewAvatarText').innerText = n.charAt(0).toUpperCase() + (a ? a.charAt(0).toUpperCase() : '');
        }

        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.getElementById('previewAvatarImg');
                    img.src = e.target.result; img.style.display = 'block';
                    document.getElementById('previewAvatarText').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }

        function validateForm() {
            const email = document.getElementById('email').value;
            const nombre = document.getElementById('nombre').value.trim();
            if(!nombre || !email.includes('@')) {
                alert('Faltan campos obligatorios.'); return false;
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', updatePreview);
    </script>
</body>
</html>