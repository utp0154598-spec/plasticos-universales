<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<h1>📊 Editar Indicadores - <?= htmlspecialchars($maquina['nombre']) ?></h1>

<?php if (!$maquina): ?>
    <div class="alert alert-danger">Máquina no encontrada</div>
    <a href="index.php?action=listarMaquinas" class="btn">Volver</a>
<?php else: ?>
    <form method="POST" action="index.php?action=guardarIndicadores">
        <input type="hidden" name="machine_id" value="<?= $maquina['machine_id'] ?>">

        <div class="row">
            <div class="col-2">
                <label>Horas trabajadas</label>
                <input type="number" name="horas_trabajadas" step="0.01" value="<?= $indicadores['horas_trabajadas'] ?? 0 ?>">
            </div>
            <div class="col-2">
                <label>Horas de mantenimiento</label>
                <input type="number" name="horas_mantenimiento" step="0.01" value="<?= $indicadores['horas_mantenimiento'] ?? 0 ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-2">
                <label>Producción total (unidades)</label>
                <input type="number" name="producion_total" value="<?= $indicadores['producion_total'] ?? 0 ?>">
            </div>
            <div class="col-2">
                &nbsp;
            </div>
        </div>

        <button type="submit" class="btn">💾 Guardar indicadores</button>
        <a href="index.php?action=dashboardMaquina&id=<?= $maquina['machine_id'] ?>" class="btn btn-secondary">Cancelar</a>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>





