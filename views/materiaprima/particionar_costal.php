<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem;">

<div class="page-header">
    <h1>✂️ Particionar Serial</h1>
    <p>Genera seriales hijos desde un costal principal sin perder trazabilidad.</p>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div style="margin-bottom:12px; background:#f8d7da; color:#721c24; padding:10px 12px; border-radius:8px; border-left:4px solid #dc3545;">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="card" style="padding:20px; margin-bottom:16px;">
    <h3 style="margin-top:0;">Serial Padre</h3>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px;">
        <div><strong>Serial:</strong> <?= htmlspecialchars($costal['serial'] ?? 'N/A') ?></div>
        <div><strong>Tipo:</strong> <?= htmlspecialchars($costal['tipo_material'] ?? 'N/A') ?></div>
        <div><strong>Peso disponible:</strong> <?= number_format((float)($costal['peso_disponible'] ?? 0), 2) ?> kg</div>
        <div><strong>Estado:</strong> <?= htmlspecialchars($costal['estado'] ?? 'N/A') ?></div>
    </div>
</div>

<form method="POST" action="index.php?action=ejecutarParticionCostal" id="form-particion" class="card" style="padding:20px;">
    <input type="hidden" name="bag_id" value="<?= (int)($costal['bag_id'] ?? 0) ?>">
    <input type="hidden" id="peso-disponible-padre" value="<?= number_format((float)($costal['peso_disponible'] ?? 0), 3, '.', '') ?>">

    <h3 style="margin-top:0;">Pesos de los seriales hijos</h3>
    <p style="color:#666; margin-top:0;">Cada fila crea un serial hijo nuevo con consecutivo automático.</p>

    <div id="lineas-hijos" style="display:grid; gap:10px;"></div>

    <div style="margin-top:10px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <button type="button" class="btn btn-secondary" id="btn-agregar-hijo">➕ Agregar hijo</button>
        <span id="resumen-particion" style="font-weight:700; color:#2c5f8d;">Total a particionar: 0.00 kg</span>
    </div>

    <div style="margin-top:14px;">
        <label for="motivo_particion" style="font-weight:700;">Motivo de la partición:</label>
        <textarea id="motivo_particion" name="motivo_particion" rows="2" placeholder="Ejemplo: Se dividió para abastecer tres líneas distintas."></textarea>
    </div>

    <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-success">✅ Ejecutar partición</button>
        <a href="index.php?action=verCostal&id=<?= (int)($costal['bag_id'] ?? 0) ?>" class="btn btn-secondary">← Volver</a>
    </div>
</form>

<script>
(function () {
    var contenedor = document.getElementById('lineas-hijos');
    var btnAgregar = document.getElementById('btn-agregar-hijo');
    var resumen = document.getElementById('resumen-particion');
    var form = document.getElementById('form-particion');
    var disponible = parseFloat(document.getElementById('peso-disponible-padre').value || '0');

    function recalcular() {
        var inputs = contenedor.querySelectorAll('input[name="pesos_hijos[]"]');
        var total = 0;
        inputs.forEach(function (inp) {
            var v = parseFloat(inp.value || '0');
            if (!isNaN(v) && v > 0) total += v;
        });
        resumen.textContent = 'Total a particionar: ' + total.toFixed(2) + ' kg de ' + disponible.toFixed(2) + ' kg';
        resumen.style.color = (total > disponible + 0.0001) ? '#dc3545' : '#2c5f8d';
        return total;
    }

    function agregarLinea(valor) {
        var row = document.createElement('div');
        row.style.display = 'grid';
        row.style.gridTemplateColumns = '1fr auto';
        row.style.gap = '8px';

        var input = document.createElement('input');
        input.type = 'number';
        input.step = '0.01';
        input.min = '0.01';
        input.required = true;
        input.name = 'pesos_hijos[]';
        input.placeholder = 'Peso del serial hijo (kg)';
        if (typeof valor === 'number') input.value = valor.toFixed(2);
        input.addEventListener('input', recalcular);

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-danger';
        btn.textContent = 'Eliminar';
        btn.addEventListener('click', function () {
            contenedor.removeChild(row);
            recalcular();
        });

        row.appendChild(input);
        row.appendChild(btn);
        contenedor.appendChild(row);
    }

    btnAgregar.addEventListener('click', function () {
        agregarLinea();
    });

    form.addEventListener('submit', function (e) {
        var total = recalcular();
        if (total <= 0) {
            e.preventDefault();
            alert('Debes capturar al menos un peso mayor a 0.');
            return;
        }
        if (total > disponible + 0.0001) {
            e.preventDefault();
            alert('La suma de los hijos no puede exceder el peso disponible del padre.');
            return;
        }

        if (!window.confirm('¿Confirmas la partición del serial padre en los seriales hijos capturados?')) {
            e.preventDefault();
        }
    });

    agregarLinea();
    agregarLinea();
    recalcular();
})();
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
