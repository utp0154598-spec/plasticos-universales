<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | Plásticos Universales</title>
    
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
            --radius-premium: 24px;
            --shadow-soft: 0 10px 25px rgba(0, 0, 0, 0.03);
            --shadow-hover: 0 20px 40px rgba(0, 208, 148, 0.1);
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; color: var(--text-dark); margin: 0; }

        main { max-width: 1400px; margin: 0 auto; padding: 2.5rem 1.5rem; animation: fadeIn 0.6s ease-out; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        /* HEADER Y BOTÓN VOLVER */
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

        /* TABS DE NAVEGACIÓN ESTILO MINT */
        .nav-tabs { display: flex; gap: 0.6rem; margin-bottom: 2.5rem; background: #e2e8f0; padding: 0.4rem; border-radius: 18px; width: fit-content; }
        .nav-tab { padding: 0.7rem 1.5rem; border-radius: 12px; color: var(--text-muted); text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.3s; }
        .nav-tab.active { background: white; color: var(--mint); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        /* PANEL DE FILTROS */
        .filter-panel {
            background: white; border-radius: var(--radius-premium); padding: 2rem;
            box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.02);
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem; margin-bottom: 3rem; align-items: flex-end;
        }
        .filter-group label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.6rem; display: block; }
        .custom-input, .custom-select {
            width: 100%; padding: 0.8rem 1.2rem; border-radius: 12px; border: 1px solid #edf2f7;
            background: #F8FAFB; font-weight: 600; font-size: 0.9rem; transition: all 0.2s; box-sizing: border-box;
        }
        .custom-input:focus, .custom-select:focus { outline: none; border-color: var(--mint); background: white; box-shadow: 0 0 0 4px var(--mint-soft); }

        /* TABLAS PREMIUM */
        .table-section-title { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px; }
        .table-wrapper { background: white; border-radius: var(--radius-premium); overflow: hidden; box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F8FAFB; padding: 1.2rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; border-bottom: 2px solid #F1F5F9; }
        td { padding: 1.2rem 1.5rem; border-bottom: 1px solid #F1F5F9; font-size: 0.95rem; vertical-align: middle; }
        
        .stock-badge { padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; }
        .stock-ok { background: var(--mint-soft); color: var(--mint); }
        .stock-low { background: #FFF5F5; color: #FF6B6B; }

        /* QR INTERACTIVO */
        .qr-thumbnail { 
            border-radius: 12px; border: 1px solid #edf2f7; cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            background: white; padding: 4px;
        }
        .qr-thumbnail:hover { transform: scale(1.2) rotate(3deg); box-shadow: 0 10px 15px rgba(0,0,0,0.1); }

        /* ACCIONES */
        .actions-container { display: flex; gap: 10px; }
        .btn-action {
            width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
            border: 1px solid #edf2f7; background: white; color: var(--text-muted); transition: all 0.2s; cursor: pointer; text-decoration: none;
        }
        .btn-edit:hover { background: var(--mint-soft); color: var(--mint); border-color: var(--mint); }
        .btn-history:hover { background: #EBF8FF; color: #3182CE; border-color: #3182CE; }

        /* MODALES */
        .modal { display: none; position: fixed; inset: 0; background: rgba(26, 32, 44, 0.4); backdrop-filter: blur(10px); z-index: 2000; align-items: center; justify-content: center; padding: 1.5rem; }
        .modal-content { background: white; border-radius: 32px; width: 100%; max-width: 550px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2); animation: modalIn 0.4s cubic-bezier(0.16, 1, 0.3, 1); position: relative; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.95) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        .modal-header { background: var(--text-dark); color: white; padding: 2rem 2.5rem; display: flex; justify-content: space-between; align-items: center; border-radius: 32px 32px 0 0; }
        .modal-header h3 { font-family: 'Outfit', sans-serif; font-size: 1.3rem; color: white !important; margin: 0; display: flex; align-items: center; gap: 10px; }
        .modal-body { padding: 2.5rem; }
        .modal-footer { padding: 1.5rem 2.5rem; background: #F8FAFB; border-top: 1px solid #edf2f7; display: flex; justify-content: flex-end; gap: 1rem; border-radius: 0 0 32px 32px; }

        /* QR VIEWER SPECIFIC */
        .qr-large-container { text-align: center; background: #F8FAFB; padding: 2.5rem; border-radius: 24px; border: 2px dashed #CBD5E0; margin-bottom: 2rem; }
        .qr-large-container img { width: 220px; height: 220px; background: white; padding: 10px; border-radius: 16px; box-shadow: var(--shadow-soft); }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <!-- CABECERA -->
        <div class="header-section">
            <div>
                <a href="/index.php?controller=Mantenimiento" class="btn-pill">
                    <i data-lucide="arrow-left" style="width: 18px;"></i> Regresar
                </a>
                <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 800; margin: 1.5rem 0 0 0; letter-spacing: -1.5px;">Almacén de Refacciones</h1>
            </div>
            <div class="total-badge">
                Total articulos: <span id="total-count">0</span>
            </div>
        </div>

        <!-- TABS -->
        <div class="nav-tabs">
            <a href="index.php?controller=Almacen&action=index" class="nav-tab active">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregar" class="nav-tab">➕ Importar/Agregar</a>
            <a href="index.php?controller=Almacen&action=movimientos" class="nav-tab">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial" class="nav-tab">📋 Historial</a>
        </div>

        <!-- FILTROS MEJORADOS -->
        <div class="filter-panel">
            <div class="filter-group">
                <label>Palabra clave / ID</label>
                <input type="text" id="filter-nombre" class="custom-input" placeholder="Ej: Motor, Rodamiento..." onkeyup="aplicarFiltros()">
            </div>
            <div class="filter-group">
                <label>Categoría</label>
                <input type="text" id="filter-categoria" class="custom-input" placeholder="Ej: Plásticos, Tornillería..." onkeyup="aplicarFiltros()">
            </div>
            <div class="filter-group">
                <label>Tipo de Almacén</label>
                <select id="filter-tipo" class="custom-select" onchange="aplicarFiltros()">
                    <option value="all">-- Todos los tipos --</option>
                    <option value="Refacción">Refacciones</option>
                    <option value="Materia Prima">Materia Prima</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Estado Crítico</label>
                <select id="filter-stock" class="custom-select" onchange="aplicarFiltros()">
                    <option value="all">-- Todo el stock --</option>
                    <option value="low">⚠️ Solo stock bajo</option>
                    <option value="ok">✅ Stock saludable</option>
                </select>
            </div>
            <div class="filter-group">
                <button class="btn-pill" onclick="resetFiltros()" style="width:100%; height: 50px; background: white; color:var(--text-muted); border:1px solid #edf2f7; justify-content:center;">
                    <i data-lucide="rotate-ccw" style="width:18px;"></i> Limpiar
                </button>
            </div>
        </div>

        <div id="tables-wrapper"></div>
    </main>

    <!-- MODAL EDICIÓN -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i data-lucide="edit-3"></i> Editar Producto</h3>
                <button class="btn-pill" style="padding: 5px; background:none; border:none; color:white;" onclick="closeEditModal()"><i data-lucide="x"></i></button>
            </div>
            <form id="edit-form">
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    <div style="margin-bottom: 1.5rem;"><label class="filter-group label">Nombre del Artículo</label><input type="text" id="edit-nombre" name="nombre" class="custom-input" required></div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="filter-group"><label>Categoría</label><input type="text" id="edit-categoria" name="categoria" class="custom-input" required></div>
                        <div class="filter-group"><label>Tipo</label><select id="edit-tipo" name="tipo_inventario" class="custom-select" required><option value="Refacción">Refacción</option><option value="Materia Prima">Materia Prima</option></select></div>
                    </div>
                    <div class="filter-group"><label>Stock Mínimo</label><input type="number" id="edit-minimo" name="stock_minimo" class="custom-input" required min="0"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-pill" onclick="closeEditModal()">Cancelar</button><button type="submit" class="btn-pill" style="background:var(--mint); color:white; border:none;">Guardar</button></div>
            </form>
        </div>
    </div>

    <!-- MODAL VISOR DE QR -->
    <div id="qrModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--mint);">
                <h3><i data-lucide="qr-code"></i> Etiqueta de Inventario</h3>
                <button class="btn-pill" style="padding:5px; background:none; border:none; color:white;" onclick="closeQRModal()"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body" style="text-align: center;">
                <div class="qr-large-container">
                    <img id="qr-large-img" src="" alt="Código QR">
                    <h3 id="qr-product-name" style="margin: 1.5rem 0 0.5rem 0; font-family: 'Outfit'; font-size: 1.6rem;">Nombre del Producto</h3>
                    <p id="qr-product-id" style="color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">#ID-000</p>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">Esta etiqueta se generará con el formato oficial para impresión.</p>
            </div>
            <div class="modal-footer">
                <button class="btn-pill" onclick="closeQRModal()">Cerrar</button>
                <button class="btn-pill" style="background: var(--mint); color: white; border:none;" onclick="descargarEtiqueta()">
                    <i data-lucide="download"></i> Descargar Etiqueta
                </button>
            </div>
        </div>
    </div>

    <!-- Canvas oculto para generar la descarga -->
    <canvas id="qr-canvas" style="display:none;"></canvas>

    <script>
    var allProducts = [];
    var currentProduct = null;

    function cargarInventario() {
        fetch("index.php?controller=Almacen&action=apiObtenerProductos")
            .then(res => res.text())
            .then(text => {
                var inicio = text.indexOf('[');
                var fin = text.lastIndexOf(']') + 1;
                if (inicio !== -1) {
                    var cleanJson = text.substring(inicio, fin);
                    try {
                        allProducts = JSON.parse(cleanJson);
                        aplicarFiltros();
                    } catch(e) { console.error("Error JSON:", e); }
                }
            });
    }

    function aplicarFiltros() {
        var search = document.getElementById('filter-nombre').value.toLowerCase();
        var categoria = document.getElementById('filter-categoria').value.toLowerCase();
        var tipo = document.getElementById('filter-tipo').value;
        var stock = document.getElementById('filter-stock').value;

        var filtered = allProducts.filter(p => {
            var matchSearch = (p.nombre || '').toLowerCase().includes(search) || (p.id_producto || '').toString().includes(search);
            var matchCat = (p.categoria || '').toLowerCase().includes(categoria);
            var matchTipo = (tipo === 'all' || p.tipo_inventario === tipo);
            var sActual = parseInt(p.stock_actual) || 0;
            var sMin = parseInt(p.stock_minimo) || 0;
            var matchStock = (stock === 'all') || (stock === 'low' ? sActual <= sMin : sActual > sMin);
            return matchSearch && matchCat && matchTipo && matchStock;
        });

        renderTable(filtered);
    }

    function resetFiltros() {
        document.getElementById('filter-nombre').value = '';
        document.getElementById('filter-categoria').value = '';
        document.getElementById('filter-tipo').value = 'all';
        document.getElementById('filter-stock').value = 'all';
        aplicarFiltros();
    }

    function renderRow(p) {
        var sActual = parseInt(p.stock_actual) || 0;
        var sMin = parseInt(p.stock_minimo) || 0;
        var isLow = sActual <= sMin;
        var qrUrl = p.codigo_qr ? `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(p.codigo_qr)}` : null;

        return `
            <tr>
                <td style="font-weight:800; color:var(--text-muted); padding-left:2.5rem;">#${p.id_producto}</td>
                <td>
                    <div style="font-weight:800; color:var(--text-dark);">${escapeHtml(p.nombre)}</div>
                    <div style="font-size:0.75rem; color:var(--text-muted);">${escapeHtml(p.descripcion || '-')}</div>
                </td>
                <td style="font-weight:600; color:var(--text-muted);">${escapeHtml(p.categoria)}</td>
                <td style="font-weight:800; font-size:1.1rem; color:var(--text-dark);">${sActual}</td>
                <td style="color:var(--text-muted); font-size:0.85rem;">Min: ${sMin}</td>
                <td><span class="stock-badge ${isLow ? 'stock-low' : 'stock-ok'}">${isLow ? 'Crítico' : 'Normal'}</span></td>
                <td>
                    ${qrUrl ? `<img src="${qrUrl}" width="45" class="qr-thumbnail" onclick='viewQR(${JSON.stringify(p)})'>` : '-'}
                </td>
                <td style="padding-right:2.5rem;">
                    <div class="actions-container">
                        <button class="btn-action btn-edit" onclick="openEdit(${p.id_producto})"><i data-lucide="edit-2" style="width:16px;"></i></button>
                        <a href="index.php?controller=Almacen&action=historial&id=${p.id_producto}" class="btn-action btn-history"><i data-lucide="clock" style="width:16px;"></i></a>
                    </div>
                </td>
            </tr>
        `;
    }

    function renderTable(data) {
        var container = document.getElementById("tables-wrapper");
        document.getElementById('total-count').innerText = data.length;
        if (data.length === 0) { container.innerHTML = '<div style="background:white; padding:4rem; text-align:center; border-radius:24px; color:var(--text-muted);">Sin resultados...</div>'; return; }

        var refacciones = data.filter(p => !p.tipo_inventario || p.tipo_inventario === 'Refacción');
        var materiaPrima = data.filter(p => p.tipo_inventario === 'Materia Prima');

        var html = '';
        if (refacciones.length > 0) html += generateTableSection('Refacciones y Repuestos', 'wrench', refacciones, 'var(--mint)');
        if (materiaPrima.length > 0) html += generateTableSection('Materia Prima / Insumos', 'package', materiaPrima, '#3182CE');
        container.innerHTML = html;
        lucide.createIcons();
    }

    function generateTableSection(title, icon, items, color) {
        return `
            <div style="margin-bottom: 3rem;">
                <h3 class="table-section-title" style="color: ${color}"><i data-lucide="${icon}"></i> ${title} <span style="font-weight:400; font-size:0.9rem; color: var(--text-muted);">(${items.length})</span></h3>
                <div class="table-wrapper"><table><thead><tr><th width="80" style="padding-left:2.5rem;">ID</th><th>Artículo</th><th>Categoría</th><th width="80">Stock</th><th width="80">Mín</th><th width="120">Estado</th><th width="90">Etiqueta</th><th width="120" style="padding-right:2.5rem;">Acción</th></tr></thead><tbody>${items.map(p => renderRow(p)).join('')}</tbody></table></div>
            </div>
        `;
    }

    // VISOR DE QR Y DESCARGA
    function viewQR(p) {
        currentProduct = p;
        const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(p.codigo_qr)}`;
        document.getElementById('qr-large-img').src = qrUrl;
        document.getElementById('qr-product-name').innerText = p.nombre;
        document.getElementById('qr-product-id').innerText = '#' + p.id_producto;
        document.getElementById('qrModal').style.display = 'flex';
        lucide.createIcons();
    }

    function closeQRModal() { document.getElementById('qrModal').style.display = 'none'; }

    function descargarEtiqueta() {
        if (!currentProduct) return;
        
        const canvas = document.getElementById('qr-canvas');
        const ctx = canvas.getContext('2d');
        const qrImg = document.getElementById('qr-large-img');

        // Configurar tamaño del canvas (Etiqueta de 400x500px para calidad)
        canvas.width = 400;
        canvas.height = 520;

        // Fondo Blanco
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Dibujar borde Mint
        ctx.strokeStyle = '#00D094';
        ctx.lineWidth = 10;
        ctx.strokeRect(5, 5, canvas.width - 10, canvas.height - 10);

        // Titulo Empresa
        ctx.fillStyle = '#1A202C';
        ctx.font = 'bold 20px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('PLÁSTICOS UNIVERSALES', 200, 45);

        // Dibujar QR (Esperar a que cargue si no está listo)
        ctx.drawImage(qrImg, 50, 70, 300, 300);

        // Nombre del Producto (Truncar si es muy largo)
        ctx.fillStyle = '#1A202C';
        ctx.font = 'bold 28px Outfit, sans-serif';
        let name = currentProduct.nombre.toUpperCase();
        if (name.length > 20) name = name.substring(0, 18) + '...';
        ctx.fillText(name, 200, 420);

        // Categoria e ID
        ctx.fillStyle = '#718096';
        ctx.font = 'bold 18px Inter, sans-serif';
        ctx.fillText(currentProduct.categoria.toUpperCase() + ' | ID: ' + currentProduct.id_producto, 200, 460);

        // Footer Informativo
        ctx.fillStyle = '#A0AEC0';
        ctx.font = '12px Inter, sans-serif';
        ctx.fillText('ETIQUETA OFICIAL DE INVENTARIO', 200, 495);

        // Trigger Descarga
        const link = document.createElement('a');
        link.download = `QR_${currentProduct.id_producto}_${currentProduct.nombre.replace(/\s+/g, '_')}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }

    function openEdit(id) {
        var p = allProducts.find(item => item.id_producto == id);
        if (p) {
            document.getElementById('edit-id').value = p.id_producto;
            document.getElementById('edit-nombre').value = p.nombre;
            document.getElementById('edit-categoria').value = p.categoria;
            document.getElementById('edit-tipo').value = p.tipo_inventario || 'Refacción';
            document.getElementById('edit-minimo').value = p.stock_minimo;
            document.getElementById('editModal').style.display = 'flex';
            lucide.createIcons();
        }
    }

    function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }
    function escapeHtml(text) { if(!text) return ''; return text.toString().replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m])); }

    document.getElementById('edit-form').onsubmit = function(e) {
        e.preventDefault();
        fetch('index.php?controller=Almacen&action=apiActualizarProducto', { method: 'POST', body: new FormData(this) })
        .then(res => res.json()).then(data => { if (data.success) { closeEditModal(); cargarInventario(); } else alert('Error: ' + data.error); });
    };

    window.onload = cargarInventario;
    window.onclick = e => { 
        if (e.target == document.getElementById('editModal')) closeEditModal(); 
        if (e.target == document.getElementById('qrModal')) closeQRModal(); 
    }
    </script>
</body>
</html>