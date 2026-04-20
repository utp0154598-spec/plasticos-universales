<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<a href="index.php?action=trazabilidad" class="btn btn-secondary" style="margin-bottom: 20px; display: inline-block;">← Atrás</a>

<div class="page-header">
    <h1>⚡ Modificar Prioridad de Orden</h1>
    <p><strong>Código:</strong> <?= htmlspecialchars($orden['codigo']) ?></p>
</div>

<div class="card" style="max-width: 400px; margin: 0 auto;">
    <form method="POST" action="index.php?action=modificarPrioridad&wo=<?= $orden['work_order_id'] ?>">
        <label for="prioridad">Prioridad (1 = más alta):</label>
        <input type="number" name="prioridad" id="prioridad" min="1" max="10" value="<?= htmlspecialchars($orden['prioridad']) ?>" required style="padding: 10px; border-radius: 6px; border: 1px solid #ccc; width: 100%; margin-bottom: 20px;">
        <button type="submit" class="btn btn-warning" style="width: 100%;">Guardar</button>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
