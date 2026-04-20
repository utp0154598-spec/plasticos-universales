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
        <h1>Crear Nuevo Proveedor</h1>
        <p>Registra datos de contacto y abastecimiento para compras y costales.</p>
    </div>
</div>

<div class="card proveedor-form-card">
<form method="POST" action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=guardarProveedor">
    <div class="proveedor-form-grid">
        <div class="proveedor-form-group full">
            <label for="nombre">Nombre del proveedor *</label>
            <input type="text" id="nombre" name="nombre" minlength="3" maxlength="150" required>
            <small class="proveedor-form-help">M&iacute;nimo 3 caracteres</small>
        </div>

        <div class="proveedor-form-group">
            <label for="codigo_proveedor">C&oacute;digo interno</label>
            <input type="text" id="codigo_proveedor" name="codigo_proveedor" maxlength="60">
            <small class="proveedor-form-help">Opcional para control interno</small>
        </div>

        <div class="proveedor-form-group">
            <label for="contacto">Persona de contacto</label>
            <input type="text" id="contacto" name="contacto" maxlength="100">
            <small class="proveedor-form-help">Nombre del responsable comercial</small>
        </div>

        <div class="proveedor-form-group">
            <label for="telefono">Tel&eacute;fono</label>
            <input type="tel" id="telefono" name="telefono" maxlength="20">
        </div>

        <div class="proveedor-form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="120">
        </div>

        <div class="proveedor-form-group full">
            <label for="direccion">Direcci&oacute;n</label>
            <textarea id="direccion" name="direccion" rows="3" maxlength="500"></textarea>
        </div>

        <div class="proveedor-form-group full">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3" maxlength="1000"></textarea>
        </div>

        <div class="proveedor-form-group full">
            <label class="proveedor-checkbox-row">
                <input type="checkbox" name="activo" value="1" checked>
                <span>Proveedor Activo</span>
            </label>
            <small class="proveedor-form-help">Los proveedores inactivos no aparecer&aacute;n en registro de material</small>
        </div>
    </div>

    <div class="proveedor-form-actions">
        <button type="submit" class="btn btn-success">💾 Guardar Proveedor</button>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarProveedores" class="btn btn-outline">Cancelar</a>
    </div>
</form>
</div>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
