<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

$mainCssMTime = max(
    (int) (@filemtime(__DIR__ . '/../../assets/css/main.css') ?: 0),
    (int) (@filemtime(__DIR__ . '/../../public/assets/css/main.css') ?: 0)
);
if ($mainCssMTime <= 0) {
    $mainCssMTime = time();
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= $mainCssMTime ?>">

<main class="proveedor-form-main">

<div class="proveedor-form-header">
    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarProveedores" class="proveedor-return-btn" aria-label="Volver al listado de proveedores">
        <span aria-hidden="true">←</span>
        <span>Regresar</span>
    </a>
    <div class="proveedor-title-card">
        <h1>Editar Proveedor</h1>
        <p>Actualiza informaci&oacute;n de contacto y abastecimiento.</p>
    </div>
</div>

<div class="card proveedor-form-card">
<form method="POST" action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=actualizarProveedor">
    <?php $proveedorId = htmlspecialchars($proveedor['supplier_id'] ?? ''); ?>
    <input type="hidden" name="supplier_id" value="<?= $proveedorId ?>">
    
    <div class="proveedor-form-grid">
        <div class="proveedor-form-group full">
            <label for="nombre">Nombre del proveedor *</label>
            <?php $nombre = htmlspecialchars($proveedor['nombre'] ?? ''); ?>
            <input type="text" id="nombre" name="nombre" value="<?= $nombre ?>" minlength="3" maxlength="150" required>
            <small class="proveedor-form-help">M&iacute;nimo 3 caracteres</small>
        </div>

        <div class="proveedor-form-group">
            <label for="codigo_proveedor">C&oacute;digo interno</label>
            <input type="text" id="codigo_proveedor" name="codigo_proveedor" value="<?= htmlspecialchars($proveedor['codigo'] ?? '') ?>" maxlength="60">
            <small class="proveedor-form-help">Opcional para control interno</small>
        </div>

        <div class="proveedor-form-group">
            <label for="contacto">Persona de contacto</label>
            <input type="text" id="contacto" name="contacto" value="<?= htmlspecialchars($proveedor['contacto'] ?? '') ?>" maxlength="100">
        </div>

        <div class="proveedor-form-group">
            <label for="telefono">Tel&eacute;fono</label>
            <input type="tel" id="telefono" name="telefono" value="<?= htmlspecialchars($proveedor['telefono'] ?? '') ?>" maxlength="20">
        </div>

        <div class="proveedor-form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($proveedor['email'] ?? '') ?>" maxlength="120">
        </div>

        <div class="proveedor-form-group full">
            <label for="direccion">Direcci&oacute;n</label>
            <textarea id="direccion" name="direccion" rows="3" maxlength="500"><?= htmlspecialchars($proveedor['direccion'] ?? '') ?></textarea>
        </div>

        <div class="proveedor-form-group full">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3" maxlength="1000"><?= htmlspecialchars($proveedor['observaciones'] ?? '') ?></textarea>
        </div>

        <div class="proveedor-form-group full">
            <label class="proveedor-checkbox-row">
                <?php $activo = $proveedor['activo'] ?? 0; ?>
                <input type="checkbox" name="activo" value="1" <?= $activo ? 'checked' : '' ?>>
                <span>Proveedor Activo</span>
            </label>
            <small class="proveedor-form-help">Los proveedores inactivos no aparecer&aacute;n en registro de material</small>
        </div>
    </div>

    <div class="proveedor-form-actions">
        <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarProveedores" class="btn btn-outline">Cancelar</a>
    </div>
</form>
</div>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
