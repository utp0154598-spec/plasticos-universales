<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Gestión de Ventas | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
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
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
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
            height: 100%;
            box-sizing: border-box;
        }

        .menu-card:not(.disabled):hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 208, 148, 0.12);
            border-color: rgba(0, 208, 148, 0.2);
            background: linear-gradient(180deg, #ffffff 0%, #F0FFF9 100%);
        }

        .illustration-wrapper {
            height: clamp(140px, 20vw, 180px);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .menu-card img {
            width: 100%;
            max-width: 220px;
            height: auto;
            transition: transform 0.5s ease;
        }

        .menu-card:hover img {
            transform: scale(1.08) rotate(2deg);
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

        /* ICONO FALLBACK */
        .icon-fallback {
            width: 80px;
            height: 80px;
            background: var(--mint-soft);
            color: var(--mint);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* MEDIA QUERIES */
        @media (max-width: 768px) {
            .dashboard-grid-2x2 { grid-template-columns: 1fr; }
            .dashboard-header { margin-bottom: 2.5rem; }
            .back-container { width: 100%; text-align: left; }
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <!-- CABECERA DE MÓDULO -->
    <div class="dashboard-header">
        <div class="back-container" style="align-self: flex-start;">
            <a href="<?= htmlspecialchars($basePath) ?>/dashboard" class="btn-back-pill">
                <i data-lucide="arrow-left" style="width: 18px;"></i> Regresar
            </a>
        </div>
        
        <div style="display: inline-block; background: var(--mint-soft); color: var(--mint); padding: 0.5rem 1.2rem; border-radius: 50px; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">
            Área Comercial
        </div>
        <h1 class="header-title">Gestión de Ventas</h1>
        <p style="color: var(--text-muted); font-size: 1.1rem; margin-top: 0.5rem;">Panel operativo de clientes y cotizaciones</p>
    </div>

    <!-- GRID DE OPCIONES -->
    <div class="dashboard-grid-2x2">
        <!-- Cotizaciones -->
        <a href="/cotizaciones" class="menu-card">
            <div class="illustration-wrapper">
                <img src="/assets/img/Ilustraciones/Cotizaciones.svg" alt="Cotizaciones">
            </div>
            <div class="card-title">Cotizaciones</div>
            <div class="card-desc">Generador de presupuestos de bolsas y cálculos técnicos.</div>
        </a>

        <!-- Clientes -->
        <a href="/index.php?controller=Production&action=listarClientes" class="menu-card">
            <div class="illustration-wrapper">
                <img src="/assets/img/Ilustraciones/Clientes.svg" alt="Clientes">
            </div>
            <div class="card-title">Clientes</div>
            <div class="card-desc">Acceso rápido a tu cartera de clientes y prospectos.</div>
        </a>

        <!-- Proveedores -->
        <a href="/index.php?controller=Production&action=listarProveedores" class="menu-card">
            <div class="illustration-wrapper">
                <img src="/assets/img/Ilustraciones/Provedores.svg" alt="Proveedores">
            </div>
            <div class="card-title">Proveedores</div>
            <div class="card-desc">Directorio de surtidores de materia prima y servicios.</div>
        </a>

        <!-- Historial -->
        <a href="/ventas/historial" class="menu-card">
            <div class="illustration-wrapper">
                <img src="/assets/img/Ilustraciones/Historial.svg" alt="Historial">
            </div>
            <div class="card-title">Historial</div>
            <div class="card-desc">Consulta cotizaciones guardadas con filtros avanzados.</div>
        </a>

        <!-- Muestras -->
        <a href="/ventas/muestras" class="menu-card">
            <div class="illustration-wrapper">
				<img src="/assets/img/Ilustraciones/Muestras.svg" alt="Historial">
            </div>
            <div class="card-title">Muestras</div>
            <div class="card-desc">Seguimiento a prototipos solicitados por clientes.</div>
        </a>

        <!-- Ordenes de compra -->
        <a href="/ventas/ordenes-compra" class="menu-card">
            <div class="illustration-wrapper">
				<img src="/assets/img/Ilustraciones/Ventas.svg" alt="Ordenes de compra">
            </div>
            <div class="card-title">Ordenes de compra</div>
            <div class="card-desc">Captura el formato, registra al usuario de sesión y descarga el PDF.</div>
        </a>

        <!-- Concentrado NB -->
        <a href="/ventas/concentrado-nb" class="menu-card">
			<div class="illustration-wrapper">
				<img src="/assets/img/Ilustraciones/ConcentradoVentas.svg" alt="Concentrado NB">
			</div>
            <div class="card-title">Concentrado NB</div>
            <div class="card-desc">Registro editable de órdenes, entregas, saldos y exportación CSV.</div>
        </a>
    </div>
</main>

<footer>
    <?php include __DIR__ . '/../layout/footer.php'; ?>
</footer>

<script>
    lucide.createIcons();
</script>

</body>
</html>