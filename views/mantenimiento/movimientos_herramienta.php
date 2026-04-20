<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamos Herramientas | Plásticos Universales</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.4/html5-qrcode.min.js"></script>
    <link rel="stylesheet" href="public/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        :root { --primary-dark: #1e293b; --accent: #00d1b2; --danger: #f43f5e; --success: #10b981; }
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }

        /* BANNER PREMIUM */
        .premium-banner {
            background: var(--primary-dark); color: white; padding: 2rem;
            border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }
        .banner-title { margin: 0; font-size: 1.6rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .banner-subtitle { color: #94a3b8; font-size: 0.9rem; margin-top: 5px; }

        /* NAV HERRAMIENTAS */
        .top-nav { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; justify-content: center; }
        .nav-btn {
            padding: 0.6rem 1.2rem; border-radius: 10px; text-decoration: none;
            font-weight: 600; color: #64748b; background: white; border: 1px solid #e2e8f0;
        }
        .nav-btn.active { background: var(--primary-dark); color: white; }

        /* SCANNER STYLE */
        .scanner-card { background: white; padding: 2rem; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; }
        .scanner-box { width: 100%; max-width: 450px; margin: 1.5rem auto; border-radius: 12px; overflow: hidden; border: 4px solid var(--primary-dark); }

        /* INFO GRID */
        .tool-info-grid {
            display: none; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.2rem; margin-top: 2rem; background: white; padding: 2rem;
            border-radius: 12px; border-left: 6px solid var(--accent); box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .info-card { background: #f1f5f9; padding: 1rem; border-radius: 8px; }
        .info-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: #64748b; margin-bottom: 4px; }
        .info-value { font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); }

        /* FORM DE PRÉSTAMO */
        .loan-form { background: white; padding: 2rem; border-radius: 12px; margin-top: 1.5rem; border: 1px solid #e2e8f0; display: none; }
        .type-selector { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
        .type-option {
            flex: 1; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 10px;
            text-align: center; cursor: pointer; transition: 0.3s; font-weight: 700;
        }
        .type-option.active-in { border-color: var(--success); background: #f0fdf4; color: var(--success); }
        .type-option.active-out { border-color: var(--danger); background: #fef2f2; color: var(--danger); }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>
    <main style="max-width: 900px; margin: 2rem auto; padding: 0 1rem;">
        
        <div class="top-nav">
            <a href="index.php?controller=Mantenimiento&action=herramientas" class="nav-btn">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregarHerramienta" class="nav-btn">➕ Nueva</a>
            <a href="index.php?controller=Almacen&action=movimientos_herramienta" class="nav-btn active">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial_herramientas" class="nav-btn">📋 Historial</a>
        </div>

        <div class="premium-banner">
            <h1 class="banner-title">📲 Escáner de Herramientas</h1>
            <p class="banner-subtitle">Usa el QR para registrar préstamos o devoluciones de equipo</p>
        </div>

        <div id="msg-box"></div>

        <div class="scanner-card" id="scanner-area">
            <div class="scanner-box"><div id="reader"></div></div>
            <input type="text" id="manual-id" placeholder="O escribe ID/Serie manual..." 
                   style="width:80%; padding:10px; border-radius:8px; border:1px solid #ddd; text-align:center;">
        </div>

        <!-- DETALLES DE LA HERRAMIENTA ESCANEADA -->
        <div id="tool-details" class="tool-info-grid">
            <div class="info-card"><div class="info-label">Herramienta</div><div id="val-nombre" class="info-value">-</div></div>
            <div class="info-card"><div class="info-label">Marca / Modelo</div><div id="val-modelo" class="info-value">-</div></div>
            <div class="info-card"><div class="info-label">Ubicación Actual</div><div id="val-ubicacion" class="info-value">-</div></div>
            <div class="info-card"><div class="info-label">Stock Disponible</div><div id="val-stock" class="info-value">-</div></div>
        </div>

        <!-- FORMULARIO DE PRÉSTAMO -->
        <div id="loan-card" class="loan-form">
            <h3 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">📝 Registrar Operación</h3>
            <form id="form-herramienta">
                <input type="hidden" id="producto_id" name="producto_id">
                
                <div class="type-selector">
                    <div id="opt-in" class="type-option" onclick="setOp('entrada')">📦 DEVOLUCIÓN</div>
                    <div id="opt-out" class="type-option" onclick="setOp('salida')">🤝 PRÉSTAMO</div>
                </div>
                <input type="hidden" id="tipo" name="tipo" required>

                <div id="operador-group" style="margin-bottom:1.5rem; display:none;">
                    <label style="font-weight:700; color:var(--primary-dark)">¿Quién se la lleva? (Operador)</label>
                    <input type="text" name="operador" id="operador" class="custom-input" placeholder="Nombre completo del responsable">
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label style="font-weight:700;">Cantidad</label>
                    <input type="number" name="cantidad" value="1" min="1" class="custom-input">
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label style="font-weight:700;">Observaciones / Estado de entrega</label>
                    <textarea name="observaciones" class="custom-input" placeholder="Ej: Se entrega con batería cargada..."></textarea>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn" style="flex:2">FINALIZAR REGISTRO</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">CANCELAR</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        let scanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        
        document.addEventListener('DOMContentLoaded', () => {
            scanner.render(onScanSuccess);
            document.getElementById('manual-id').addEventListener('keypress', e => {
                if(e.key === 'Enter') onScanSuccess(e.target.value);
            });
        });

        function onScanSuccess(code) {
    const fd = new FormData(); 
    fd.append('codigo_qr', code);
    
    // CAMBIO: Ahora llamamos a la API unificada que ya tienes en el controller
    fetch('index.php?controller=Almacen&action=apiObtenerPorQR', { method: 'POST', body: fd })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Verificamos que sea una Herramienta
                if(data.tipo_inventario !== 'Herramienta') {
                    showMsg('⚠️ Este QR pertenece a una Refacción. Ve al Almacén General.', 'danger');
                    return;
                }
                showTool(data);
            } else {
                showMsg('❌ Herramienta no encontrada o no registrada.', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            showMsg('Error de conexión con el servidor', 'danger');
        });
	}

        function showTool(tool) {
            document.getElementById('producto_id').value = tool.id;
            document.getElementById('val-nombre').innerText = tool.nombre;
            document.getElementById('val-modelo').innerText = `${tool.marca} / ${tool.modelo}`;
            document.getElementById('val-ubicacion').innerText = tool.ubicacion || 'Almacén Central';
            document.getElementById('val-stock').innerText = tool.stock_actual;

            document.getElementById('tool-details').style.display = 'grid';
            document.getElementById('loan-card').style.display = 'block';
            document.getElementById('scanner-area').style.display = 'none';
        }

        function setOp(type) {
            document.getElementById('tipo').value = type;
            document.getElementById('opt-in').className = 'type-option' + (type === 'entrada' ? ' active-in' : '');
            document.getElementById('opt-out').className = 'type-option' + (type === 'salida' ? ' active-out' : '');
            document.getElementById('operador-group').style.display = (type === 'salida' ? 'block' : 'none');
        }

        document.getElementById('form-herramienta').onsubmit = function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fetch('index.php?controller=Almacen&action=apiProcesarMovimientoHerramienta', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        showMsg('✅ Movimiento registrado con éxito', 'success');
                        setTimeout(resetForm, 2000);
                    } else {
                        showMsg('❌ Error: ' + data.error, 'danger');
                    }
                });
        };

        function resetForm() {
            document.getElementById('tool-details').style.display = 'none';
            document.getElementById('loan-card').style.display = 'none';
            document.getElementById('scanner-area').style.display = 'block';
            document.getElementById('form-herramienta').reset();
            document.getElementById('tipo').value = '';
            setOp('');
        }

        function showMsg(txt, type) {
            const box = document.getElementById('msg-box');
            box.innerHTML = `<div style="padding:1rem; border-radius:8px; margin-bottom:1rem; background:${type==='success'?'#dcfce7':'#fee2e2'}; color:${type==='success'?'#166534':'#991b1b'}">${txt}</div>`;
            setTimeout(() => box.innerHTML = '', 4000);
        }
    </script>
</body>
</html>