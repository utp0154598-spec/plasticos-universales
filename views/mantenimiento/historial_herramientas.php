<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Herramientas | Plásticos Universales</title>
    <link rel="stylesheet" href="public/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        :root { --primary-dark: #1e293b; --accent: #00d1b2; --bg: #f8fafc; }
        body { background: var(--bg); font-family: 'Inter', sans-serif; }

        /* BANNER PREMIUM HERRAMIENTAS */
        .premium-banner {
            background: var(--primary-dark); color: white; padding: 2.5rem;
            border-radius: 12px; margin-bottom: 2rem; position: relative;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .banner-content h1 { margin: 0; font-size: 1.8rem; font-weight: 700; color: var(--accent); }
        .banner-subtitle { color: #94a3b8; margin-top: 0.5rem; }

        /* SELECTOR HERRAMIENTAS */
        .filter-card {
            background: white; padding: 2rem; border-radius: 12px;
            margin-bottom: 2rem; border: 1px solid #e2e8f0; text-align: center;
        }
        .custom-select-tool {
            width: 100%; max-width: 600px; padding: 12px;
            border: 2px solid #e2e8f0; border-radius: 10px; font-weight: 600;
        }

        /* TABLA MINT */
        .table-container {
            background: white; border-radius: 12px; overflow: hidden;
            border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .tool-table { width: 100%; border-collapse: collapse; }
        .tool-table thead { background: var(--primary-dark); color: white; }
        .tool-table th { padding: 1.2rem; text-align: left; font-size: 0.8rem; text-transform: uppercase; }
        .tool-table td { padding: 1.2rem; border-bottom: 1px solid #f1f5f9; color: #334155; }

        .badge { padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 0.75rem; }
        .bg-in { background: #dcfce7; color: #166534; }
        .bg-out { background: #fee2e2; color: #991b1b; }

        /* NAV HERRAMIENTAS */
        .tool-nav { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; justify-content: center; }
        .nav-btn {
            padding: 0.6rem 1.2rem; border-radius: 10px; text-decoration: none;
            font-weight: 600; color: #64748b; background: white; border: 1px solid #e2e8f0;
        }
        .nav-btn.active { background: var(--primary-dark); color: white; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>
    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        
        <div class="tool-nav">
            <a href="index.php?controller=Mantenimiento&action=herramientas" class="nav-btn">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregarHerramienta" class="nav-btn">➕ Nueva Herramienta</a>
            <a href="index.php?controller=Almacen&action=movimientos_herramienta" class="nav-btn">📦 Movimientos (QR)</a>
            <a href="#" class="nav-btn active">📋 Historial</a>
        </div>

        <div class="premium-banner">
            <div class="banner-content">
                <h1>🛠️ Almacén de Herramientas</h1>
                <p class="banner-subtitle">Historial de préstamos, devoluciones y mantenimiento de equipo</p>
            </div>
        </div>

        <div class="filter-card">
            <label style="display:block; margin-bottom:1rem; font-weight:700;">SELECCIONA HERRAMIENTA O ESCANEA QR</label>
            <select id="tool-select" class="custom-select-tool" onchange="loadToolHistory()">
                <option value="">-- Buscando Herramientas... --</option>
            </select>
        </div>

        <div id="results" class="table-container" style="display:none;">
            <table class="tool-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Operación</th>
                        <th>Cantidad</th>
                        <th>Detalle / Responsable</th>
                    </tr>
                </thead>
                <tbody id="tool-body"></tbody>
            </table>
        </div>

        <div id="empty" style="text-align:center; padding:5rem; color:#94a3b8; display:none;">
            <span style="font-size:3rem;">🔧</span>
            <p>Selecciona una herramienta para ver su registro de actividad.</p>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Cargamos SOLO herramientas
            fetch('index.php?controller=Almacen&action=apiObtenerHerramientas')
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('tool-select');
                    select.innerHTML = '<option value="">-- Selecciona una Herramienta --</option>';
                    data.forEach(t => {
                        const opt = document.createElement('option');
                        opt.value = t.id_producto;
                        opt.text = `${t.nombre} [${t.marca || 'S/M'}] - Mod: ${t.modelo || 'S/M'}`;
                        select.appendChild(opt);
                    });
                });
        });

        function loadToolHistory() {
            const id = document.getElementById('tool-select').value;
            if(!id) return;
            fetch(`index.php?controller=Almacen&action=apiHistorialMovimiento&producto_id=${id}`)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('tool-body');
                    const res = document.getElementById('results');
                    const empty = document.getElementById('empty');
                    
                    if(data.data.length > 0) {
                        tbody.innerHTML = data.data.map(m => `
                            <tr>
                                <td>${new Date(m.fecha).toLocaleString()}</td>
                                <td><span class="badge ${m.tipo === 'entrada' ? 'bg-in' : 'bg-out'}">${m.tipo.toUpperCase()}</span></td>
                                <td>${m.cantidad}</td>
                                <td>${m.observaciones || '-'}</td>
                            </tr>
                        `).join('');
                        res.style.display = 'block';
                        empty.style.display = 'none';
                    } else {
                        res.style.display = 'none';
                        empty.style.display = 'block';
                    }
                });
        }
    </script>
</body>
</html>