<?php
require_once __DIR__ . '/../../app/middlewares/auth.php';
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$basePath = (strpos($requestUri, '/intranet/') === 0 || $requestUri === '/intranet') ? '/intranet' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Historial de Cotizaciones | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/css/main.css?v=<?php echo time(); ?>">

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
        }

        .main-wrapper { 
            max-width: 1300px; 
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

        /* FILTROS */
        .filter-section {
            background: white;
            padding: 2rem;
            border-radius: var(--radius-lg);
            margin-bottom: 2.5rem;
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-group { display: flex; flex-direction: column; gap: 8px; }
        .filter-group label { font-weight: 700; font-size: 0.85rem; color: var(--text-muted); }
        .filter-group input {
            padding: 0.8rem 1.2rem;
            border: 1px solid #E2E8F0;
            border-radius: var(--radius-pill);
            background: #F8FAFB;
            outline: none;
            transition: all 0.3s;
            font-family: inherit;
        }
        .filter-group input:focus { border-color: var(--mint); background: white; box-shadow: 0 0 0 3px var(--mint-soft); }

        .filter-buttons { display: flex; gap: 12px; justify-content: flex-end; margin-top: 1rem; }
        .header-links { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }
        .btn-action {
            padding: 0.8rem 1.8rem;
            border-radius: var(--radius-pill);
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }
        .btn-filter { background: var(--mint); color: white; box-shadow: 0 8px 20px rgba(0, 208, 148, 0.25); }
        .btn-reset { background: #F1F5F9; color: var(--text-muted); }
        .btn-link-muted { background: #FFF7ED; color: #9A3412; }
        .btn-filter:hover { background: var(--mint-dark); transform: translateY(-2px); }

        /* RESULTADOS */
        .results-container { display: flex; flex-direction: column; gap: 1.5rem; }

        .quotation-card {
            background: white;
            padding: 2rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.02);
            transition: all 0.3s;
            position: relative;
        }
        .quotation-card:hover { transform: translateY(-3px); border-color: var(--mint-soft); box-shadow: 0 15px 35px rgba(0,208,148,0.08); }

        .quotation-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid #F1F5F9;
        }

        .quotation-number { font-size: 1.3rem; font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px; }
        .quotation-date { font-size: 0.85rem; color: var(--text-muted); margin-top: 2px; }

        .price-value { font-size: 1.5rem; font-weight: 800; color: var(--mint); text-align: right; }
        .price-label { font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; text-align: right; }

        .quotation-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
        }

        .detail-item { display: flex; flex-direction: column; gap: 4px; }
        .detail-label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; }
        .detail-value { font-size: 0.95rem; font-weight: 600; color: var(--text-dark); }

        .quotation-notes { 
            margin-top: 1.5rem; padding: 1rem; border-radius: 15px; 
            background: var(--mint-soft); color: #065F46; font-size: 0.9rem; 
            display: flex; gap: 10px; align-items: flex-start;
        }

        .card-actions { 
            display: flex; gap: 10px; margin-top: 2rem; 
            justify-content: flex-end; flex-wrap: wrap; 
        }
        .btn-small { 
            padding: 0.6rem 1.2rem; border-radius: 50px; font-weight: 800; font-size: 0.8rem;
            display: inline-flex; align-items: center; gap: 6px; border: none; cursor: pointer; transition: all 0.2s;
            text-decoration: none;
        }
        .btn-pdf { background: #EFF6FF; color: #1E40AF; }
        .btn-edit { background: var(--mint-soft); color: var(--mint-dark); }
        .btn-duplicate { background: #F0FFF9; color: #059669; }
        .btn-delete { background: #FFF1F2; color: #BE123C; }

        .no-results { text-align: center; padding: 5rem 2rem; background: white; border-radius: var(--radius-lg); color: var(--text-muted); }

        @media (max-width: 768px) {
            .quotation-header { flex-direction: column; gap: 1rem; }
            .price-value, .price-label { text-align: left; }
            .btn-action { width: 100%; justify-content: center; }
            .btn-small { flex: 1; justify-content: center; }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main class="main-wrapper">
        <div class="module-header">
            <div class="module-title">
                <span class="title-pill">Ventas & Clientes</span>
                <h1>📚 Historial de Cotizaciones</h1>
                <p style="color: var(--text-muted); margin-top: 5px;">Administra tus presupuestos de forma eficiente</p>
            </div>
            <div class="header-links">
                <a href="<?php echo $basePath; ?>/ventas/historial-desactivadas" class="btn-action btn-link-muted">
                    <i data-lucide="archive" style="width:16px;"></i> Desactivadas
                </a>
                <a href="<?php echo $basePath; ?>/ventas" class="btn-back-pill">
                    <i data-lucide="arrow-left"></i> Regresar
                </a>
            </div>
        </div>

        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group"><label>Cliente</label><input type="text" id="filterCliente" placeholder="Nombre del cliente..."></div>
                <div class="filter-group"><label>Folio</label><input type="text" id="filterFolio" placeholder="COT-001"></div>
                <div class="filter-group"><label>Desde</label><input type="date" id="filterFechaDesde"></div>
                <div class="filter-group"><label>Hasta</label><input type="date" id="filterFechaHasta"></div>
            </div>
            <div class="filter-row">
                <div class="filter-group" style="grid-column: span 1 / -1;"><label>Búsqueda Genérica</label><input type="text" id="filterProductos" placeholder="Dimensiones, calibre, material..."></div>
            </div>
            <div class="filter-buttons">
                <button class="btn-action btn-reset" id="resetFiltersBtn"><i data-lucide="refresh-cw" style="width:16px;"></i> Limpiar</button>
                <button class="btn-action btn-filter" id="applyFiltersBtn"><i data-lucide="search" style="width:16px;"></i> Filtrar Resultados</button>
            </div>
        </div>

        <div id="historialContainer" class="results-container">
            <div class="no-results"><h3>Cargando cotizaciones...</h3></div>
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        lucide.createIcons();
        let allQuotations = [];
        let filteredQuotations = [];
        const APP_BASE_PATH = <?php echo json_encode($basePath); ?>;
        const isAdmin = <?php echo (isset($_SESSION['user_role']) && intval($_SESSION['user_role']) === 1) ? 'true' : 'false'; ?>;

        async function loadQuotations() {
            try {
                const res = await fetch(`${APP_BASE_PATH}/app/models/api/quotation-list.php?status=active`);
                if (res.ok) {
                    const data = await res.json();
                    allQuotations = data.quotations || [];
                    filteredQuotations = [...allQuotations].sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
                    renderHistorial();
                }
            } catch (e) { console.error(e); }
        }

        function renderHistorial() {
            const container = document.getElementById('historialContainer');
            if (filteredQuotations.length === 0) {
                container.innerHTML = `<div class="no-results"><i data-lucide="search-x"></i><h3>No se encontraron resultados</h3></div>`;
                lucide.createIcons();
                return;
            }

            container.innerHTML = filteredQuotations.map(quote => {
                const date = new Date(quote.created_at).toLocaleDateString('es-MX');
                const subtotal = Number(quote.results?.costPerTotalBags) || 0;
                const total = subtotal * 1.16;
                const weight = Number(quote.results?.totalWeightKg) || 0;

                // --- RESTAURADO: Lógica Detallada de Cantidades ---
                let quantityKg = 0, quantityPieces = 0, hasKg = false, hasPza = false;
                (quote.products || []).forEach(p => {
                    const mode = String(p.priceMode || p.price_mode || '').toLowerCase();
                    const qty = Number(p.quantity) || 0;
                    if (mode === 'kg') { hasKg = true; quantityKg += qty; }
                    else { hasPza = true; quantityPieces += qty; }
                });

                let modeTxt = 'N/D', qtyTxt = 'N/D';
                if (hasKg && hasPza) { modeTxt = 'Mixta'; qtyTxt = `${quantityKg.toFixed(2)}kg + ${quantityPieces}pzs`; }
                else if (hasKg) { modeTxt = 'Por kilo'; qtyTxt = `${quantityKg.toFixed(2)} kg`; }
                else if (hasPza) { modeTxt = 'Por pieza'; qtyTxt = `${quantityPieces} pzas`; }

                return `
                    <div class="quotation-card">
                        <div class="quotation-header">
                            <div>
                                <div class="quotation-number">${quote.quote_number}</div>
                                <div class="quotation-date">${date}</div>
                            </div>
                            <div>
                                <div class="price-value">$${total.toLocaleString('es-MX', {minimumFractionDigits:2})}</div>
                                <div class="price-label">Monto Total C/IVA</div>
                            </div>
                        </div>

                        <div class="quotation-details-grid">
                            <div class="detail-item"><span class="detail-label">Cliente</span><span class="detail-value">${quote.client_name || 'N/A'}</span></div>
                            <div class="detail-item"><span class="detail-label">Modalidad</span><span class="detail-value">${modeTxt}</span></div>
                            <div class="detail-item"><span class="detail-label">Cantidad</span><span class="detail-value">${qtyTxt}</span></div>
                            <div class="detail-item"><span class="detail-label">Peso Total</span><span class="detail-value">${weight.toFixed(2)} kg</span></div>
                            <div class="detail-item"><span class="detail-label">Subtotal</span><span class="detail-value">$${subtotal.toLocaleString('es-MX')}</span></div>
                        </div>

                        ${quote.quote_notes ? `
                        <div class="quotation-notes">
                            <i data-lucide="sticky-note" style="width:16px;"></i>
                            <span>${quote.quote_notes}</span>
                        </div>` : ''}

                        <div class="card-actions">
                            ${isAdmin && quote.pdf_file ? `
                                <button class="btn-small btn-pdf" onclick="viewQuotation(${quote.id})">
                                    <i data-lucide="file-spreadsheet" style="width:14px;"></i> Ver PDF
                                </button>
                            ` : ''}
                            <button class="btn-small btn-edit" onclick="editQuotation(${quote.id})">
                                <i data-lucide="edit" style="width:14px;"></i> Editar
                            </button>
                            <button class="btn-small btn-duplicate" onclick="duplicateQuotation(${quote.id})">
                                <i data-lucide="copy" style="width:14px;"></i> Duplicar
                            </button>
                            <button class="btn-small btn-delete" onclick="deleteQuotation(${quote.id})">
                                <i data-lucide="power" style="width:14px;"></i> Desactivar
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
            lucide.createIcons();
        }

        // --- RESTAURADO: Lógica de Filtros Real ---
        function applyFilters() {
            const cliente = document.getElementById('filterCliente').value.toLowerCase();
            const folio = document.getElementById('filterFolio').value.toLowerCase();
            const dStr = document.getElementById('filterFechaDesde').value;
            const hStr = document.getElementById('filterFechaHasta').value;
            const general = document.getElementById('filterProductos').value.toLowerCase();

            filteredQuotations = allQuotations.filter(q => {
                if (cliente && !(q.client_name || '').toLowerCase().includes(cliente)) return false;
                if (folio && !q.quote_number.toLowerCase().includes(folio)) return false;
                const qDate = new Date(q.created_at);
                if (dStr && qDate < new Date(dStr)) return false;
                if (hStr) {
                    const hDate = new Date(hStr); hDate.setHours(23,59,59);
                    if (qDate > hDate) return false;
                }
                if (general) {
                    const pStr = JSON.stringify(q || {}).toLowerCase();
                    if (!pStr.includes(general)) return false;
                }
                return true;
            });
            renderHistorial();
        }

        function resetFilters() {
            document.querySelectorAll('.filter-group input').forEach(i => i.value = '');
            filteredQuotations = [...allQuotations];
            renderHistorial();
        }

        function viewQuotation(id) {
            window.open(`${APP_BASE_PATH}/app/models/api/quotation-pdf-download.php?id=${id}`, '_blank');
        }

        function editQuotation(id) {
            window.location.href = `${APP_BASE_PATH}/cotizaciones?edit=${id}`;
        }

        async function duplicateQuotation(id) {
            if (!confirm('¿Desea duplicar esta cotización?')) return;
            try {
                const res = await fetch(`${APP_BASE_PATH}/app/models/api/quotation-duplicate.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                if (res.ok) { loadQuotations(); }
            } catch (e) { console.error(e); }
        }

        async function deleteQuotation(id) {
            if (!confirm('¿Seguro que deseas desactivar esta cotización?')) return;
            try {
                const res = await fetch(`${APP_BASE_PATH}/app/models/api/quotation-delete.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const data = await res.json();
                if (res.ok && data.ok) { loadQuotations(); }
            } catch (e) { console.error(e); }
        }

        document.getElementById('applyFiltersBtn').addEventListener('click', applyFilters);
        document.getElementById('resetFiltersBtn').addEventListener('click', resetFilters);
        document.addEventListener('DOMContentLoaded', loadQuotations);
    </script>

    <footer><?php include __DIR__ . '/../layout/footer.php'; ?></footer>
</body>
</html>