<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $tipoCtx = $_GET['tipo'] ?? 'Refacción'; ?>
    <title>Historial <?php echo $tipoCtx; ?> | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Outfit:wght@700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="public/assets/css/main.css?v=<?php echo time(); ?>">

    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --text-dark: #1A202C;
            --text-muted: #718096;
            --radius-premium: 28px;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; color: var(--text-dark); margin: 0; }

        main { max-width: 1400px; margin: 0 auto; padding: 2.5rem 1.5rem; animation: fadeIn 0.6s ease-out; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        /* HEADER & NAVIGATION */
        .header-section { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; }
        
        .btn-pill {
            display: inline-flex; align-items: center; gap: 8px; padding: 0.7rem 1.4rem;
            border-radius: 50px; font-weight: 700; font-size: 0.85rem; text-decoration: none;
            transition: all 0.3s; border: 1px solid #edf2f7; background: white; color: var(--text-muted);
            box-shadow: var(--shadow-soft); cursor: pointer;
        }
        .btn-pill:hover { color: var(--mint); transform: translateX(-5px); }

        .total-badge {
            background: var(--mint-soft); color: var(--mint); padding: 0.5rem 1.2rem;
            border-radius: 50px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase;
        }

        .nav-tabs { display: flex; gap: 0.6rem; margin-bottom: 2.5rem; background: #e2e8f0; padding: 0.4rem; border-radius: 18px; width: fit-content; }
        .nav-tab { padding: 0.7rem 1.5rem; border-radius: 12px; color: var(--text-muted); text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.3s; }
        .nav-tab.active { background: white; color: var(--mint); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        /* PANEL DE FILTRADO */
        .filter-panel {
            background: white; border-radius: var(--radius-premium); padding: 2rem;
            box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.02);
            margin-bottom: 3rem; display: flex; align-items: center; gap: 2rem;
        }

        .filter-group { flex: 1; }
        .filter-group label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.8rem; display: block; }
        
        .custom-select {
            width: 100%; padding: 1rem 1.2rem; border-radius: 16px; border: 1px solid #edf2f7;
            background: #F8FAFB; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; box-sizing: border-box;
        }
        .custom-select:focus { outline: none; border-color: var(--mint); background: white; box-shadow: 0 0 0 5px var(--mint-soft); }

        /* TABLAS PREMIUM */
        .table-wrapper { background: white; border-radius: var(--radius-premium); overflow: hidden; box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F8FAFB; padding: 1.2rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; border-bottom: 2px solid #F1F5F9; }
        td { padding: 1.2rem 1.5rem; border-bottom: 1px solid #F1F5F9; font-size: 0.95rem; vertical-align: middle; color: #475569; }
        tr:hover td { background-color: #F8FAFB; }
        
        /* CORRECCIÓN DE BADGES */
        .badge-type {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px; border-radius: 50px; font-weight: 800; 
            font-size: 0.7rem; text-transform: uppercase; white-space: nowrap;
        }
        .bg-entrada { background: #E6FFFA; color: #319795; border: 1px solid #B2F5EA; }
        .bg-salida { background: #FFF5F5; color: #E53E3E; border: 1px solid #FED7D7; }

        .btn-export {
            display: inline-flex; align-items: center; gap: 8px; padding: 0.6rem 1.2rem;
            background: var(--text-dark); color: white; border-radius: 12px; font-weight: 700;
            font-size: 0.8rem; text-decoration: none; transition: all 0.3s; border: none; cursor: pointer;
        }
        .btn-export:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .empty-state { text-align: center; padding: 5rem 2rem; background: white; border-radius: var(--radius-premium); box-shadow: var(--shadow-soft); color: var(--text-muted); }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <!-- CABECERA -->
        <div class="header-section">
            <div>
                <a href="index.php?controller=Almacen&action=index" class="btn-pill">
                    <i data-lucide="arrow-left" style="width: 18px;"></i> Regresar
                </a>
                <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 800; margin: 1.5rem 0 0 0; letter-spacing: -1.5px;">
                    <?php echo ($tipoCtx === 'Herramienta') ? 'Historial de Herramientas' : 'Historial de Almacén'; ?>
                </h1>
            </div>
            <div class="total-badge" id="movs-count">Total: 0</div>
        </div>

        <!-- TABS -->
        <div class="nav-tabs">
            <a href="index.php?controller=Almacen&action=index" class="nav-tab">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregar" class="nav-tab">➕ Agregar Registro</a>
            <a href="index.php?controller=Almacen&action=movimientos" class="nav-tab">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial" class="nav-tab active">📋 Historial</a>
        </div>

        <!-- FILTROS -->
        <div class="filter-panel">
            <div style="background: var(--mint-soft); color: var(--mint); padding: 1rem; border-radius: 16px;">
                <i data-lucide="search" style="width: 24px;"></i>
            </div>
            <div class="filter-group">
                <label>Selecciona un artículo para ver su actividad detallada</label>
                <select id="product-select" class="custom-select" onchange="loadHistory()">
                    <option value="">Selecciona un artículo...</option>
                </select>
            </div>
            <div id="export-btn-container" style="display: none;">
                <button class="btn-export" onclick="exportCSV()">
                    <i data-lucide="download" style="width: 16px;"></i> Exportar CSV
                </button>
            </div>
        </div>

        <!-- TABLA -->
        <div id="history-container" class="table-wrapper" style="display: none;">
            <table>
                <thead>
                    <tr>
                        <th width="220" style="padding-left: 2.5rem;">Fecha y Hora</th>
                        <th width="160">Operación</th>
                        <th width="150">Cantidad</th>
                        <th style="padding-right: 2.5rem;">Observaciones / Responsable</th>
                    </tr>
                </thead>
                <tbody id="history-body"></tbody>
            </table>
        </div>

        <!-- ESTADO VACÍO -->
        <div id="empty-state" class="empty-state">
            <i data-lucide="clipboard-list" style="width: 40px; height: 40px; color: #CBD5E0; margin-bottom:1rem;"></i>
            <h3 style="font-family: 'Outfit'; font-size: 1.5rem; color: var(--text-dark); margin: 0;">Selecciona un artículo</h3>
            <p>El historial de actividad aparecerá aquí una vez que selecciones un producto arriba.</p>
        </div>
    </main>

    <script>
        const currentTipo = "<?php echo $tipoCtx; ?>";
        let currentMovs = [];

        document.addEventListener('DOMContentLoaded', () => {
            fetchProducts();
            lucide.createIcons();
        });

        function fetchProducts() {
            fetch(`index.php?controller=Almacen&action=apiObtenerProductos&tipo=${currentTipo}`)
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('product-select');
                    select.innerHTML = `<option value="">Selecciona un artículo...</option>`;
                    data.sort((a,b) => a.nombre.localeCompare(b.nombre)).forEach(p => {
                        const opt = document.createElement('option');
                        opt.value = p.id_producto;
                        opt.text = `${p.nombre} (Stock: ${p.stock_actual})`;
                        select.appendChild(opt);
                    });
                });
        }

        function loadHistory() {
            const id = document.getElementById('product-select').value;
            if(!id) { resetView(); return; }

            fetch(`index.php?controller=Almacen&action=apiHistorialMovimiento&producto_id=${id}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success && data.data.length > 0) {
                        currentMovs = data.data;
                        document.getElementById('movs-count').innerText = `Total: ${data.data.length}`;
                        document.getElementById('history-body').innerHTML = data.data.map(m => `
                            <tr>
                                <td style="padding-left: 2.5rem; font-weight: 700;">
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <i data-lucide="calendar" style="width:14px; color:var(--mint);"></i>
                                        ${new Date(m.fecha).toLocaleString('es-MX', {day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit'})}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-type ${m.tipo === 'entrada' ? 'bg-entrada' : 'bg-salida'}">
                                        <i data-lucide="${m.tipo === 'entrada' ? 'arrow-down-left' : 'arrow-up-right'}" style="width:12px;"></i>
                                        ${m.tipo === 'entrada' ? 'ENTRADA' : 'SALIDA'}
                                    </span>
                                </td>
                                <td style="font-size:1.1rem; font-weight:800; color:var(--text-dark);">
                                    ${m.cantidad} <span style="font-size:0.75rem; color:var(--text-muted); font-weight:400;">pz</span>
                                </td>
                                <td style="padding-right: 2.5rem;">
                                    ${m.observaciones || '<span style="color:#CBD5E0">Sin detalles</span>'}
                                </td>
                            </tr>
                        `).join('');
                        document.getElementById('history-container').style.display = 'block';
                        document.getElementById('empty-state').style.display = 'none';
                        document.getElementById('export-btn-container').style.display = 'block';
                        lucide.createIcons();
                    } else { resetView(); }
                });
        }

        function resetView() {
            document.getElementById('history-container').style.display = 'none';
            document.getElementById('empty-state').style.display = 'block';
            document.getElementById('export-btn-container').style.display = 'none';
            document.getElementById('movs-count').innerText = `Total: 0`;
        }

        function exportCSV() {
            if (currentMovs.length === 0) return;
            const select = document.getElementById('product-select');
            const productName = select.options[select.selectedIndex].text.split(' (')[0];
            let csv = "Fecha,Tipo,Cantidad,Observaciones\n";
            currentMovs.forEach(m => csv += `"${m.fecha}","${m.tipo.toUpperCase()}","${m.cantidad}","${m.observaciones || ''}"\n`);
            const blob = new Blob(["\ufeff" + csv], { type: 'text/csv;charset=utf-8;' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `Historial_${productName.replace(/\s+/g, '_')}.csv`;
            a.click();
        }
    </script>
</body>
</html>
