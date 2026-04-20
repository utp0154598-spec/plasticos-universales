<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimientos | Plásticos Universales</title>

    <!-- html5-qrcode Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.4/html5-qrcode.min.js"></script>
    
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
            --radius-premium: 32px;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; color: var(--text-dark); margin: 0; }

        main { max-width: 900px; margin: 0 auto; padding: 2.5rem 1.5rem; animation: fadeIn 0.6s ease-out; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        /* HEADER & NAVIGATION (COHERENCIA VISUAL) */
        .header-section { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; }
        
        .btn-pill {
            display: inline-flex; align-items: center; gap: 8px; padding: 0.7rem 1.4rem;
            border-radius: 50px; font-weight: 700; font-size: 0.85rem; text-decoration: none;
            transition: all 0.3s; border: 1px solid #edf2f7; background: white; color: var(--text-muted);
            box-shadow: var(--shadow-soft); cursor: pointer;
        }
        .btn-pill:hover { color: var(--mint); transform: translateX(-5px); }

        .nav-tabs { display: flex; gap: 0.6rem; margin-bottom: 3rem; background: #e2e8f0; padding: 0.4rem; border-radius: 18px; width: fit-content; }
        .nav-tab { padding: 0.7rem 1.5rem; border-radius: 12px; color: var(--text-muted); text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.3s; }
        .nav-tab.active { background: white; color: var(--mint); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        /* SCANNER BOX */
        .card-premium {
            background: white; border-radius: var(--radius-premium); padding: 3.5rem 3rem;
            box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.01);
            text-align: center; margin-bottom: 2.5rem; position: relative;
        }
        .card-premium::after { content: ''; position: absolute; bottom: 0; left: 15%; width: 70%; height: 1px; background: linear-gradient(90deg, transparent, #edf2f7, transparent); }

        .scanner-wrapper {
            width: 100%; max-width: 450px; margin: 2rem auto; position: relative;
            border-radius: 28px; overflow: hidden; border: 4px solid var(--mint-soft);
            box-shadow: 0 0 0 1px var(--mint);
        }

        #qr-reader { width: 100% !important; border: none !important; }
        button#html5-qrcode-button-camera-start, 
        button#html5-qrcode-button-camera-stop {
            background: var(--mint) !important; color: white !important; border: none !important;
            padding: 12px 24px !important; border-radius: 50px !important; font-weight: 800 !important;
            cursor: pointer !important; margin: 15px 0 !important; text-transform: uppercase; font-size: 0.75rem;
        }

        /* PRODUCT INFO SHOWCASE */
        .product-card {
            display: none; background: white; border-radius: var(--radius-premium);
            padding: 3rem; border: 1px solid rgba(0,0,0,0.01); box-shadow: var(--shadow-soft);
            animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
        .info-pill { background: #F8FAFB; padding: 1.2rem; border-radius: 20px; border: 1px solid #edf2f7; }
        .pill-label { font-size: 0.7rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.4rem; letter-spacing: 0.5px; }
        .pill-value { font-size: 1.1rem; font-weight: 800; color: var(--text-dark); }

        /* FORMULARIO MOVIMIENTO */
        .custom-input {
            width: 100%; padding: 1.1rem 1.4rem; border-radius: 18px; border: 1px solid #edf2f7;
            background: #F8FAFB; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; box-sizing: border-box;
        }
        .custom-input:focus { outline: none; border-color: var(--mint); background: white; box-shadow: 0 0 0 5px var(--mint-soft); }

        .movement-types { display: flex; gap: 1.2rem; margin: 1rem 0 2rem 0; }
        .type-option {
            flex: 1; cursor: pointer; text-align: center; padding: 1.5rem 1rem; border-radius: 24px;
            border: 2px solid #edf2f7; transition: all 0.3s;
        }
        .type-option input { display: none; }
        .type-option i { display: block; margin-bottom: 8px; }
        
        .type-option:has(input[value="entrada"]:checked) { border-color: #48BB78; background: #F0FFF4; color: #38A169; transform: translateY(-3px); box-shadow: 0 8px 15px rgba(56, 161, 105, 0.1); }
        .type-option:has(input[value="salida"]:checked) { border-color: #F56565; background: #FFF5F5; color: #E53E3E; transform: translateY(-3px); box-shadow: 0 8px 15px rgba(229, 62, 62, 0.1); }

        .btn-confirm {
            width: 100%; padding: 1.4rem; border-radius: 20px; border: none;
            background: var(--mint); color: white; font-weight: 800; font-size: 1rem;
            cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-confirm:hover { transform: translateY(-4px); box-shadow: 0 15px 30px rgba(0, 208, 148, 0.3); }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <!-- CABECERA (Alineada como en las demás páginas) -->
        <div class="header-section">
            <div>
                <a href="index.php?controller=Almacen&action=index" class="btn-pill">
                    <i data-lucide="chevron-left" style="width: 18px;"></i> Catálogo
                </a>
                <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 800; margin: 1.5rem 0 0 0; letter-spacing: -1.5px;">Panel de Movimientos</h1>
            </div>
            <div style="background: var(--mint-soft); color: var(--mint); padding: 0.5rem 1.4rem; border-radius: 50px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase;">
                Lector QR Activo
            </div>
        </div>

        <!-- TABS NAVEGACIÓN (Alineados a la izquierda para consistencia) -->
        <div class="nav-tabs">
            <a href="index.php?controller=Almacen&action=index" class="nav-tab">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregar" class="nav-tab">➕ Agregar Registro</a>
            <a href="index.php?controller=Almacen&action=movimientos" class="nav-tab active">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial" class="nav-tab">📋 Historial</a>
        </div>

        <div id="messages"></div>

        <!-- SECCIÓN ESCÁNER -->
        <div class="card-premium">
            <h2 style="font-family: 'Outfit'; font-size: 1.8rem; margin: 0; letter-spacing: -1px; color: var(--text-dark);">Enfoque de Cámara</h2>
            <p style="color: var(--text-muted); margin-top: 10px; font-size: 0.95rem;">Escanea el código QR del producto para cargar sus detalles automáticamente.</p>
            
            <div class="scanner-wrapper">
                <div id="qr-reader"></div>
            </div>

            <div style="display: flex; justify-content: center; gap: 10px; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">
                <i data-lucide="shield-check" style="width: 16px; color: var(--mint);"></i> Sistema de Verificación Seguro
            </div>
        </div>

        <!-- INFORMACIÓN DEL PRODUCTO Y FORMULARIO -->
        <section class="product-card" id="product-section">
            <div id="alert-banner" style="display:none; padding:1.4rem; border-radius:24px; margin-bottom:2.5rem; background:var(--mint-soft); color:var(--mint); border: 1px solid #C6F6D5; font-weight:800; text-align:center;">
            </div>

            <h3 style="font-family: 'Outfit'; font-size: 1.5rem; margin: 0; color: var(--mint); display: flex; align-items: center; gap: 10px;">
                <i data-lucide="check-circle-2"></i> Artículo Identificado
            </h3>
            
            <div class="product-grid" id="product-info">
                <!-- Dinámico -->
            </div>

            <div style="border-top: 2px dashed #edf2f7; padding-top: 3rem; margin-top: 1rem;">
                <h3 style="font-family: 'Outfit'; font-size: 1.4rem; margin-bottom: 2rem; color: var(--text-dark);">Actualizar Existencias</h3>
                
                <form id="movement-form">
                    <input type="hidden" id="producto_id" name="producto_id">

                    <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem; display: block;">Seleccione el tipo de operación:</label>
                    <div class="movement-types">
                        <label class="type-option">
                            <input type="radio" name="tipo" value="entrada" required>
                            <i data-lucide="plus-square" style="width: 28px; margin: 0 auto 8px;"></i>
                            <b>ENTRADA</b>
                        </label>
                        <label class="type-option">
                            <input type="radio" name="tipo" value="salida" required>
                            <i data-lucide="minus-square" style="width: 28px; margin: 0 auto 8px;"></i>
                            <b>SALIDA</b>
                        </label>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.8rem; display: block;">Cantidad:</label>
                            <input type="number" id="cantidad" name="cantidad" class="custom-input" min="1" required placeholder="0">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.8rem; display: block;">Referencia / Notas:</label>
                            <input type="text" id="observaciones" name="observaciones" class="custom-input" placeholder="Ej: Reposición semanal o Factura #123">
                        </div>
                    </div>

                    <div style="display: flex; gap: 1.2rem; margin-top: 3rem;">
                        <button type="button" class="btn-pill" id="clear-btn" style="flex: 1; justify-content: center; height: 60px; font-weight: 800;">Limpiar</button>
                        <button type="submit" class="btn-confirm" id="submit-btn" style="flex: 2; height: 60px;">
                            <i data-lucide="save"></i> Procesar Movimiento
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script>
        // ESTADO Y FUNCIONES JS (Se mantienen igual)
        const state = { currentProduct: null, scannerRunning: false, html5QrcodeScanner: null };
        const elements = {
            productSection: document.getElementById('product-section'),
            qrReader: document.getElementById('qr-reader'),
            movementForm: document.getElementById('movement-form'),
            productId: document.getElementById('producto_id'),
            productInfo: document.getElementById('product-info'),
            messages: document.getElementById('messages'),
            alertBanner: document.getElementById('alert-banner'),
            submitBtn: document.getElementById('submit-btn'),
            clearBtn: document.getElementById('clear-btn'),
        };

        function initQrScanner() {
            if (state.html5QrcodeScanner) return;
            state.html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", { fps: 15, qrbox: { width: 250, height: 250 }, aspectRatio: 1.0 }, false);
            state.html5QrcodeScanner.render(handleQrScanned, (err) => { });
            state.scannerRunning = true;
        }

        function handleQrScanned(decodedText) {
            if (!decodedText) return;
            fetchProductByQr(decodedText);
        }

        function fetchProductByQr(qrCode) {
            const formData = new FormData();
            formData.append('codigo_qr', qrCode);
            fetch('index.php?controller=Almacen&action=apiObtenerPorQR', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        state.currentProduct = data;
                        displayProduct(data);
                        clearMessages();
                    } else { showMessage('❌ No encontrado', 'error'); }
                });
        }

        function displayProduct(product) {
            elements.productId.value = product.id; 
            const sActual = parseInt(product.stock_actual);
            const isLow = sActual <= parseInt(product.stock_minimo);

            elements.productInfo.innerHTML = `
                <div class="info-pill"><div class="pill-label">Nombre</div><div class="pill-value">${product.nombre}</div></div>
                <div class="info-pill"><div class="pill-label">Categoría</div><div class="pill-value">${product.categoria}</div></div>
                <div class="info-pill"><div class="pill-label">Stock Actual</div><div class="pill-value">${product.stock_actual}</div></div>
                <div class="info-pill"><div class="pill-label">Estatus</div><div class="pill-value" style="color:${isLow ? '#E53E3E' : 'var(--mint)'}">${isLow ? '⚠️ Crítico' : '✅ Ok'}</div></div>
            `;
            elements.productSection.style.display = 'block';
            elements.productSection.scrollIntoView({ behavior: 'smooth' });
        }

        elements.movementForm.addEventListener('submit', (e) => {
            e.preventDefault();
            fetch('index.php?controller=Almacen&action=apiProcesarMovimiento', { method: 'POST', body: new FormData(elements.movementForm) })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        elements.alertBanner.innerHTML = `✓ Stock Actualizado: ${data.nuevo_stock}`;
                        elements.alertBanner.style.display = 'block';
                        if (state.currentProduct) {
                            state.currentProduct.stock_actual = data.nuevo_stock;
                            displayProduct(state.currentProduct);
                        }
                    }
                });
        });

        elements.clearBtn.addEventListener('click', () => {
            elements.movementForm.reset();
            elements.productSection.style.display = 'none';
        });

        function clearMessages() { elements.messages.innerHTML = ''; }
        function showMessage(msg, type) {
            const textColor = type === 'info' ? 'var(--mint)' : '#E53E3E';
            elements.messages.innerHTML = `<div style="background:white; color:${textColor}; padding:1.2rem; border-radius:32px; border:1px solid #edf2f7; box-shadow:var(--shadow-soft); margin-bottom:1.5rem; text-align:center; font-weight:800;">${msg}</div>`;
        }

        window.onload = () => { lucide.createIcons(); initQrScanner(); };
    </script>
</body>
</html>