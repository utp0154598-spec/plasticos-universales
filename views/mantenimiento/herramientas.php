<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Herramientas | Plásticos Universales</title>
    <link rel="stylesheet" href="public/assets/css/main.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --dark: #1A202C;
            --muted: #718096;
            --bg: #F8FAFB;
            --radius: 28px;
            --shadow: 0 10px 40px rgba(0,0,0,0.04);
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--bg) !important; color: var(--dark); margin: 0; padding: 0; }

        /* BARRA DE NAVEGACIÓN SUPERIOR */
        .nav-tabs { 
            display: flex; 
            gap: 12px; 
            margin-bottom: 2rem; 
            background: white; 
            padding: 12px; 
            border-radius: 50px; 
            box-shadow: var(--shadow);
            width: fit-content;
            margin: 2rem auto;
            border: 1px solid #edf2f7;
        }
        .nav-tab { 
            padding: 10px 24px; 
            background: white; 
            border: 1px solid #edf2f7; 
            border-radius: 50px; 
            color: var(--muted); 
            text-decoration: none; 
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-tab.active { background: var(--dark); color: white; border-color: var(--dark); }
        .nav-tab:hover:not(.active) { background: var(--mint-soft); color: var(--mint); border-color: var(--mint); }

        /* HEADER */
        .dashboard-header { 
            background: linear-gradient(135deg, var(--dark) 0%, #2D3748 100%); 
            color: white; padding: 2.5rem; border-radius: var(--radius); 
            display: flex; justify-content: space-between; align-items: center; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); margin-bottom: -1.5rem; 
            position: relative; z-index: 10; 
        }

        /* FILTROS */
        .filter-panel { 
            background: white; border-radius: 20px; padding: 2.5rem; padding-top: 3.5rem;
            margin-bottom: 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
            gap: 1.5rem; align-items: end; box-shadow: var(--shadow); border: 1px solid #edf2f7;
        }
        
        .filter-group label { 
            font-size: 0.75rem; font-weight: 800; color: var(--muted); 
            text-transform: uppercase; margin-bottom: 8px; display: block; 
        }

        .custom-input, .custom-select { 
            width: 100%; padding: 14px 18px; border: 1px solid #edf2f7; 
            border-radius: 15px; font-size: 0.9rem; background: #f8fafc; font-weight: 600;
        }

        .btn-update {
            background: var(--mint); color: white; border: none; padding: 14px;
            border-radius: 50px; font-weight: 800; cursor: pointer; transition: 0.3s;
        }

        /* TABLA */
        .table-container { background: white; border-radius: 20px; box-shadow: var(--shadow); overflow: hidden; border: 1px solid #edf2f7; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--dark); color: white; padding: 1.2rem; font-size: 0.75rem; text-transform: uppercase; font-weight: 800; letter-spacing: 1px; }
        td { padding: 1.5rem 1.2rem; border-bottom: 1px solid #f8fafc; font-weight: 600; }

        .stock-badge { padding: 6px 14px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; }
        .stock-ok { background: #E6FFFA; color: #00A3C4; }
        .stock-low { background: #FFF5F5; color: #E53E3E; }
    </style>
</head>
<?php include __DIR__ . '/../layout/header.php'; ?>
<body>
    <main style="max-width: 1400px; margin: 0 auto; padding: 0 1rem 2rem;">
        
        <!-- BARRA DE BOTONES SUPERIOR -->
        <div class="nav-tabs">
            <a href="index.php?controller=Mantenimiento&action=herramientas" class="nav-tab active">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregarHerramienta" class="nav-tab">➕ Importar/Agregar</a>
            <a href="index.php?controller=Almacen&action=movimientos_herramienta" class="nav-tab">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial_herramientas" class="nav-tab">📋 Historial</a>
        </div>

        <div style="margin-bottom: 1rem;">
            <a href="index.php?controller=Mantenimiento" style="text-decoration:none; color:var(--muted); font-weight:700;">← Volver al Menú Principal</a>
        </div>

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2 style="margin:0; font-size:2.2rem; font-weight:900; letter-spacing:-1px;">🛠Almacén de Herramientas</h2>
                <p style="margin:5px 0 0; opacity:0.8; font-weight:600;">Control integral de equipo y herramientas de mantenimiento</p>
            </div>
            <div style="background:var(--mint); color:var(--dark); padding:12px 28px; border-radius:50px; font-weight:900;">
                Total: <span id="total-count">0</span>
            </div>
        </div>

        <!-- FILTROS AJUSTADOS (ID, Categoría, Modelo, Stock) -->
        <div class="filter-panel">
            <div class="filter-group">
                <label>ID / Nombre</label>
                <input type="text" id="filter-nombre" class="custom-input" placeholder="Buscar herramienta...">
            </div>
            <div class="filter-group">
                <label>Categoría</label>
                <input type="text" id="filter-categoria" class="custom-input" placeholder="Ej: Manuales">
            </div>
            <div class="filter-group">
                <label>Modelo / Serie</label>
                <input type="text" id="filter-modelo" class="custom-input" placeholder="Ej: M8701B">
            </div>
            <div class="filter-group">
                <label>Estado Stock</label>
                <select id="filter-stock" class="custom-select">
                    <option value="all">Ver Todas</option>
                    <option value="low">⚠️ Stock Bajo</option>
                    <option value="ok">✅ Stock Normal</option>
                </select>
            </div>
            <button onclick="cargarInventario()" class="btn-update">Actualizar Lista</button>
        </div>

        <div id="loader" style="text-align:center; padding: 5rem; display:none;">
            <p style="font-weight:700; color:var(--mint); font-size:1.2rem;">Sincronizando inventario...</p>
        </div>

        <div id="tables-wrapper"></div>
    </main>

    <script>
    var allProducts = [];

    function cargarInventario() {
        var wrapper = document.getElementById("tables-wrapper");
        var loader = document.getElementById("loader");
        loader.style.display = "block";
        wrapper.innerHTML = "";

        fetch("index.php?controller=Almacen&action=apiObtenerProductos")
            .then(function(res) { return res.text(); })
            .then(function(text) {
                loader.style.display = "none";
                var inicio = text.indexOf('['); var fin = text.lastIndexOf(']') + 1;
                if (inicio !== -1) {
                    try {
                        var data = JSON.parse(text.substring(inicio, fin));
                        allProducts = (Array.isArray(data) ? data : Object.values(data));
                        aplicarFiltros();
                    } catch(e) { wrapper.innerHTML = '<p style="color:red; text-align:center;">Error en el formato de datos.</p>'; }
                }
            });
    }

    function aplicarFiltros() {
        var search = document.getElementById('filter-nombre').value.toLowerCase();
        var cat = document.getElementById('filter-categoria').value.toLowerCase();
        var mod = document.getElementById('filter-modelo').value.toLowerCase();
        var stock = document.getElementById('filter-stock').value;

        // Filtramos por tipo 'Herramienta' y luego por los inputs
        var herramientas = allProducts.filter(function(p) {
            var matchTipo = p.tipo_inventario === 'Herramienta';
            var matchSearch = (p.nombre || '').toLowerCase().includes(search) || (p.id_producto || '').toString().includes(search);
            var matchCat = (p.categoria || '').toLowerCase().includes(cat);
            var matchMod = (p.modelo || '').toLowerCase().includes(mod) || (p.serie || '').toLowerCase().includes(mod);
            
            var sActual = parseInt(p.stock_actual) || 0;
            var sMin = parseInt(p.stock_minimo) || 0;
            var matchStock = (stock === 'all') || (stock === 'low' ? sActual <= sMin : sActual > sMin);
            
            return matchTipo && matchSearch && matchCat && matchMod && matchStock;
        });

        renderTable(herramientas);
    }

    function renderTable(data) {
        var wrapper = document.getElementById("tables-wrapper");
        document.getElementById('total-count').innerText = data.length;
        
        if (data.length === 0) {
            wrapper.innerHTML = '<div style="background:white; padding:4rem; text-align:center; border-radius:20px; border:1px dashed #ddd; color:var(--muted); font-weight:700;">No se encontraron herramientas con esos criterios.</div>';
            return;
        }

        var html = '<div class="table-container"><table><thead><tr>' +
                   '<th>ID</th><th>HERRAMIENTA / MODELO</th><th>CATEGORÍA</th><th>MARCA</th><th>STOCK</th><th>ESTADO</th><th width="100">QR</th>' +
                   '</tr></thead><tbody>';

        data.forEach(function(p) {
            var sActual = parseInt(p.stock_actual) || 0;
            var sMin = parseInt(p.stock_minimo) || 0;
            var badge = (sActual <= sMin) ? 'stock-low' : 'stock-ok';
            var sText = (sActual <= sMin) ? 'Crítico' : 'Disponible';
            
            html += '<tr>' +
                    '<td style="color:var(--muted);">#' + p.id_producto + '</td>' +
                    '<td><strong style="font-size:1.1rem;">' + p.nombre + '</strong><br>' +
                        '<small style="color:var(--muted); font-weight:700;">Mod: ' + (p.modelo || '-') + '</small></td>' +
                    '<td>' + p.categoria + '</td>' +
                    '<td style="color:var(--muted);">' + (p.marca || '-') + '</td>' +
                    '<td style="font-size:1.4rem; font-weight:900;">' + sActual + '</td>' +
                    '<td><span class="stock-badge ' + badge + '">' + sText + '</span></td>' +
                    '<td><img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' + encodeURIComponent(p.codigo_qr) + '" width="40" style="border-radius:8px;"></td>' +
                    '</tr>';
        });

        html += '</tbody></table></div>';
        wrapper.innerHTML = html;
    }

    // Escuchar cambios en los filtros para buscar en tiempo real
    document.getElementById('filter-nombre').oninput = aplicarFiltros;
    document.getElementById('filter-categoria').oninput = aplicarFiltros;
    document.getElementById('filter-modelo').oninput = aplicarFiltros;
    document.getElementById('filter-stock').onchange = aplicarFiltros;

    window.onload = cargarInventario;
    </script>
</body>
</html>