<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/main.css') ?: time(); ?>">

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.cliente-header {
    background: linear-gradient(135deg, #2c5f8d 0%, #1a3d5c 100%);
    color: white;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.cliente-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-card {
    background: rgba(255,255,255,0.1);
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}

.stat-card .number {
    font-size: 2.5rem;
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
}

.stat-card .label {
    font-size: 0.9rem;
    opacity: 0.9;
}

.ordenes-table {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    overflow: hidden;
}

.ordenes-table table {
    width: 100%;
    border-collapse: collapse;
}

.ordenes-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: 700;
    border-bottom: 2px solid #dee2e6;
}

.ordenes-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #f1f1f1;
}

.ordenes-table tr:hover {
    background: #f8f9fa;
}

.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 600;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.badge-secondary {
    background: #e2e3e5;
    color: #383d41;
}

.sin-ordenes {
    text-align: center;
    padding: 60px 30px;
    color: #999;
    background: #f8f9fa;
    border-radius: 12px;
    margin: 30px 0;
}

.sin-ordenes-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.3;
}
</style>

<a href="/index.php?action=listarClientes" class="btn btn-secondary" style="margin-bottom: 20px;">← Volver a clientes</a>

<div class="cliente-header">
    <h1>👤 <?= htmlspecialchars($cliente['nombre'] ?? $nombre_cliente) ?></h1>
    <?php if ($cliente): ?>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">
            <?php if ($cliente['email']): ?>
                📧 <?= htmlspecialchars($cliente['email']) ?>
            <?php endif; ?>
            <?php if ($cliente['telefono']): ?>
                • 📞 <?= htmlspecialchars($cliente['telefono']) ?>
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <div class="cliente-stats">
        <div class="stat-card">
            <span class="number"><?= count($ordenes) ?></span>
            <span class="label">Total de Órdenes</span>
        </div>
        <div class="stat-card">
            <span class="number"><?= count(array_filter($ordenes, fn($o) => $o['activo'])) ?></span>
            <span class="label">Órdenes Activas</span>
        </div>
        <div class="stat-card">
            <span class="number"><?= count(array_filter($ordenes, fn($o) => !$o['activo'])) ?></span>
            <span class="label">Órdenes Completadas</span>
        </div>
        <div class="stat-card">
            <span class="number"><?= array_sum(array_column($ordenes, 'cantidad_planeada')) ?></span>
            <span class="label">Total Unidades</span>
        </div>
    </div>
</div>

<?php if (count($ordenes) > 0): ?>
    <div class="ordenes-table">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Medida</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ordenes as $orden): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($orden['codigo']) ?></strong>
                        </td>
                        <td><?= htmlspecialchars($orden['producto'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($orden['medida'] ?? 'N/A') ?></td>
                        <td><?= number_format($orden['cantidad_planeada']) ?></td>
                        <td><?= date('d/m/Y', strtotime($orden['created_at'])) ?></td>
                        <td>
                            <?php if ($orden['activo']): ?>
                                <span class="badge badge-success">✓ Activa</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">✗ Completada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/index.php?action=trazabilidad&wo=<?= $orden['work_order_id'] ?>" class="btn btn-info" style="padding: 6px 12px; font-size: 0.85em;">
                                Ver detalles
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="sin-ordenes">
        <div class="sin-ordenes-icon">📦</div>
        <h3>Sin órdenes registradas</h3>
        <p>Este cliente aún no tiene órdenes de producción.</p>
        <a href="/index.php?action=planeacion" class="btn" style="margin-top: 20px;">
            + Crear primera orden
        </a>
    </div>
<?php endif; ?>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
