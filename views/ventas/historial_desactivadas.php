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
    <title>Cotizaciones Desactivadas | Plásticos Universales</title>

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
        body { background-color: var(--bg-body) !important; font-family: 'Inter', sans-serif; color: var(--text-main); margin: 0; padding-bottom: 50px; }
        .main-wrapper { max-width: 1300px; margin: 0 auto; padding: clamp(1rem, 3vw, 2.5rem); }
        .module-header { margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
        .title-pill { background: #FFF7ED; color: #9A3412; padding: 0.5rem 1.2rem; border-radius: var(--radius-pill); font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.8rem; display: inline-block; }
        .module-title h1 { font-size: clamp(1.8rem, 5vw, 2.4rem); font-weight: 800; margin: 0; letter-spacing: -1.5px; }
        .header-links { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }
        .btn-action { padding: 0.8rem 1.2rem; border-radius: var(--radius-pill); font-weight: 800; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.3s; border: none; text-decoration: none; }
        .btn-active-list { background: var(--mint-soft); color: var(--mint-dark); }
        .btn-back-pill { background: white; color: var(--text-muted); border: 1px solid #E2E8F0; }

        .results-container { display: flex; flex-direction: column; gap: 1.5rem; }
        .quotation-card { background: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow); border: 1px solid rgba(0,0,0,0.02); }
        .quotation-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.2rem; padding-bottom: 1rem; border-bottom: 1px solid #F1F5F9; }
        .quotation-number { font-size: 1.2rem; font-weight: 800; }
        .quotation-date { font-size: 0.85rem; color: var(--text-muted); }
        .card-actions { display: flex; gap: 10px; margin-top: 1.2rem; justify-content: flex-end; flex-wrap: wrap; }
        .btn-small { padding: 0.6rem 1rem; border-radius: 50px; font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 6px; border: none; cursor: pointer; text-decoration: none; }
        .btn-reactivate { background: var(--mint-soft); color: var(--mint-dark); }
        .btn-pdf { background: #EFF6FF; color: #1E40AF; }
        .no-results { text-align: center; padding: 5rem 2rem; background: white; border-radius: var(--radius-lg); color: var(--text-muted); }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main class="main-wrapper">
        <div class="module-header">
            <div class="module-title">
                <span class="title-pill">Ventas & Clientes</span>
                <h1>🗂️ Cotizaciones Desactivadas</h1>
                <p style="color: var(--text-muted); margin-top: 5px;">Consulta y reactiva cotizaciones archivadas</p>
            </div>
            <div class="header-links">
                <a href="<?php echo $basePath; ?>/ventas/historial" class="btn-action btn-active-list">
                    <i data-lucide="list" style="width:16px;"></i> Activas
                </a>
                <a href="<?php echo $basePath; ?>/ventas" class="btn-action btn-back-pill">
                    <i data-lucide="arrow-left" style="width:16px;"></i> Regresar
                </a>
            </div>
        </div>

        <div id="historialContainer" class="results-container">
            <div class="no-results"><h3>Cargando cotizaciones desactivadas...</h3></div>
        </div>
    </main>

    <script>
        lucide.createIcons();
        const APP_BASE_PATH = <?php echo json_encode($basePath); ?>;
        const isAdmin = <?php echo (isset($_SESSION['user_role']) && intval($_SESSION['user_role']) === 1) ? 'true' : 'false'; ?>;

        async function loadQuotations() {
            try {
                const res = await fetch(`${APP_BASE_PATH}/app/models/api/quotation-list.php?status=inactive`);
                if (!res.ok) {
                    return;
                }
                const data = await res.json();
                renderHistorial(data.quotations || []);
            } catch (e) {
                console.error(e);
            }
        }

        function renderHistorial(quotations) {
            const container = document.getElementById('historialContainer');
            if (!quotations.length) {
                container.innerHTML = `<div class="no-results"><i data-lucide="archive-x"></i><h3>No hay cotizaciones desactivadas</h3></div>`;
                lucide.createIcons();
                return;
            }

            container.innerHTML = quotations.map(quote => {
                const date = new Date(quote.created_at).toLocaleDateString('es-MX');
                const subtotal = Number(quote.results?.costPerTotalBags) || 0;
                const total = subtotal * 1.16;

                return `
                    <div class="quotation-card">
                        <div class="quotation-header">
                            <div>
                                <div class="quotation-number">${quote.quote_number}</div>
                                <div class="quotation-date">${date}</div>
                            </div>
                            <div style="text-align:right; font-weight:800; color:#9A3412;">DESACTIVADA</div>
                        </div>

                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
                            <div><strong>Cliente:</strong> ${quote.client_name || 'N/A'}</div>
                            <div><strong>Total c/IVA:</strong> $${total.toLocaleString('es-MX', {minimumFractionDigits:2})}</div>
                        </div>

                        <div class="card-actions">
                            ${isAdmin && quote.pdf_file ? `
                                <button class="btn-small btn-pdf" onclick="viewQuotation(${quote.id})">
                                    <i data-lucide="file-spreadsheet" style="width:14px;"></i> Ver PDF
                                </button>
                            ` : ''}
                            <button class="btn-small btn-reactivate" onclick="activateQuotation(${quote.id})">
                                <i data-lucide="rotate-ccw" style="width:14px;"></i> Activar
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            lucide.createIcons();
        }

        function viewQuotation(id) {
            window.open(`${APP_BASE_PATH}/app/models/api/quotation-pdf-download.php?id=${id}`, '_blank');
        }

        async function activateQuotation(id) {
            if (!confirm('¿Deseas activar nuevamente esta cotización?')) return;
            try {
                const res = await fetch(`${APP_BASE_PATH}/app/models/api/quotation-activate.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });

                const data = await res.json();
                if (!res.ok || !data.ok) {
                    alert(data.error || 'No se pudo activar la cotización');
                    return;
                }

                loadQuotations();
            } catch (e) {
                console.error(e);
            }
        }

        document.addEventListener('DOMContentLoaded', loadQuotations);
    </script>

    <footer><?php include __DIR__ . '/../layout/footer.php'; ?></footer>
</body>
</html>
