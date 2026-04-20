<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem;">

<div class="page-header">
    <h1>🧩 Unir Seriales</h1>
    <p>Une varios seriales del mismo tipo de material en un nuevo serial consecutivo.</p>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div style="margin-bottom:12px; background:#f8d7da; color:#721c24; padding:10px 12px; border-radius:8px; border-left:4px solid #dc3545;">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="card" style="padding:18px; margin-bottom:14px;">
    <strong>Tipo de material:</strong> <?= htmlspecialchars($tipo_material ?? 'N/A') ?>
    <?php if (!empty($costalBase)): ?>
        <span style="margin-left:10px;">| <strong>Serial base:</strong> <?= htmlspecialchars($costalBase['serial'] ?? 'N/A') ?></span>
    <?php endif; ?>
</div>

<form method="POST" action="index.php?action=ejecutarUnionCostales" id="form-union" class="card" style="padding:20px;">
    <h3 style="margin-top:0;">Selecciona los seriales a unir</h3>

    <?php if (empty($costalesDisponibles)): ?>
        <div class="alert alert-info">No hay seriales disponibles para este tipo de material.</div>
    <?php else: ?>
        <div style="overflow:auto;">
            <table style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Sel.</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Serial</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Peso Disponible (kg)</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Proveedor</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Lote</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($costalesDisponibles as $c): ?>
                        <tr>
                            <td style="padding:8px; border-bottom:1px solid #eee;">
                                <input type="checkbox" name="source_bag_ids[]" value="<?= (int)$c['bag_id'] ?>" class="js-source-bag" data-peso="<?= number_format((float)($c['peso_disponible'] ?? 0), 3, '.', '') ?>" <?= (!empty($costalBase) && (int)$costalBase['bag_id'] === (int)$c['bag_id']) ? 'checked' : '' ?>>
                            </td>
                            <td style="padding:8px; border-bottom:1px solid #eee;"><?= htmlspecialchars($c['serial'] ?? 'N/A') ?></td>
                            <td style="padding:8px; border-bottom:1px solid #eee;"><?= number_format((float)($c['peso_disponible'] ?? 0), 2) ?></td>
                            <td style="padding:8px; border-bottom:1px solid #eee;"><?= htmlspecialchars($c['proveedor_nombre'] ?? 'N/A') ?></td>
                            <td style="padding:8px; border-bottom:1px solid #eee;"><?= htmlspecialchars($c['lote_proveedor'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:10px; color:#2c5f8d; font-weight:700;" id="resumen-union">Total seleccionado: 0.00 kg</div>

        <div style="margin-top:14px;">
            <label for="motivo_union" style="font-weight:700;">Motivo de la unión:</label>
            <textarea id="motivo_union" name="motivo_union" rows="2" placeholder="Ejemplo: Consolidación de remanentes para nueva orden."></textarea>
        </div>

        <div style="margin-top:18px; display:flex; gap:10px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-success">✅ Ejecutar unión</button>
            <a href="index.php?action=listarCostales" class="btn btn-secondary">← Volver a Costales</a>
        </div>
    <?php endif; ?>
</form>

<script>
(function () {
    var form = document.getElementById('form-union');
    if (!form) return;

    var checks = form.querySelectorAll('.js-source-bag');
    var resumen = document.getElementById('resumen-union');

    function recalcular() {
        var total = 0;
        var count = 0;
        checks.forEach(function (ch) {
            if (ch.checked) {
                count++;
                var p = parseFloat(ch.getAttribute('data-peso') || '0');
                if (!isNaN(p)) total += p;
            }
        });
        if (resumen) {
            resumen.textContent = 'Total seleccionado: ' + total.toFixed(2) + ' kg (' + count + ' seriales)';
            resumen.style.color = count >= 2 ? '#2c5f8d' : '#dc3545';
        }
        return { total: total, count: count };
    }

    checks.forEach(function (ch) {
        ch.addEventListener('change', recalcular);
    });

    form.addEventListener('submit', function (e) {
        var data = recalcular();
        if (data.count < 2) {
            e.preventDefault();
            alert('Selecciona al menos 2 seriales para poder unir.');
            return;
        }
        if (!window.confirm('¿Confirmas la unión de los seriales seleccionados en un nuevo serial?')) {
            e.preventDefault();
        }
    });

    recalcular();
})();
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
