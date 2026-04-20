<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<link rel="stylesheet" href="/intranet/assets/css/main.css?v=<?php echo time(); ?>">
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<style>
    .image-preview {
        max-width: 180px;
        width: 100%;
        height: auto;
        border-radius: 8px;
        border: 1px solid #ddd;
        display: block;
        margin: 0 auto;
    }

    .dashboard-title {
        margin-bottom: 1.5rem;
    }

    .dashboard-actions {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
</style>

<main>
<h1 class="dashboard-title">⚙️ Dashboard - <?= htmlspecialchars($maquina['nombre']) ?></h1>

<div class="row">
    <div class="col-2">
        <div class="card">
            <h3>Información</h3>
            <p><strong>Centro:</strong> <?= htmlspecialchars($maquina['centro'] ?? 'N/A') ?></p>
            <p><strong>Modelo:</strong> <?= htmlspecialchars($maquina['modelo'] ?? 'N/A') ?></p>
            <p><strong>Serie:</strong> <?= htmlspecialchars($maquina['serie'] ?? 'N/A') ?></p>
            <p><strong>Estado:</strong> <span class="badge badge-success">Activa</span></p>
        </div>
    </div>

    <div class="col-2">
        <div class="card">
            <h3>Foto</h3>
            <?php if ($maquina['foto']): ?>
                <?php
                    $fotoSrc = $maquina['foto'];
                    if ($fotoSrc && strpos($fotoSrc, 'http://') !== 0 && strpos($fotoSrc, 'https://') !== 0 && strpos($fotoSrc, '/') !== 0) {
                        $fotoSrc = '/' . ltrim($fotoSrc, '/');
                    }
                ?>
                <img src="<?= htmlspecialchars($fotoSrc) ?>" alt="<?= htmlspecialchars($maquina['nombre']) ?>" class="image-preview">
            <?php else: ?>
                <p><em>Sin foto</em></p>
            <?php endif; ?>
            <form method="POST" action="index.php?action=subirFoto" enctype="multipart/form-data" style="margin-top: 10px;">
                <input type="hidden" name="machine_id" value="<?= $maquina['machine_id'] ?>">
                <input type="file" name="foto" accept="image/*" required>
                <button type="submit" class="btn" style="margin-top: 10px;">📷 Subir foto</button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <h3>📊 Indicadores</h3>
    <div class="row">
        <div class="col">
            <p><strong>Horas trabajadas:</strong></p>
            <p style="font-size: 2rem; color: #2c5f8d; font-weight: bold;"><?= $indicadores['horas_trabajadas'] ?? 0 ?> hrs</p>
        </div>
        <div class="col">
            <p><strong>Horas de mantenimiento:</strong></p>
            <p style="font-size: 2rem; color: #f0ad4e; font-weight: bold;"><?= $indicadores['horas_mantenimiento'] ?? 0 ?> hrs</p>
        </div>
        <div class="col">
            <p><strong>Producción total:</strong></p>
            <p style="font-size: 2rem; color: #5cb85c; font-weight: bold;"><?= $indicadores['producion_total'] ?? 0 ?> unid.</p>
        </div>
        <div class="col">
            <p><strong>Defectos:</strong></p>
            <p style="font-size: 2rem; color: #d9534f; font-weight: bold;"><?= $indicadores['defectos_totales'] ?? 0 ?></p>
        </div>
    </div>
    <p><strong>Última actualización:</strong> <?= $indicadores['ultima_actualizacion'] ?? 'N/A' ?></p>
    <a href="index.php?action=editarIndicadores&id=<?= $maquina['machine_id'] ?>" class="btn btn-info" style="margin-top: 15px;">✏️ Editar indicadores</a>
</div>

<div class="card">
    <h3>🔄 Orden Activa</h3>
    <?php if ($ordenActiva): ?>
        <p><strong>Operation ID:</strong> <span class="badge badge-info"><?= $ordenActiva['operation_id'] ?></span></p>
        <p><strong>Operación:</strong> <?= htmlspecialchars($ordenActiva['nombre_operacion']) ?></p>
        <p><strong>Status:</strong> <span class="badge badge-success"><?= htmlspecialchars($ordenActiva['status']) ?></span></p>
        <p><strong>Inicio:</strong> <?= $ordenActiva['fecha_inicio'] ?? 'Pendiente' ?></p>
    <?php else: ?>
        <div class="alert alert-info">⏳ No hay orden activa en esta máquina</div>
    <?php endif; ?>
</div>

<div class="dashboard-actions">
    <a href="index.php?action=listarMaquinas" class="btn btn-secondary">← Volver a máquinas</a>
    <a href="index.php?action=editarMaquina&id=<?= $maquina['machine_id'] ?>" class="btn">Editar máquina</a>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>




