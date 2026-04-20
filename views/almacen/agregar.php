<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Inventario | Plásticos Universales</title>
    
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
            --shadow-soft: 0 10px 25px rgba(0, 0, 0, 0.03);
        }
        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; color: var(--text-dark); margin: 0; }
        main { max-width: 1200px; margin: 0 auto; padding: 2.5rem 1.5rem; animation: fadeIn 0.6s ease-out; }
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
        /* TABS DE NAVEGACIÓN */
        .nav-tabs { display: flex; gap: 0.6rem; margin-bottom: 2.5rem; background: #e2e8f0; padding: 0.4rem; border-radius: 18px; width: fit-content; }
        .nav-tab { padding: 0.7rem 1.5rem; border-radius: 12px; color: var(--text-muted); text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.3s; }
        .nav-tab.active { background: white; color: var(--mint); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        /* CARDS PREMIUM */
        .card-premium {
            background: white; border-radius: var(--radius-premium); padding: 3rem;
            box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.02);
            max-width: 800px; /* Tamaño ideal para lectura con columna única */
        }
        .card-title { font-family: 'Outfit', sans-serif; font-size: 1.5rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px; }
        /* FORMULARIO */
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.8rem; display: block; }
        .custom-input, .custom-select {
            width: 100%; padding: 1rem 1.2rem; border-radius: 16px; border: 1px solid #edf2f7;
            background: #F8FAFB; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; box-sizing: border-box;
        }
        .custom-input:focus, .custom-select:focus { outline: none; border-color: var(--mint); background: white; box-shadow: 0 0 0 4px var(--mint-soft); }
        .btn-submit {
            width: 100%; padding: 1.2rem; border-radius: 16px; border: none;
            background: var(--mint); color: white; font-weight: 800; font-size: 1rem;
            cursor: pointer; transition: all 0.3s; margin-top: 1rem;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 12px 20px rgba(0, 208, 148, 0.2); }
        /* NOTIFICACIONES */
        .alert { padding: 1.2rem 1.5rem; border-radius: 20px; margin-bottom: 2rem; font-weight: 600; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: var(--mint-soft); color: var(--mint); border: 1px solid #C6F6D5; }
        .alert-error { background: #FFF5F5; color: #E53E3E; border: 1px solid #FED7D7; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>
    <main>
        <!-- CABECERA -->
        <div class="header-section">
            <div>
                <a href="index.php?controller=Almacen&action=index" class="btn-pill">
                    <i data-lucide="arrow-left" style="width: 18px;"></i> Regresar al Inventario
                </a>
                <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 800; margin: 1.5rem 0 0 0; letter-spacing: -1.5px;">Gestionar Almacén</h1>
            </div>
        </div>
        <!-- TABS -->
        <div class="nav-tabs">
            <a href="index.php?controller=Almacen&action=index" class="nav-tab">📊 Inventario</a>
            <a href="index.php?controller=Almacen&action=agregar" class="nav-tab active">➕ Agregar Producto</a>
            <a href="index.php?controller=Almacen&action=movimientos" class="nav-tab">📦 Movimientos (QR)</a>
            <a href="index.php?controller=Almacen&action=historial" class="nav-tab">📋 Historial</a>
        </div>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i data-lucide="check-circle"></i> ¡Operación realizada con éxito! El inventario ha sido actualizado.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i data-lucide="x-circle"></i> Error: <?php echo htmlspecialchars($_GET['error']); ?>. Por favor verifica los datos.
            </div>
        <?php endif; ?>
        <!-- FORMULARIO AGREGAR MANUAL (Solo esta sección se mantiene) -->
        <div class="card-premium">
            <h3 class="card-title"><i data-lucide="plus-circle" style="color: var(--mint)"></i> Nuevo Registro Individual</h3>
            <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem;">Completa los detalles técnicos para añadir un nuevo artículo al almacén.</p>
            
            <form action="index.php?controller=Almacen&action=procesarAgregar" method="POST">
                <div class="form-group">
                    <label>Nombre del Producto / Refacción</label>
                    <input type="text" name="nombre" class="custom-input" placeholder="Ej: Correa Dentada X12" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Categoría</label>
                        <input type="text" name="categoria" class="custom-input" placeholder="Ej: Transmisión" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Inventario</label>
                        <select name="tipo_inventario" class="custom-select" required>
                            <option value="Refacción">Refacción</option>
                            <option value="Materia Prima">Materia Prima</option>
                        </select>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Stock Inicial</label>
                        <input type="number" name="stock_actual" class="custom-input" value="0" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Mínimo (Alerta)</label>
                        <input type="number" name="stock_minimo" class="custom-input" value="5" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Descripción / Observación Técnica</label>
                    <textarea name="descripcion" class="custom-input" rows="3" style="resize: none;" placeholder="Especificaciones, marca o modelo..."></textarea>
                </div>
                <button type="submit" class="btn-submit">
                    <i data-lucide="save"></i> Registrar en Almacén
                </button>
            </form>
        </div>
    </main>

    <script>
        // Inicializar Iconos
        lucide.createIcons();

        function handleFile(input) {
            const fileNameDisplay = document.getElementById('file-name');
            const dropArea = document.getElementById('drop-area');
            
            if (input.files.length > 0) {
                fileNameDisplay.innerText = input.files[0].name;
                fileNameDisplay.style.color = 'var(--mint)';
                dropArea.style.borderColor = 'var(--mint)';
                dropArea.style.background = 'white';
            }
        }
    </script>
</body>
</html>