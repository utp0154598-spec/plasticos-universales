<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php $baseUrl = defined('APP_URL') ? APP_URL : ''; ?>
<link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/main.css?v=<?php echo time(); ?>">

<style>
    .top-actions {
        margin-bottom: 1.5rem;
    }

    .planeacion-card-illustration {
        width: 100%;
        max-width: 220px;
        height: auto;
        margin: 0 auto 1.2rem;
        display: block;
    }

    .module-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .module-header h1 {
        color: var(--color-primary);
        font-weight: 300;
        font-size: 2.5rem;
        margin: 0;
    }

    .module-header p {
        color: #666;
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }
</style>

<main>
    <div class="top-actions">
        <a href="<?php echo $baseUrl; ?>/dashboard" class="btn">&larr; Regresar al Dashboard</a>
    </div>

    <div class="module-header">
        <h1>Planificaci&oacute;n de Producci&oacute;n</h1>
        <p>Seleccione una opci&oacute;n operativa</p>
    </div>

    <div class="dashboard-grid-2x2">
        <a href="<?php echo $baseUrl; ?>/index.php?action=planeacion" class="menu-card">
            <img src="<?php echo $baseUrl; ?>/assets/img/Ilustraciones/Planeacion.svg" alt="Nueva planificación" class="planeacion-card-illustration">
            <div class="card-title">Nueva Planificaci&oacute;n</div>
            <div class="card-desc">Crear una nueva orden de producci&oacute;n planeada.</div>
        </a>

        <a href="<?php echo $baseUrl; ?>/index.php?action=trazabilidad" class="menu-card">
            <img src="<?php echo $baseUrl; ?>/assets/img/Ilustraciones/Historial.svg" alt="Ver planificaciones" class="planeacion-card-illustration">
            <div class="card-title">Ver Planificaciones</div>
            <div class="card-desc">Listar todas las &oacute;rdenes de producci&oacute;n planeadas.</div>
        </a>

        <a href="<?php echo $baseUrl; ?>/index.php?action=crearBagCode" class="menu-card">
            <img src="<?php echo $baseUrl; ?>/assets/img/Ilustraciones/Logistica.svg" alt="Crear especificación de bolsa" class="planeacion-card-illustration">
            <div class="card-title">Crear Especificaci&oacute;n de Bolsa</div>
            <div class="card-desc">Definir nuevas especificaciones de bolsas.</div>
        </a>

        <a href="<?php echo $baseUrl; ?>/index.php?action=listarBagCodes" class="menu-card">
            <img src="<?php echo $baseUrl; ?>/assets/img/Ilustraciones/Almacen.svg" alt="Especificaciones de bolsas" class="planeacion-card-illustration">
            <div class="card-title">Especificaciones de Bolsas</div>
            <div class="card-desc">Ver todas las especificaciones de bolsas disponibles.</div>
        </a>

        <a href="<?php echo $baseUrl; ?>/index.php?action=trazabilidad" class="menu-card">
            <img src="<?php echo $baseUrl; ?>/assets/img/Ilustraciones/Produccion.svg" alt="Trazabilidad" class="planeacion-card-illustration">
            <div class="card-title">Trazabilidad</div>
            <div class="card-desc">Rastrear la trazabilidad de &oacute;rdenes planeadas.</div>
        </a>
    </div>
</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
