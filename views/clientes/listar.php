<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/main.css') ?: time(); ?>">

<!-- Cargamos Lucide para que los iconos se vean igual de limpios que en Usuarios -->
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    :root {
        --mint: #00D094;
        --mint-light: #E6FFFA;
        --bg: #F8FAFB;
        --text-dark: #2D3748;
        --text-gray: #718096;
        --white: #FFFFFF;
        --border: #EDF2F7;
        --radius: 20px;
    }

    .clientes-main {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        background-color: var(--bg) !important;
        font-family: 'Inter', sans-serif;
    }

    /* HEADER LIMPIO (Estilo Usuarios) */
    .clientes-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
    }

    .header-info h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0;
        letter-spacing: -1px;
    }

    .header-info p {
        color: var(--text-gray);
        margin: 5px 0 0;
        font-size: 1rem;
        font-weight: 500;
    }

    /* BOTONES MINT PREMIUM */
    .clientes-return-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 50px;
        background: white;
        color: var(--text-gray);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid var(--border);
        transition: 0.2s;
    }

    .btn-primary {
        background: var(--mint);
        color: white !important;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        box-shadow: 0 10px 20px rgba(0, 208, 148, 0.15);
        transition: 0.3s;
    }

    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 15px 25px rgba(0, 208, 148, 0.25); }

    /* FILTROS MINIMALISTAS (Estilo Usuarios) */
    .clientes-filters {
        background: white;
        padding: 1rem;
        border-radius: var(--radius);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        display: grid;
        grid-template-columns: 1fr 220px auto;
        gap: 15px;
        align-items: center;
        margin-bottom: 2rem;
        border: 1px solid var(--border);
    }

    .clientes-filter-group {
        display: flex;
        align-items: center;
        background: #F8FAFB;
        border-radius: 12px;
        padding: 0 15px;
        border: 1px solid var(--border);
    }

    .clientes-filter-group label { display: none; } /* Ocultamos etiquetas para modo minimalista */

    .clientes-filter-group input,
    .clientes-filter-group select {
        width: 100%;
        border: none;
        background: transparent;
        padding: 12px;
        font-weight: 600;
        color: var(--text-dark);
        outline: none;
    }

    #clearFilters {
        background: none;
        border: none;
        color: var(--text-gray);
        font-weight: 700;
        cursor: pointer;
        padding: 0 10px;
    }

    /* TABLA LIGERA Y AIREADA */
    .card.clientes-card {
        background: white;
        border-radius: var(--radius);
        padding: 1rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        border: 1px solid var(--border);
    }

    .clientes-table {
        width: 100%;
        border-collapse: collapse;
    }

    .clientes-table thead {
        border-bottom: 2px solid var(--bg);
    }

    .clientes-table th {
        padding: 1.2rem;
        text-align: left;
        color: var(--text-gray);
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .clientes-table td {
        padding: 1.5rem 1.2rem;
        border-bottom: 1px solid var(--bg);
        vertical-align: middle;
        font-weight: 600;
        color: var(--text-dark);
    }

    .clientes-table tbody tr:hover { background: #FCFDFF; }

    /* ACCIONES ESTILO USUARIOS (Iconos en cuadros) */
    .clientes-actions {
        display: flex;
        gap: 8px;
    }

    .clientes-actions .btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-info { background: #E6FFFA; color: var(--mint); }      /* Lupa/Ordenes */
    .btn-outline { background: #EBF4FF; color: #3182CE; }   /* Editar */
    .btn-danger { background: #FFF5F5; color: #E53E3E; }    /* Eliminar */

    .btn:hover { transform: scale(1.1); }

    /* MODAL LIMPIO */
    .modal-content {
        border-radius: var(--radius);
        padding: 2.5rem;
        box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        border: 1px solid var(--border);
    }

    .modal-header {
        background: transparent !important;
        border-bottom: 1px solid var(--border);
        color: var(--text-dark) !important;
        padding: 0 0 1.5rem 0;
    }

    .modal-header h2 { font-weight: 800; color: var(--text-dark); }

    .cliente-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        padding: 1rem;
    }

    .cliente-modal-overlay.active {
        display: flex;
    }

    .cliente-modal {
        width: min(860px, 96vw);
        max-height: 90vh;
        overflow: auto;
        background: #fff;
        border-radius: 18px;
        border: 1px solid var(--border);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.22);
    }

    .cliente-modal-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.8rem;
        padding: 1rem 1.1rem;
        border-bottom: 1px solid var(--border);
    }

    .cliente-modal-title {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--text-dark);
    }

    .cliente-modal-subtitle {
        margin: 0.2rem 0 0;
        color: var(--text-gray);
        font-size: 0.88rem;
    }

    .cliente-modal-close {
        border: 1px solid var(--border);
        background: #fff;
        border-radius: 10px;
        width: 34px;
        height: 34px;
        cursor: pointer;
    }

    .cliente-modal-body {
        padding: 1rem 1.1rem 1.2rem;
    }

    .cliente-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.7rem;
    }

    .cliente-detail-card {
        border: 1px solid #e7edf3;
        border-radius: 12px;
        padding: 0.7rem;
        background: #fcfdff;
    }

    .cliente-detail-card.full {
        grid-column: 1 / -1;
    }

    .cliente-detail-label {
        display: block;
        color: var(--text-gray);
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 0.25rem;
        font-weight: 700;
    }

    .cliente-detail-value {
        color: var(--text-dark);
        font-weight: 600;
        white-space: pre-line;
        word-break: break-word;
    }

    .shipping-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0.6rem;
    }

    .shipping-table th,
    .shipping-table td {
        border-bottom: 1px solid #eef2f7;
        padding: 0.5rem 0.35rem;
        text-align: left;
        font-size: 0.83rem;
    }

    .shipping-table th {
        color: var(--text-gray);
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.7rem;
    }
</style>

<main class="clientes-main">

<div class="clientes-header">
    <div class="header-info">
        <h1>Gestión de Clientes</h1>
        <p>Administra tu cartera comercial de forma eficiente.</p>
    </div>
    <div class="header-actions">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/ventas" class="clientes-return-btn">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Regresar
        </a>
    </div>
</div>

<div class="clientes-toolbar">
    <span class="clientes-count" style="font-weight: 800; color: var(--text-gray);">
        <span id="clientesCount" style="color: var(--mint);"><?= (int) count($clientes) ?></span> clientes registrados
    </span>
    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=crearCliente" class="btn-primary">
        <i data-lucide="plus"></i> Crear nuevo cliente
    </a>
</div>

<?php if (empty($clientes)): ?>
    <div class="card clientes-empty" style="background:white; border-radius: 20px; padding: 5rem; text-align: center;">
        <i data-lucide="folder-open" style="width: 50px; height: 50px; color: var(--mint); margin-bottom: 1rem;"></i>
        <h3>No hay clientes registrados</h3>
        <p><a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=crearCliente" style="color: var(--mint); font-weight: 800;">Crear el primer cliente -></a></p>
    </div>
<?php else: ?>
    <div class="card clientes-card">
        <div class="clientes-filters">
            <div class="clientes-filter-group">
                <i data-lucide="search" style="color: var(--text-gray); width: 18px;"></i>
                <input id="clienteSearch" type="text" placeholder="Buscador por nombre, email o dirección...">
            </div>
            <div class="clientes-filter-group" style="padding: 0 10px;">
                <select id="clienteField">
                    <option value="all">Ver todo</option>
                    <option value="name">Por nombre</option>
                    <option value="address">Por dirección</option>
                </select>
            </div>
            <button id="clearFilters" type="button">Limpiar Filtros</button>
        </div>

        <div id="clientesNoResults" class="clientes-no-results" style="padding: 2rem; text-align: center; color: var(--text-gray); display: none;">
            No se encontraron coincidencias.
        </div>

        <div class="clientes-table-wrap">
            <table class="clientes-table" id="clientesTable">
                <thead>
                    <tr>
                        <th>Nombre / Empresa</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Email / Contacto</th>
                        <th style="text-align: right; padding-right: 2rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($clientes as $c): ?>
                    <?php
                        $contactoCliente = $c['nombre_contacto'] ?? ($c['contact_name'] ?? ($c['contacto'] ?? ''));
                    ?>
                    <tr
                        onclick="abrirModalCliente(this);"
                        data-customer-id="<?= (int) $c['customer_id'] ?>"
                        data-nombre="<?= htmlspecialchars($c['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-email="<?= htmlspecialchars($c['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-contacto="<?= htmlspecialchars($contactoCliente ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-telefono="<?= htmlspecialchars($c['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-direccion="<?= htmlspecialchars($c['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-notes="<?= htmlspecialchars($c['notes'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-shipping="<?= htmlspecialchars($c['shipping_addresses_json'] ?? '[]', ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <td style="font-weight: 800;"><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= htmlspecialchars($c['telefono'] ?? '-') ?></td>
                        <td class="direccion-cell" style="color: var(--text-gray); font-size: 0.85rem;">
                            <?php
                                $direccion = (string)($c['direccion'] ?? '');
                                $len = function_exists('mb_strlen') ? mb_strlen($direccion) : strlen($direccion);
                                $cut = function_exists('mb_substr') ? mb_substr($direccion, 0, 40) : substr($direccion, 0, 40);
                                $resumenDireccion = $len > 40 ? $cut . '...' : $direccion;
                                echo htmlspecialchars($resumenDireccion !== '' ? $resumenDireccion : '-');
                            ?>
                        </td>
                        <td style="color: var(--text-gray);">
                            <div><?= htmlspecialchars($c['email'] ?? '-') ?></div>
                            <div style="font-size:0.8rem;"><?= htmlspecialchars($contactoCliente ?: 'Sin contacto') ?></div>
                        </td>
                        <td onclick="event.stopPropagation();">
                            <div class="clientes-actions" style="justify-content: flex-end;">
                                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=verOrdenesCliente&customer_id=<?= (int) $c['customer_id'] ?>" class="btn btn-info" title="Órdenes">
                                    <i data-lucide="shopping-cart" style="width: 18px;"></i>
                                </a>
                                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=editarCliente&id=<?= (int) $c['customer_id'] ?>" class="btn btn-outline" title="Editar">
                                    <i data-lucide="edit-3" style="width: 18px;"></i>
                                </a>
                                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=eliminarCliente&id=<?= (int) $c['customer_id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar?');" title="Eliminar">
                                    <i data-lucide="trash-2" style="width: 18px;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div id="clienteModal" class="cliente-modal-overlay" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="cliente-modal">
        <div class="cliente-modal-head">
            <div>
                <h3 class="cliente-modal-title" id="clienteModalTitle">Detalle del cliente</h3>
                <p class="cliente-modal-subtitle">Información comercial y de envío</p>
            </div>
            <button type="button" class="cliente-modal-close" id="clienteModalClose">✕</button>
        </div>
        <div class="cliente-modal-body" id="clienteModalBody"></div>
    </div>
</div>

<!-- Tu lógica JS (Búsqueda y Modal) se mantiene exacta aquí abajo -->
<script>
    lucide.createIcons(); // Activar iconos Lucide

    (function () {
        const table = document.getElementById('clientesTable');
        const searchInput = document.getElementById('clienteSearch');
        const fieldSelect = document.getElementById('clienteField');
        const clearButton = document.getElementById('clearFilters');
        const countNode = document.getElementById('clientesCount');
        if (!table || !searchInput) return;

        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const normalize = (v) => v.toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

        const applyFilters = () => {
            const term = normalize(searchInput.value);
            let count = 0;
            rows.forEach(row => {
                const show = normalize(row.innerText).includes(term);
                row.style.display = show ? '' : 'none';
                if(show) count++;
            });
            countNode.textContent = count;
        };
        searchInput.addEventListener('input', applyFilters);
        clearButton.addEventListener('click', () => { searchInput.value = ''; applyFilters(); });
    })();

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function parseShipping(raw) {
        try {
            const parsed = JSON.parse(raw || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function abrirModalCliente(row) {
        if (!row) return;

        const modal = document.getElementById('clienteModal');
        const body = document.getElementById('clienteModalBody');
        const title = document.getElementById('clienteModalTitle');
        const closeBtn = document.getElementById('clienteModalClose');

        modal.__lastTrigger = row;

        const customerId = row.dataset.customerId || '';
        const nombre = row.dataset.nombre || '';
        const email = row.dataset.email || '';
        const contacto = row.dataset.contacto || '';
        const telefono = row.dataset.telefono || '';
        const direccion = row.dataset.direccion || '';
        const notes = row.dataset.notes || '';
        const shipping = parseShipping(row.dataset.shipping || '[]');

        title.textContent = `Detalle: ${nombre || 'Cliente'}`;

        const shippingRows = shipping.map((item) => `
            <tr>
                <td>${escapeHtml(item.contacto || '-')}</td>
                <td>${escapeHtml(item.telefono || '-')}</td>
                <td>${escapeHtml(item.email || '-')}</td>
                <td>${escapeHtml(item.direccion || '-')}</td>
            </tr>
        `).join('');

        body.innerHTML = `
            <div class="cliente-detail-grid">
                <div class="cliente-detail-card">
                    <span class="cliente-detail-label">ID Cliente</span>
                    <div class="cliente-detail-value">${escapeHtml(customerId || '-')}</div>
                </div>
                <div class="cliente-detail-card">
                    <span class="cliente-detail-label">Persona de contacto</span>
                    <div class="cliente-detail-value">${escapeHtml(contacto || '-')}</div>
                </div>
                <div class="cliente-detail-card">
                    <span class="cliente-detail-label">Email</span>
                    <div class="cliente-detail-value">${escapeHtml(email || '-')}</div>
                </div>
                <div class="cliente-detail-card">
                    <span class="cliente-detail-label">Teléfono</span>
                    <div class="cliente-detail-value">${escapeHtml(telefono || '-')}</div>
                </div>
                <div class="cliente-detail-card full">
                    <span class="cliente-detail-label">Dirección principal</span>
                    <div class="cliente-detail-value">${escapeHtml(direccion || '-')}</div>
                </div>
                <div class="cliente-detail-card full">
                    <span class="cliente-detail-label">Notas</span>
                    <div class="cliente-detail-value">${escapeHtml(notes || 'Sin notas')}</div>
                </div>
                <div class="cliente-detail-card full">
                    <span class="cliente-detail-label">Direcciones de envío adicionales</span>
                    ${shipping.length ? `
                        <table class="shipping-table">
                            <thead>
                                <tr>
                                    <th>Contacto</th>
                                    <th>Teléfono</th>
                                    <th>Email</th>
                                    <th>Dirección</th>
                                </tr>
                            </thead>
                            <tbody>${shippingRows}</tbody>
                        </table>
                    ` : '<div class="cliente-detail-value">Sin direcciones de envío adicionales</div>'}
                </div>
            </div>
        `;

        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
        if (closeBtn && typeof closeBtn.focus === 'function') {
            closeBtn.focus();
        }
    }

    function cerrarModalCliente() {
        const modal = document.getElementById('clienteModal');
        const activeEl = document.activeElement;
        if (activeEl && modal.contains(activeEl) && typeof activeEl.blur === 'function') {
            activeEl.blur();
        }
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');

        const trigger = modal.__lastTrigger;
        if (trigger && typeof trigger.focus === 'function') {
            setTimeout(() => trigger.focus(), 0);
        }
    }

    document.getElementById('clienteModalClose')?.addEventListener('click', cerrarModalCliente);
    document.getElementById('clienteModal')?.addEventListener('click', function (event) {
        if (event.target === this) cerrarModalCliente();
    });
</script>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>