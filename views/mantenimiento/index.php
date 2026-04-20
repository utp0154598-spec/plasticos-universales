<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Mantenimiento | Plásticos Universales</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">

    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --text-dark: #1A202C;
            --text-muted: #718096;
            --radius-premium: 28px;
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 1.2rem;
            animation: fadeInPage 0.6s ease-out;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* CABECERA RESPONSIVE */
        .dashboard-header {
            margin-bottom: 3.5rem;
            position: relative;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .btn-back-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .btn-back-pill:hover {
            color: var(--mint);
            transform: translateX(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        .header-title {
            color: #1A202C;
            font-weight: 800;
            font-size: clamp(1.8rem, 5vw, 2.8rem);
            margin: 0;
            letter-spacing: -1.5px;
            line-height: 1.1;
        }

        /* GRID ADAPTABLE */
        .dashboard-grid-2x2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 columnas por defecto */
            gap: 2rem;
        }

        .menu-card {
            background: white;
            border-radius: var(--radius-premium);
            padding: 3rem 2rem;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
        }

        .menu-card:not(.disabled):hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 208, 148, 0.12);
            border-color: rgba(0, 208, 148, 0.2);
            background: linear-gradient(180deg, #ffffff 0%, #F0FFF9 100%);
        }

        .menu-card img {
            width: clamp(150px, 25vw, 250px);
            height: auto;
            margin-bottom: 2rem;
            transition: transform 0.5s ease;
        }

        .menu-card:hover img {
            transform: scale(1.05) rotate(2deg);
        }

        .card-title {
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.6rem;
            letter-spacing: -0.5px;
        }

        .card-desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.5;
            max-width: 30ch;
        }

        .disabled {
            opacity: 0.6;
            cursor: not-allowed;
            filter: grayscale(0.8);
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            background: var(--mint-soft);
            color: var(--mint);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        /* MEDIA QUERIES */
        @media (max-width: 900px) {
            .dashboard-grid-2x2 { gap: 1.5rem; }
            .menu-card { padding: 2rem 1.5rem; }
        }

        @media (max-width: 768px) {
            .dashboard-grid-2x2 { grid-template-columns: 1fr; } /* 1 columna en móvil */
            .dashboard-header { margin-bottom: 2.5rem; }
            
            /* En móvil, el botón de regresar se queda arriba a la izquierda */
            .back-container { width: 100%; text-align: left; }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <!-- CONTENEDOR DE CABECERA -->
        <div class="dashboard-header">
            <div class="back-container" style="align-self: flex-start;">
                <a href="/dashboard" class="btn-back-pill">
                    <i data-lucide="arrow-left" style="width: 18px;"></i> Regresar
                </a>
            </div>
            
            <div style="display: inline-block; background: var(--mint-soft); color: var(--mint); padding: 0.5rem 1.2rem; border-radius: 50px; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">
                Módulo Operativo
            </div>
            <h1 class="header-title">Gestión de Mantenimiento</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-top: 0.5rem;">Panel centralizado de control técnico</p>
        </div>

        <div class="dashboard-grid-2x2">
            <!-- TARJETA: ORDENES -->
            <a href="/index.php?controller=Mantenimiento&action=nueva_orden" class="menu-card">
                <img src="/assets/img/Ilustraciones/Correctivo.svg" alt="Mantenimiento Correctivo"> 
                <div class="card-title">Orden de Mantenimiento</div>
                <div class="card-desc">Registrar y gestionar tareas de reparación correctiva.</div>
            </a>
			
            <!-- TARJETA: PREVENTIVO -->
            <a href="/index.php?controller=Mantenimiento&action=preventivo" class="menu-card">
                <img src="/assets/img/Ilustraciones/Preventivo.svg" alt="Mantenimiento Preventivo"> 
                <div class="card-title">Mantenimiento Preventivo</div>
                <div class="card-desc">Programación y seguimiento de servicios rutinarios.</div>
            </a>

            <!-- TARJETA: ALMACEN -->
            <a href="/index.php?controller=Almacen&action=index" class="menu-card">
                <img src="/assets/img/Ilustraciones/Almacen.svg" alt="Almacen"> 
                <div class="card-title">Almacén</div>
                <div class="card-desc">Control de stock, códigos QR y suministros técnicos.</div>
            </a>

            <!-- TARJETA: HERRAMIENTAS -->
            <a href="/index.php?controller=Mantenimiento&action=herramientas" class="menu-card">
				<img src="/assets/img/Ilustraciones/Herramientas.svg" alt="Almacen">
                <div class="card-title">Herramientas</div>
                <div class="card-desc">Control del almacen de herammientas.</div>
            </a>
        </div>
    </main>

    <footer style="text-align: center; padding: 3rem; color: #A0AEC0; font-size: 0.85rem; font-weight: 600;">
        &copy; <?php echo date('Y'); ?> Plásticos Universales &bull; Departamento de Mantenimiento
    </footer>

    <script>
      lucide.createIcons();
    </script>
</body>
</html>