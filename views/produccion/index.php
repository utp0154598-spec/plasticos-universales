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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producción | Plásticos Universales</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        .produccion-card-illustration {
            width: 100%;
            max-width: 220px;
            height: auto;
            margin: 0 auto 1.2rem;
            display: block;
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
   <div style="text-align: center; margin-bottom: 2rem; position: relative;">
            <!-- BOTÓN VOLVER -->
            <div style="position: absolute; left: 0; top: 0;">
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/dashboard" class="btn-back-pill">
                    <i data-lucide="arrow-left" style="width: 16px;"></i>
                    <span>Regresar</span>
                </a>
            </div>
            <h1 style="color: var(--color-primary); font-weight: 300; font-size: 2.5rem;">Gestión de Producción</h1>
            <p style="color: #666; font-size: 1.1rem; margin-top: 0.5rem;">Seleccione una opción operativa</p>
        </div>

    <div class="dashboard-grid-2x2">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=seleccionarCentro" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Produccion.svg" alt="Producción en línea" class="produccion-card-illustration">
            <div class="card-title">Producción en Línea</div>
            <div class="card-desc">Registrar producción en centros de trabajo.</div>
        </a>

        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=trazabilidad" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Planeacion.svg" alt="Trazabilidad" class="produccion-card-illustration">
            <div class="card-title">Trazabilidad</div>
            <div class="card-desc">Consultar historial y trazabilidad de órdenes.</div>
        </a>

        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=listarBagCodes" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Logistica.svg" alt="Códigos de bolsa" class="produccion-card-illustration">
            <div class="card-title">Códigos de Bolsa</div>
            <div class="card-desc">Gestionar códigos y especificaciones de bolsas.</div>
        </a>

        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=listarCostales" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Almacen.svg" alt="Materias primas" class="produccion-card-illustration">
            <div class="card-title">Materias Primas</div>
            <div class="card-desc">Gestionar costales de materia prima.</div>
        </a>

        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=listarBobinas" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Mantenimiento.svg" alt="Bobinas" class="produccion-card-illustration">
            <div class="card-title">Bobinas</div>
            <div class="card-desc">Gestionar bobinas producidas.</div>
        </a>

        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=listarMaquinas" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Correctivo.svg" alt="Máquinas" class="produccion-card-illustration">
            <div class="card-title">Máquinas</div>
            <div class="card-desc">Gestionar máquinas y equipos.</div>
        </a>

        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?controller=Production&action=historialProduccion" class="menu-card">
            <img src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/img/Ilustraciones/Historial.svg" alt="Historial" class="produccion-card-illustration">
            <div class="card-title">Historial</div>
            <div class="card-desc">Consultar historial de producción.</div>
        </a>
    </div>
</main>

    <footer>
       <?php include __DIR__ . '/../layout/footer.php'; ?>
    </footer>

<script>
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
</script>

</body>
</html>
