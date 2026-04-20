<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Herramienta | Plásticos Universales</title>
    <link rel="stylesheet" href="public/assets/css/main.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --mint: #00D094;
            --mint-dark: #00B380;
            --mint-soft: #F0FFF9;
            --dark: #1A202C;
            --muted: #718096;
            --bg: #F8FAFB;
            --white: #FFFFFF;
            --border: #E2E8F0;
            --radius: 20px;
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--bg) !important; margin: 0; padding: 0; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }

        /* TABS (Igualando a Almacén pero con estilo Mint) */
        .nav-tabs { display: flex; gap: 12px; margin-bottom: 2rem; justify-content: center; }
        .nav-tab { 
            padding: 12px 24px; background: white; border: 1px solid var(--border); 
            border-radius: 50px; color: var(--muted); text-decoration: none; 
            font-weight: 700; font-size: 0.9rem; transition: 0.3s;
            display: flex; align-items: center; gap: 8px;
        }
        .nav-tab.active { background: var(--dark); color: white; border-color: var(--dark); }

        /* FORM CARD */
        .form-card {
            background: white; border-radius: var(--radius); padding: 3.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04); border: 1px solid var(--border);
            max-width: 750px; margin: 0 auto;
        }

        .section-title { font-size: 1.6rem; font-weight: 800; color: var(--dark); margin-bottom: 2rem; border-bottom: 2px solid var(--bg); padding-bottom: 1rem; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .full-width { grid-column: 1 / span 2; }

        .input-group label { display: block; font-weight: 700; color: #4A5568; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 8px; }
        .custom-input { width: 100%; padding: 14px; border-radius: 12px; border: 1.5px solid #E2E8F0; background: #F8FAFC; font-weight: 600; transition: 0.2s; box-sizing: border-box; }
        .custom-input:focus { border-color: var(--mint); outline: none; background: white; box-shadow: 0 0 0 4px var(--mint-soft); }

        .btn-submit { background: var(--dark); color: white; border: none; padding: 18px; border-radius: 50px; font-weight: 800; font-size: 1rem; cursor: pointer; width: 100%; margin-top: 2rem; transition: 0.3s; }
        .btn-submit:hover { background: var(--mint); transform: translateY(-2px); }
        .btn-submit:disabled { background: #CBD5E0; cursor: not-allowed; }

        #message-container { margin-bottom: 1.5rem; }
    </style>
</head>
<?php include __DIR__ . '/../layout/header.php'; ?>
<body>
    <div class="container">
        <!-- TABS MEJORADAS -->
        <div class="nav-tabs">
            <a href="index.php?controller=Mantenimiento&action=herramientas" class="nav-tab">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregarHerramienta" class="nav-tab active">➕ Importar/Agregar</a>
            <a href="index.php?controller=Almacen&action=movimientos_herramienta" class="nav-tab">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial_herramientas" class="nav-tab">📋 Historial</a>
        </div>

        <div class="form-card">
            <h2 class="section-title">✨ Registrar Nueva Herramienta</h2>
            
            <div id="message-container"></div>

            <form id="add-tool-form">
                <input type="hidden" name="tipo_inventario" value="Herramienta">
                
                <div class="form-grid">
                    <div class="input-group full-width">
                        <label>Nombre de la Herramienta *</label>
                        <input type="text" name="nombre" class="custom-input" placeholder="Ej: Esmeril Angular 7p" required>
                    </div>

                    <div class="input-group">
                        <label>Marca *</label>
                        <input type="text" name="marca" class="custom-input" placeholder="Ej: Milwaukee" required>
                    </div>
                    <div class="input-group">
                        <label>Modelo / Serie</label>
                        <input type="text" name="modelo" class="custom-input" placeholder="Ej: FUEL-M18">
                    </div>

                    <div class="input-group">
                        <label>Categoría *</label>
                        <input type="text" name="categoria" class="custom-input" placeholder="Ej: Eléctrica" required>
                    </div>
                    <div class="input-group">
                        <label>Ubicación / Estantería</label>
                        <input type="text" name="ubicacion_exacta" class="custom-input" placeholder="Ej: Gaveta A1">
                    </div>

                    <div class="input-group full-width">
                        <label>Descripción Técnica</label>
                        <textarea name="descripcion" class="custom-input" rows="3" placeholder="Accesorios, estado actual..."></textarea>
                    </div>

                    <div class="input-group">
                        <label>Stock Inicial *</label>
                        <input type="number" name="stock_actual" class="custom-input" value="1" required min="1">
                    </div>
                    <div class="input-group">
                        <label>Stock Mínimo (Alerta) *</label>
                        <input type="number" name="stock_minimo" class="custom-input" value="1" required min="1">
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btn-save">✓ Guardar Herramienta</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('add-tool-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const btn = document.getElementById('btn-save');
            const formData = new FormData(this);

            btn.disabled = true;
            btn.innerText = '⏳ Guardando herramienta...';

            // Llamamos a la API de guardar que creamos en el controlador
            fetch('index.php?controller=Almacen&action=apiGuardarHerramienta', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = '✓ Guardar Herramienta';

                if (data.success) {
                    showMessage('✅ ¡Herramienta registrada con éxito!', 'success');
                    this.reset();
                    // Redirigimos a la tabla de herramientas después de 1.5 segundos
                    setTimeout(() => {
                        window.location.href = 'index.php?controller=Mantenimiento&action=herramientas';
                    }, 1500);
                } else {
                    showMessage('❌ Error: ' + data.error, 'error');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = '✓ Guardar Herramienta';
                showMessage('❌ Error de conexión al servidor', 'error');
            });
        });

        function showMessage(msg, type) {
            const container = document.getElementById('message-container');
            const color = type === 'success' ? '#00D094' : '#E53E3E';
            const bg = type === 'success' ? '#F0FFF9' : '#FFF5F5';
            
            container.innerHTML = `
                <div style="background:${bg}; color:${color}; padding:1rem; border-radius:12px; border:1px solid ${color}; text-align:center; font-weight:800; margin-bottom:1.5rem;">
                    ${msg}
                </div>`;
        }
    </script>
</body>
</html>