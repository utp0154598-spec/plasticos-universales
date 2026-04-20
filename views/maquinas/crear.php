<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<h1>➕ Crear Nueva Máquina</h1>

<form method="POST" action="index.php?action=guardarMaquina">
    <label>Centro de trabajo *</label>
    <select name="work_center_id" required>
        <option value="">-- Selecciona centro --</option>
        <?php foreach ($centros as $c): ?>
            <option value="<?= $c['work_center_id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Nombre de máquina *</label>
    <input type="text" name="nombre" placeholder="Ej: Extrusora 1" required><br><br>

    <label>Modelo</label>
    <input type="text" name="modelo" placeholder="Ej: EX-100"><br><br>

    <label>Número de serie</label>
    <input type="text" name="serie" placeholder="Ej: SN-001"><br><br>

    <button type="submit" class="btn">💾 Guardar máquina</button>
    <a href="index.php?action=listarMaquinas" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>




