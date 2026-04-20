<?php
require_once __DIR__ . '/../../app/middlewares/auth.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/models/CustomerModel.php';

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

$customerModel = new CustomerModel();
$customers = $customerModel->getAll();
$customersJson = json_encode($customers, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Muestras | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= time(); ?>">

    <style>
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
            -webkit-font-smoothing: antialiased;
        }

        .main-wrapper { 
            max-width: 1400px; 
            margin: 0 auto; 
            padding: clamp(1rem, 3vw, 2.5rem); 
        }

        /* HEADER */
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
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.8rem;
            display: inline-block;
        }

        .module-title h1 {
            font-size: clamp(1.8rem, 5vw, 2.4rem);
            font-weight: 800;
            margin: 0;
            letter-spacing: -1.5px;
        }

        .btn-back-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            padding: 0.8rem 1.5rem;
            border-radius: var(--radius-pill);
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: var(--shadow);
            transition: all 0.3s;
            border: 1px solid #E2E8F0;
        }
        .btn-back-pill:hover { transform: translateX(-5px); color: var(--text-main); border-color: var(--mint); }

        /* TOOLBAR */
        .toolbar-mint {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .count-pill { 
            background: white; 
            padding: 0.6rem 1.2rem; 
            border-radius: 50px; 
            font-weight: 700; 
            color: var(--text-muted); 
            font-size: 0.9rem; 
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .btn-mint-plus {
            background: var(--mint);
            color: white;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            font-weight: 800;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(0, 208, 148, 0.25);
            transition: all 0.3s;
            text-transform: none;
        }
        .btn-mint-plus:hover { background: var(--mint-dark); transform: translateY(-3px); }

        /* FILTROS */
        .filter-section {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: var(--radius-lg);
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            align-items: flex-end;
            border: 1px solid rgba(0,0,0,0.02);
        }
        .filter-group { display: flex; flex-direction: column; gap: 6px; }
        .filter-group label { font-size: 0.7rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .filter-group input, .filter-group select {
            padding: 0.75rem 1.2rem;
            border: 1px solid #E2E8F0;
            border-radius: 50px;
            background: #F8FAFB;
            outline: none;
            font-size: 0.85rem;
            font-family: inherit;
            transition: all 0.3s;
        }
        .filter-group input:focus { border-color: var(--mint); background: white; box-shadow: 0 0 0 3px var(--mint-soft); }

        .btn-reset-mint {
            background: #F1F5F9;
            color: var(--text-muted);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-reset-mint:hover { background: #E2E8F0; color: var(--text-main); }

        /* TABLA MINT */
        .samples-container {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.02);
        }
        .samples-table { width: 100%; border-collapse: collapse; min-width: 900px; }
        .samples-table th { 
            padding: 1.2rem; 
            text-align: left; 
            background: #FBFDFD; 
            color: var(--text-muted); 
            font-size: 0.7rem; 
            text-transform: uppercase; 
            border-bottom: 1px solid #F1F5F9; 
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .samples-table td { padding: 1.2rem; border-bottom: 1px solid #F1F5F9; vertical-align: top; font-size: 0.9rem; line-height: 1.5; }

        .status-badge { 
            padding: 0.4rem 1rem; 
            border-radius: 50px; 
            font-weight: 800; 
            font-size: 0.7rem; 
            text-transform: uppercase; 
            display: inline-flex; 
            align-items: center; 
            gap: 5px; 
            white-space: nowrap;
        }
        .status-pendiente { background: #FFF7ED; color: #9A3412; }
        .status-finalizado { background: #DCFCE7; color: #166534; }

        .btn-action-circle { 
            width: 38px; height: 38px; border-radius: 50%;
            border: none; cursor: pointer; transition: all 0.2s; 
            background: #F1F5F9; color: var(--text-muted);
            display: flex; align-items: center; justify-content: center;
        }
        .btn-action-circle:hover { background: var(--mint-soft); color: var(--mint-dark); transform: scale(1.1); }

        .btn-action-circle.btn-danger:hover { background: #FEF2F2; color: #DC2626; }

        .sample-actions { display: flex; align-items: center; justify-content: center; gap: 8px; }

        .samples-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            padding: 12px;
        }
        .sample-card {
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 14px;
            background: #FFFFFF;
        }
        .sample-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }
        .sample-card-folio {
            font-weight: 800;
            color: var(--text-main);
            font-size: 0.95rem;
        }
        .sample-card-client {
            font-weight: 700;
            color: var(--mint-dark);
            margin-bottom: 8px;
        }
        .sample-card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
        }
        .sample-card-item {
            border: 1px solid #F1F5F9;
            border-radius: 12px;
            padding: 8px 10px;
            background: #F8FAFB;
        }
        .sample-card-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--text-muted);
            font-weight: 800;
            margin-bottom: 3px;
        }
        .sample-card-value {
            font-size: 0.86rem;
            color: var(--text-main);
            line-height: 1.35;
        }
        .sample-card-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            border-top: 1px solid #F1F5F9;
            padding-top: 10px;
        }

        .detail-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px 20px;
        }
        .detail-item {
            background: #F8FAFB;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.85rem 1rem;
        }
        .detail-item.full { grid-column: span 2; }
        .detail-label {
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .detail-value { font-size: 0.9rem; color: var(--text-main); font-weight: 600; word-break: break-word; }

        /* MODAL MINT */
        .sample-modal {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(8px);
            z-index: 9999; display: none; align-items: center; justify-content: center;
            opacity: 0; transition: opacity 0.3s ease;
        }
        .sample-modal.active { display: flex; opacity: 1; }
        .sample-modal-content {
            background: white; border-radius: var(--radius-lg);
            width: 90%; max-width: 650px; max-height: 90vh;
            overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            display: flex; flex-direction: column;
        }
        .sample-modal-header {
            padding: 1.5rem 2rem; border-bottom: 1px solid #F1F5F9;
            display: flex; justify-content: space-between; align-items: center;
            background: white;
        }
        .sample-modal-header strong { font-size: 1.4rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }

        .btn-close-modal {
            background: #F8FAFB; border: none; width: 36px; height: 36px;
            border-radius: 50%; color: var(--text-muted); cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all 0.2s;
        }
        .btn-close-modal:hover { background: #FFF1F2; color: #E11D48; transform: rotate(90deg); }

        .sample-modal-body { padding: 2rem; overflow-y: auto; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: span 2; }
        .form-group label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; }
        .form-group input, .form-group select, .form-group textarea {
            padding: 0.8rem 1.2rem; border: 1px solid #E2E8F0; border-radius: 12px;
            background: #F8FAFB; font-family: inherit; font-size: 0.9rem; outline: none; transition: all 0.3s;
        }
        .form-group input:focus { border-color: var(--mint); background: white; }

        .modal-actions {
            margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #F1F5F9;
            display: flex; justify-content: flex-end; gap: 12px;
        }
        .btn-cancel-modal {
            background: #F1F5F9; color: var(--text-muted); border: none;
            padding: 0.8rem 1.8rem; border-radius: 50px; font-weight: 700;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-cancel-modal:hover { background: #E2E8F0; color: var(--text-main); }

        /* UTILS */
        .animate-spin { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .toast {
            position: fixed; top: 100px; right: 30px; z-index: 10000;
            padding: 1rem 2rem; border-radius: 15px; color: white;
            font-weight: 800; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        @media (max-width: 768px) {
            .main-wrapper { padding: 1rem; }
            .module-header { margin-bottom: 1.2rem; }
            .module-header, .toolbar-mint {
                flex-direction: column;
                align-items: stretch;
                gap: 0.8rem;
            }
            .btn-back-pill, .btn-mint-plus, .count-pill { width: 100%; justify-content: center; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .filter-section {
                grid-template-columns: 1fr;
                padding: 1rem;
            }
            .filter-group input,
            .filter-group select,
            .btn-reset-mint {
                width: 100%;
            }
            .samples-container { overflow-x: hidden; }
            .samples-table { min-width: 0; }
            .sample-card-grid { grid-template-columns: 1fr; }
            .sample-card-actions { justify-content: space-between; }
            .sample-card-actions .btn-action-circle { flex: 1; }
            .sample-modal-content { width: calc(100% - 20px); }
            .sample-modal-header,
            .sample-modal-body { padding: 1rem; }
            .modal-actions { flex-direction: column; }
            .modal-actions button { width: 100%; }
            .detail-list { grid-template-columns: 1fr; }
            .detail-item.full { grid-column: auto; }
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main class="main-wrapper">
    <!-- HEADER -->
    <div class="module-header">
        <div class="module-title">
            <span class="title-pill">Operaciones de Ventas</span>
            <h1>🧪 Muestras de Ventas</h1>
            <p style="color: var(--text-muted); margin-top: 5px;">Administra solicitudes de muestra con seguimiento.</p>
        </div>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/ventas" class="btn-back-pill">
            <i data-lucide="arrow-left"></i> Regresar a Ventas
        </a>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar-mint">
        <span class="count-pill">
            <i data-lucide="layers" style="width:16px; margin-right:5px; vertical-align:middle;"></i>
            <span id="samplesTotalTopCount">0</span> muestras totales
        </span>
        <button id="openSampleModalBtn" class="btn-mint-plus">
            <i data-lucide="plus-circle" style="width:20px;"></i> Generar nueva muestra
        </button>
    </div>

    <!-- FILTROS -->
    <div class="filter-section">
        <div class="filter-group">
            <label>Búsqueda</label>
            <input id="filterSampleText" type="text" placeholder="ID, color, aditivo...">
        </div>
        <div class="filter-group">
            <label>Cliente</label>
            <select id="filterSampleCustomer">
                <option value="">Todos los clientes</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Estatus</label>
            <select id="filterSampleStatus">
                <option value="">Todos</option>
                <option value="pendiente">Pendiente</option>
                <option value="finalizado">Finalizado</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Desde</label>
            <input id="filterSampleDateFrom" type="date">
        </div>
        <div class="filter-group">
            <label>Hasta</label>
            <input id="filterSampleDateTo" type="date">
        </div>
        <div class="filter-group">
            <button id="clearSampleFiltersBtn" class="btn-reset-mint">
                <i data-lucide="refresh-cw" style="width:16px;"></i> Limpiar
            </button>
        </div>
    </div>

    <!-- CONTENEDOR META -->
    <div style="margin-bottom: 1rem; font-size: 0.8rem; font-weight: 700; color: var(--text-muted); display: flex; gap: 20px; padding: 0 10px;">
        <span>TOTAL: <strong id="samplesTotalCount" style="color: var(--text-main);">0</strong></span>
        <span>FILTRADOS: <strong id="samplesFilteredCount" style="color: var(--mint-dark);">0</strong></span>
    </div>

    <!-- TABLA RESULTADOS -->
    <div class="samples-container" id="samplesContainer">
        <div style="padding: 50px; text-align: center; color: var(--text-muted);">
            <i data-lucide="loader" class="animate-spin" style="width:40px; height:40px; margin-bottom:15px; display:block; margin:0 auto;"></i>
            <p style="margin-top:15px; font-weight:700;">Obteniendo registros...</p>
        </div>
    </div>
</main>

<!-- MODAL -->
<div id="sampleModal" class="sample-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="sampleModalTitle">
    <div class="sample-modal-content">
        <div class="sample-modal-header">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="background:var(--mint-soft); width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; color:var(--mint);">
                    <i data-lucide="flask-conical"></i>
                </div>
                <strong id="sampleModalTitle">Generar Muestra</strong>
            </div>
            <button id="closeSampleModalBtn" class="btn-close-modal"><i data-lucide="x"></i></button>
        </div>
        <div class="sample-modal-body">
            <form id="sampleForm">
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="sampleCustomer">Cliente (Opcional)</label>
                        <select id="sampleCustomer">
                            <option value="">Sin cliente asignado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sampleWidth">Ancho (cm)*</label>
                        <input id="sampleWidth" type="number" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="sampleLength">Largo (cm)*</label>
                        <input id="sampleLength" type="number" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="sampleFuelle">Fuelle</label>
                        <input id="sampleFuelle" type="number" step="0.01" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label for="sampleGauge">Calibre*</label>
                        <input id="sampleGauge" type="number" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="sampleAditivo">Aditivo Técnico</label>
                        <input id="sampleAditivo" type="text" placeholder="Ej. UV, Antiestático">
                    </div>
                    <div class="form-group">
                        <label for="sampleColor">Color / Pigmento</label>
                        <input id="sampleColor" type="text" placeholder="Ej. Natural, Rojo">
                    </div>

                    <div class="form-group">
                        <label for="samplePaqueteria">Paquetería</label>
                        <input id="samplePaqueteria" type="text" placeholder="Ej. DHL, Estafeta">
                    </div>
                    <div class="form-group">
                        <label for="sampleNombreEnvio">Destinatario</label>
                        <input id="sampleNombreEnvio" type="text">
                    </div>
                    <div class="form-group full">
                        <label for="sampleDireccionEnvio">Dirección Completa</label>
                        <textarea id="sampleDireccionEnvio" rows="2" placeholder="Calle, número, colonia, CP"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="sampleTelefonoEnvio">Teléfono</label>
                        <input id="sampleTelefonoEnvio" type="text">
                    </div>
                    <div class="form-group">
                        <label for="sampleStatus">Estatus Inicial</label>
                        <select id="sampleStatus">
                            <option value="pendiente">Pendiente</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>
                </div>

                <div class="modal-actions">
                    <button type="button" id="cancelSampleBtn" class="btn-cancel-modal">Cancelar</button>
                    <button type="submit" id="sampleSubmitBtn" class="btn-mint-plus">Guardar solicitud</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="sampleDetailModal" class="sample-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="sampleDetailModalTitle">
    <div class="sample-modal-content">
        <div class="sample-modal-header">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="background:var(--mint-soft); width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; color:var(--mint);">
                    <i data-lucide="scan-search"></i>
                </div>
                <strong id="sampleDetailModalTitle">Detalle de Muestra</strong>
            </div>
            <button id="closeSampleDetailModalBtn" class="btn-close-modal"><i data-lucide="x"></i></button>
        </div>
        <div class="sample-modal-body">
            <div id="sampleDetailContent"></div>
            <div class="modal-actions">
                <button type="button" id="closeSampleDetailBtn" class="btn-cancel-modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    // --- LÓGICA ORIGINAL RESTAURADA COMPLETA ---
    const APP_BASE_PATH = <?= json_encode($basePath); ?>;
    const customers = <?= $customersJson ?: '[]'; ?>;
    const samplesContainer = document.getElementById('samplesContainer');
    const sampleModal = document.getElementById('sampleModal');
    const sampleDetailModal = document.getElementById('sampleDetailModal');
    const openSampleModalBtn = document.getElementById('openSampleModalBtn');
    let lastFocusedElement = null;
    let lastFocusedDetailElement = null;
    let allSamples = [];
    let editingSampleId = null;

    function formatDate(value) {
        if (!value) return 'N/D';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return escapeHtml(String(value));
        return date.toLocaleString('es-MX');
    }

    function findSampleById(id) {
        const sampleId = Number(id);
        return allSamples.find(item => Number(item.id) === sampleId) || null;
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showToast(message, type = 'success') {
        const existing = document.querySelector('.toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = `toast`;
        toast.style.background = type === 'success' ? 'var(--mint)' : '#E11D48';
        toast.innerHTML = `<div style="display:flex; align-items:center; gap:10px;"><i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}" style="width:20px;"></i> ${message}</div>`;
        document.body.appendChild(toast);
        lucide.createIcons();

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 2600);
    }

    function statusBadge(status) {
        const safe = status === 'finalizado' ? 'finalizado' : 'pendiente';
        const label = safe === 'finalizado' ? 'Finalizado' : 'Pendiente';
        const icon = safe === 'finalizado' ? 'check-circle' : 'clock';
        return `<span class="status-badge status-${safe}"><i data-lucide="${icon}" style="width:12px;"></i> ${label}</span>`;
    }

    function populateCustomers() {
        const select = document.getElementById('sampleCustomer');
        const filterSelect = document.getElementById('filterSampleCustomer');
        const sorted = [...(customers || [])].sort((a, b) => {
            return String(a.nombre || '').localeCompare(String(b.nombre || ''), 'es');
        });

        select.innerHTML = '<option value="">Sin cliente asignado</option>';
        filterSelect.innerHTML = '<option value="">Todos los clientes</option>';
        sorted.forEach(customer => {
            const option = document.createElement('option');
            option.value = String(customer.customer_id || '');
            option.textContent = `${customer.nombre || 'N/A'} (${customer.customer_id || '-'})`;
            select.appendChild(option);

            const optionFilter = document.createElement('option');
            optionFilter.value = String(customer.customer_id || '');
            optionFilter.textContent = customer.nombre || 'N/A';
            filterSelect.appendChild(optionFilter);
        });
    }

    async function loadSamples() {
        try {
            const response = await fetch(`${APP_BASE_PATH}/app/models/api/sample-list.php`);
            const data = await response.json();
            if (!data.ok) throw new Error(data.error || 'No se pudo cargar');
            allSamples = data.samples || [];
            applySampleFilters();
        } catch (error) {
            samplesContainer.innerHTML = '<div class="no-results" style="padding:40px; text-align:center;">No se pudieron cargar las muestras.</div>';
            showToast('Error al cargar muestras', 'error');
        }
    }

    function applySampleFilters() {
        const text = String(document.getElementById('filterSampleText').value || '').trim().toLowerCase();
        const customerId = String(document.getElementById('filterSampleCustomer').value || '');
        const status = String(document.getElementById('filterSampleStatus').value || '').toLowerCase();
        const dateFrom = document.getElementById('filterSampleDateFrom').value;
        const dateTo = document.getElementById('filterSampleDateTo').value;

        const filtered = (allSamples || []).filter(sample => {
            const sampleCustomerId = String(sample.customer_id || '');
            const sampleStatus = String(sample.status || '').toLowerCase();
            const createdAt = sample.created_at ? new Date(sample.created_at) : null;

            if (customerId && sampleCustomerId !== customerId) return false;
            if (status && sampleStatus !== status) return false;

            if (dateFrom && createdAt) {
                const from = new Date(`${dateFrom}T00:00:00`);
                if (createdAt < from) return false;
            }

            if (dateTo && createdAt) {
                const to = new Date(`${dateTo}T23:59:59`);
                if (createdAt > to) return false;
            }

            if (text) {
                const hay = JSON.stringify(sample).toLowerCase();
                if (!hay.includes(text)) return false;
            }
            return true;
        });

        renderSamples(filtered);
    }

    function clearSampleFilters() {
        document.getElementById('filterSampleText').value = '';
        document.getElementById('filterSampleCustomer').value = '';
        document.getElementById('filterSampleStatus').value = '';
        document.getElementById('filterSampleDateFrom').value = '';
        document.getElementById('filterSampleDateTo').value = '';
        applySampleFilters();
    }

    function renderSamples(samples) {
        document.getElementById('samplesTotalCount').textContent = allSamples.length;
        document.getElementById('samplesFilteredCount').textContent = samples.length;
        document.getElementById('samplesTotalTopCount').textContent = allSamples.length;

        if (!samples.length) {
            samplesContainer.innerHTML = '<div style="padding:60px; text-align:center; color:var(--text-muted);"><i data-lucide="search-x" style="width:40px; height:40px; margin-bottom:10px;"></i><p>No hay muestras con estos filtros.</p></div>';
            lucide.createIcons();
            return;
        }

        const isMobileView = window.matchMedia('(max-width: 768px)').matches;

        if (isMobileView) {
            samplesContainer.innerHTML = `
                <div class="samples-cards">
                    ${samples.map(sample => {
                        const width = Number(sample.width || 0).toFixed(0);
                        const length = Number(sample.length || 0).toFixed(0);
                        const fuelle = Number(sample.fuelle || 0);
                        const measures = `${width}${fuelle > 0 ? `+${fuelle.toFixed(0)}` : ''}x${length} cm`;
                        const canFinalize = sample.status !== 'finalizado';
                        const nextStatus = canFinalize ? 'finalizado' : 'pendiente';
                        return `
                            <article class="sample-card">
                                <div class="sample-card-top">
                                    <div class="sample-card-folio">#${sample.id}</div>
                                    ${statusBadge(sample.status)}
                                </div>
                                <div class="sample-card-client">${escapeHtml(sample.customer_name || 'Particular')}</div>
                                <div class="sample-card-grid">
                                    <div class="sample-card-item">
                                        <div class="sample-card-label">Medida</div>
                                        <div class="sample-card-value">${escapeHtml(measures)}<br>Cal: <strong>${Number(sample.gauge || 0).toFixed(2)}</strong></div>
                                    </div>
                                    <div class="sample-card-item">
                                        <div class="sample-card-label">Apariencia</div>
                                        <div class="sample-card-value">${escapeHtml(sample.color || 'Natural')}<br>${escapeHtml(sample.aditivo || 'Sin aditivos')}</div>
                                    </div>
                                    <div class="sample-card-item" style="grid-column: 1 / -1;">
                                        <div class="sample-card-label">Envío</div>
                                        <div class="sample-card-value">${escapeHtml(sample.paqueteria || 'N/D')} - ${escapeHtml(sample.nombre_envio || 'N/D')}<br>${escapeHtml(sample.direccion_envio || '')}</div>
                                    </div>
                                </div>
                                <div class="sample-card-actions">
                                    <button class="btn-action-circle" onclick="openSampleDetailModal(${sample.id})" title="Ver detalle completo">
                                        <i data-lucide="eye" style="width:16px;"></i>
                                    </button>
                                    <button class="btn-action-circle" onclick="openSampleModal('edit', ${sample.id})" title="Editar muestra">
                                        <i data-lucide="pencil" style="width:16px;"></i>
                                    </button>
                                    <button class="btn-action-circle" onclick="updateSampleStatus(${sample.id}, '${nextStatus}')" title="${canFinalize ? 'Marcar como completado' : 'Reabrir muestra'}">
                                        <i data-lucide="${canFinalize ? 'check-check' : 'corner-up-left'}" style="width:16px;"></i>
                                    </button>
                                    <button class="btn-action-circle btn-danger" onclick="deleteSample(${sample.id})" title="Eliminar muestra">
                                        <i data-lucide="trash-2" style="width:16px;"></i>
                                    </button>
                                </div>
                            </article>
                        `;
                    }).join('')}
                </div>
            `;
            lucide.createIcons();
            return;
        }

        samplesContainer.innerHTML = `
            <table class="samples-table">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Cliente</th>
                        <th>Detalle Técnico</th>
                        <th>Apariencia</th>
                        <th>Envío Logístico</th>
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    ${samples.map(sample => {
                        const width = Number(sample.width || 0).toFixed(0);
                        const length = Number(sample.length || 0).toFixed(0);
                        const fuelle = Number(sample.fuelle || 0);
                        const measures = `<strong>${width}${fuelle > 0 ? `+${fuelle.toFixed(0)}` : ''}x${length}</strong> cm<br><span style="color:var(--text-muted); font-size:0.8rem;">Cal: <strong>${Number(sample.gauge || 0).toFixed(2)}</strong></span>`;
                        const shipText = `<div style="font-weight:700;"><i data-lucide="truck" style="width:12px; display:inline;"></i> ${escapeHtml(sample.paqueteria || 'N/D')}</div><div style="font-size:0.8rem; color:var(--text-muted);">${escapeHtml(sample.nombre_envio || '')}</div><div style="font-size:0.75rem;">${escapeHtml(sample.direccion_envio || '')}</div>`;
                        const canFinalize = sample.status !== 'finalizado';
                        const nextStatus = canFinalize ? 'finalizado' : 'pendiente';
                        
                        return `
                            <tr>
                                <td style="font-weight:800; color:var(--text-main);">#${sample.id}</td>
                                <td style="font-weight:700; color:var(--mint-dark);">${escapeHtml(sample.customer_name || 'Particular')}</td>
                                <td>${measures}</td>
                                <td><div style="font-weight:700;">${escapeHtml(sample.color || 'Natural')}</div><div style="font-size:0.8rem; color:var(--text-muted);">${escapeHtml(sample.aditivo || 'Sin aditivos')}</div></td>
                                <td>${shipText}</td>
                                <td>${statusBadge(sample.status)}</td>
                                <td style="text-align:center;">
                                    <div class="sample-actions">
                                        <button class="btn-action-circle" onclick="openSampleDetailModal(${sample.id})" title="Ver detalle completo">
                                            <i data-lucide="eye" style="width:16px;"></i>
                                        </button>
                                        <button class="btn-action-circle" onclick="openSampleModal('edit', ${sample.id})" title="Editar muestra">
                                            <i data-lucide="pencil" style="width:16px;"></i>
                                        </button>
                                        <button class="btn-action-circle" onclick="updateSampleStatus(${sample.id}, '${nextStatus}')" title="${canFinalize ? 'Marcar como completado' : 'Reabrir muestra'}">
                                            <i data-lucide="${canFinalize ? 'check-check' : 'corner-up-left'}" style="width:16px;"></i>
                                        </button>
                                        <button class="btn-action-circle btn-danger" onclick="deleteSample(${sample.id})" title="Eliminar muestra">
                                            <i data-lucide="trash-2" style="width:16px;"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
        `;
        lucide.createIcons();
    }

    async function updateSampleStatus(id, status) {
        try {
            const response = await fetch(`${APP_BASE_PATH}/app/models/api/sample-update-status.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, status })
            });
            const data = await response.json();
            if (!data.ok) throw new Error(data.error);
            showToast(status === 'finalizado' ? 'Muestra finalizada' : 'Muestra reabierta', 'success');
            loadSamples();
        } catch (error) { showToast('Error al actualizar', 'error'); }
    }

    function fillSampleForm(sample) {
        document.getElementById('sampleCustomer').value = sample && sample.customer_id ? String(sample.customer_id) : '';
        document.getElementById('sampleWidth').value = sample ? Number(sample.width || 0) : '';
        document.getElementById('sampleLength').value = sample ? Number(sample.length || 0) : '';
        document.getElementById('sampleFuelle').value = sample ? Number(sample.fuelle || 0) : 0;
        document.getElementById('sampleGauge').value = sample ? Number(sample.gauge || 0) : '';
        document.getElementById('sampleAditivo').value = sample ? String(sample.aditivo || '') : '';
        document.getElementById('sampleColor').value = sample ? String(sample.color || '') : '';
        document.getElementById('samplePaqueteria').value = sample ? String(sample.paqueteria || '') : '';
        document.getElementById('sampleDireccionEnvio').value = sample ? String(sample.direccion_envio || '') : '';
        document.getElementById('sampleNombreEnvio').value = sample ? String(sample.nombre_envio || '') : '';
        document.getElementById('sampleTelefonoEnvio').value = sample ? String(sample.telefono_envio || '') : '';
        document.getElementById('sampleStatus').value = sample && sample.status === 'finalizado' ? 'finalizado' : 'pendiente';
    }

    function openSampleModal(mode = 'create', sampleId = null) {
        lastFocusedElement = document.activeElement;
        const title = document.getElementById('sampleModalTitle');
        const submitBtn = document.getElementById('sampleSubmitBtn');
        editingSampleId = null;

        if (mode === 'edit') {
            const sample = findSampleById(sampleId);
            if (!sample) {
                showToast('No se encontro la muestra seleccionada', 'error');
                return;
            }
            editingSampleId = Number(sample.id);
            title.textContent = `Editar Muestra #${sample.id}`;
            submitBtn.textContent = 'Guardar cambios';
            fillSampleForm(sample);
        } else {
            title.textContent = 'Generar Muestra';
            submitBtn.textContent = 'Guardar solicitud';
            document.getElementById('sampleForm').reset();
            fillSampleForm(null);
        }

        sampleModal.setAttribute('aria-hidden', 'false');
        sampleModal.classList.add('active');
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('sampleCustomer').focus(), 100);
    }

    function closeSampleModal() {
        if (sampleModal.contains(document.activeElement)) {
            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            } else if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        }
        sampleModal.setAttribute('aria-hidden', 'true');
        sampleModal.classList.remove('active');
        editingSampleId = null;
        if (!sampleDetailModal.classList.contains('active')) {
            document.body.style.overflow = '';
        }
    }

    function openSampleDetailModal(sampleId) {
        lastFocusedDetailElement = document.activeElement;
        const sample = findSampleById(sampleId);
        if (!sample) {
            showToast('No se encontro la muestra seleccionada', 'error');
            return;
        }

        const width = Number(sample.width || 0).toFixed(2);
        const length = Number(sample.length || 0).toFixed(2);
        const fuelle = Number(sample.fuelle || 0).toFixed(2);
        const detailContent = document.getElementById('sampleDetailContent');
        const customerName = sample.customer_name || 'Particular';

        detailContent.innerHTML = `
            <div class="detail-list">
                <div class="detail-item"><div class="detail-label">Folio</div><div class="detail-value">#${escapeHtml(sample.id)}</div></div>
                <div class="detail-item"><div class="detail-label">Cliente</div><div class="detail-value">${escapeHtml(customerName)}</div></div>
                <div class="detail-item"><div class="detail-label">Ancho</div><div class="detail-value">${escapeHtml(width)} cm</div></div>
                <div class="detail-item"><div class="detail-label">Largo</div><div class="detail-value">${escapeHtml(length)} cm</div></div>
                <div class="detail-item"><div class="detail-label">Fuelle</div><div class="detail-value">${escapeHtml(fuelle)} cm</div></div>
                <div class="detail-item"><div class="detail-label">Calibre</div><div class="detail-value">${escapeHtml(Number(sample.gauge || 0).toFixed(2))}</div></div>
                <div class="detail-item"><div class="detail-label">Color / Pigmento</div><div class="detail-value">${escapeHtml(sample.color || 'N/D')}</div></div>
                <div class="detail-item"><div class="detail-label">Aditivo Tecnico</div><div class="detail-value">${escapeHtml(sample.aditivo || 'N/D')}</div></div>
                <div class="detail-item"><div class="detail-label">Paqueteria</div><div class="detail-value">${escapeHtml(sample.paqueteria || 'N/D')}</div></div>
                <div class="detail-item"><div class="detail-label">Destinatario</div><div class="detail-value">${escapeHtml(sample.nombre_envio || 'N/D')}</div></div>
                <div class="detail-item full"><div class="detail-label">Direccion de Envio</div><div class="detail-value">${escapeHtml(sample.direccion_envio || 'N/D')}</div></div>
                <div class="detail-item"><div class="detail-label">Telefono</div><div class="detail-value">${escapeHtml(sample.telefono_envio || 'N/D')}</div></div>
                <div class="detail-item"><div class="detail-label">Estatus</div><div class="detail-value">${escapeHtml(sample.status === 'finalizado' ? 'Finalizado' : 'Pendiente')}</div></div>
                <div class="detail-item full"><div class="detail-label">Fecha de Registro</div><div class="detail-value">${escapeHtml(formatDate(sample.created_at))}</div></div>
            </div>
        `;

        document.getElementById('sampleDetailModalTitle').textContent = `Detalle de Muestra #${sample.id}`;
        sampleDetailModal.setAttribute('aria-hidden', 'false');
        sampleDetailModal.classList.add('active');
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('closeSampleDetailModalBtn').focus(), 100);
    }

    function closeSampleDetailModal() {
        if (sampleDetailModal.contains(document.activeElement)) {
            if (lastFocusedDetailElement && typeof lastFocusedDetailElement.focus === 'function') {
                lastFocusedDetailElement.focus();
            } else if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        }
        sampleDetailModal.setAttribute('aria-hidden', 'true');
        sampleDetailModal.classList.remove('active');
        if (!sampleModal.classList.contains('active')) {
            document.body.style.overflow = '';
        }
    }

    async function saveSample(event) {
        event.preventDefault();
        const customerRaw = document.getElementById('sampleCustomer').value;
        const payload = {
            customerId: customerRaw === '' ? null : Number(customerRaw),
            width: Number(document.getElementById('sampleWidth').value),
            length: Number(document.getElementById('sampleLength').value),
            fuelle: Number(document.getElementById('sampleFuelle').value),
            gauge: Number(document.getElementById('sampleGauge').value),
            aditivo: document.getElementById('sampleAditivo').value.trim(),
            color: document.getElementById('sampleColor').value.trim(),
            paqueteria: document.getElementById('samplePaqueteria').value.trim(),
            direccionEnvio: document.getElementById('sampleDireccionEnvio').value.trim(),
            nombreEnvio: document.getElementById('sampleNombreEnvio').value.trim(),
            telefonoEnvio: document.getElementById('sampleTelefonoEnvio').value.trim(),
            status: document.getElementById('sampleStatus').value
        };

        try {
            const endpoint = editingSampleId
                ? `${APP_BASE_PATH}/app/models/api/sample-update.php`
                : `${APP_BASE_PATH}/app/models/api/sample-save.php`;

            if (editingSampleId) {
                payload.id = editingSampleId;
            }

            const response = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (!data.ok) throw new Error(data.error);
            closeSampleModal();
            showToast(editingSampleId ? 'Muestra actualizada exitosamente' : 'Muestra guardada exitosamente', 'success');
            loadSamples();
        } catch (error) { showToast('Error al guardar', 'error'); }
    }

    async function deleteSample(id) {
        const sample = findSampleById(id);
        const folio = sample ? `#${sample.id}` : `#${id}`;
        const confirmed = window.confirm(`Se eliminara la muestra ${folio}. Esta accion no se puede deshacer.\n\nDeseas continuar?`);
        if (!confirmed) return;

        try {
            const response = await fetch(`${APP_BASE_PATH}/app/models/api/sample-delete.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const data = await response.json();
            if (!data.ok) throw new Error(data.error || 'No se pudo eliminar');
            showToast('Muestra eliminada', 'success');
            loadSamples();
        } catch (error) {
            showToast('Error al eliminar', 'error');
        }
    }

    // LISTENERS
    openSampleModalBtn.addEventListener('click', openSampleModal);
    document.getElementById('closeSampleModalBtn').addEventListener('click', closeSampleModal);
    document.getElementById('cancelSampleBtn').addEventListener('click', closeSampleModal);
    document.getElementById('closeSampleDetailModalBtn').addEventListener('click', closeSampleDetailModal);
    document.getElementById('closeSampleDetailBtn').addEventListener('click', closeSampleDetailModal);
    document.getElementById('sampleForm').addEventListener('submit', saveSample);
    document.getElementById('clearSampleFiltersBtn').addEventListener('click', clearSampleFilters);

    ['filterSampleText', 'filterSampleCustomer', 'filterSampleStatus', 'filterSampleDateFrom', 'filterSampleDateTo'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', applySampleFilters);
            el.addEventListener('change', applySampleFilters);
        }
    });

    window.addEventListener('resize', () => {
        applySampleFilters();
    });

    document.addEventListener('click', (e) => {
        if (e.target === sampleModal) closeSampleModal();
        if (e.target === sampleDetailModal) closeSampleDetailModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (sampleDetailModal.classList.contains('active')) {
            closeSampleDetailModal();
            return;
        }
        if (sampleModal.classList.contains('active')) closeSampleModal();
    });

    window.updateSampleStatus = updateSampleStatus;
    window.openSampleModal = openSampleModal;
    window.openSampleDetailModal = openSampleDetailModal;
    window.deleteSample = deleteSample;
    populateCustomers();
    loadSamples();
    lucide.createIcons();
</script>

<footer><?php include __DIR__ . '/../layout/footer.php'; ?></footer>
</body>
</html>