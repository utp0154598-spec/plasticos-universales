<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<div class="page-header">
    <h1>✏️ Editar Máquina</h1>
    <p>Actualiza los datos básicos de la máquina seleccionada</p>
</div>

<?php if (!$maquina): ?>
    <div class="alert alert-danger">Máquina no encontrada</div>
    <a href="index.php?action=listarMaquinas" class="btn">Volver</a>
<?php else: ?>
    <div class="card" style="padding: 20px;">
    <form method="POST" action="index.php?action=actualizarMaquina">
        <input type="hidden" name="machine_id" value="<?= $maquina['machine_id'] ?>">

        <label>Nombre *</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($maquina['nombre']) ?>" required><br><br>

        <label>Modelo</label>
        <input type="text" name="modelo" value="<?= htmlspecialchars($maquina['modelo'] ?? '') ?>"><br><br>

        <label>Serie</label>
        <input type="text" name="serie" value="<?= htmlspecialchars($maquina['serie'] ?? '') ?>"><br><br>

        <button type="submit" class="btn">💾 Guardar cambios</button>
        <a href="index.php?action=listarMaquinas" class="btn btn-secondary">Cancelar</a>
    </form>
    </div>
<?php endif; ?>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>




