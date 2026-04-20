<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1120px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
    .editor-shell {
        background: linear-gradient(135deg, #eef5ff 0%, #f7fbff 55%, #ffffff 100%);
        border: 1px solid #d9e6f7;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 12px 32px rgba(30, 64, 110, 0.08);
    }
    .editor-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 16px;
        align-items: start;
    }
    .editor-card {
        background: #fff;
        border: 1px solid #d9e6f7;
        border-radius: 12px;
        padding: 16px;
    }
    .section-title { margin: 0 0 10px; font-size: 15px; color: #1a3a5c; }
    .field-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; }
    .check-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid #e4ecf8;
        background: #fbfdff;
        font-size: 14px;
    }
    .preview-frame {
        width: 100%;
        height: 620px;
        border: 1px solid #d0deef;
        border-radius: 10px;
        background: #fff;
    }
    @media (max-width: 980px) {
        .editor-grid { grid-template-columns: 1fr; }
        .preview-frame { height: 460px; }
    }
</style>

<div class="page-header">
    <h1>⚙️ Editor de Etiqueta Sellado</h1>
    <p>Personaliza la impresión de etiquetas de sellado.</p>
</div>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div style="margin-bottom:12px; background:#d4edda; color:#155724; padding:10px 12px; border-radius:8px; border-left:4px solid #28a745;">
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div style="margin-bottom:12px; background:#f8d7da; color:#721c24; padding:10px 12px; border-radius:8px; border-left:4px solid #dc3545;">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php
    $fields = $labelConfig['fields'] ?? [];
    $previewItems = is_array($previewItems ?? null) ? $previewItems : [];
    $fieldDefinitions = is_array($fieldDefinitions ?? null) ? $fieldDefinitions : [];
    $has = function ($key) use ($fields) { return in_array($key, $fields, true); };
    $previewDefaultId = !empty($previewItems) ? (int)($previewItems[0]['output_id'] ?? 0) : 0;
?>

<div class="editor-shell">
<div class="editor-grid">
    <form id="sellado-editor-form" method="POST" action="index.php?action=guardarEditorEtiquetaSellado" class="editor-card">
        <h3 class="section-title">1) Medidas y títulos</h3>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; margin-bottom:14px;">
            <div>
                <label style="font-weight:700;">Ancho (cm)</label>
                <input id="width_cm" name="width_cm" type="number" step="0.1" min="4" max="30" value="<?= htmlspecialchars((string)($labelConfig['width_cm'] ?? 10)) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
            <div>
                <label style="font-weight:700;">Alto (cm)</label>
                <input id="height_cm" name="height_cm" type="number" step="0.1" min="4" max="30" value="<?= htmlspecialchars((string)($labelConfig['height_cm'] ?? 16)) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
            <div>
                <label style="font-weight:700;">Título</label>
                <input id="title" name="title" type="text" maxlength="60" value="<?= htmlspecialchars((string)($labelConfig['title'] ?? 'ETIQUETA SELLADO')) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
            <div>
                <label style="font-weight:700;">Subtítulo</label>
                <input id="subtitle" name="subtitle" type="text" maxlength="80" value="<?= htmlspecialchars((string)($labelConfig['subtitle'] ?? 'PRODUCCION TERMINADA')) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
        </div>

        <h3 class="section-title">2) Campos visibles</h3>
        <div class="field-grid" style="margin-bottom:16px;">
            <?php foreach ($fieldDefinitions as $key => $meta): ?>
                <label class="check-item" style="cursor:pointer;">
                    <input type="checkbox" name="fields[]" value="<?= htmlspecialchars((string)$key) ?>" <?= $has($key) ? 'checked' : '' ?>>
                    <?= htmlspecialchars((string)($meta['label'] ?? $key)) ?>
                </label>
            <?php endforeach; ?>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-success">💾 Guardar configuración</button>
            <button type="button" id="btn-preview" class="btn btn-primary">👁 Visualizar</button>
            <a href="index.php?action=etiquetasSellado" class="btn btn-secondary">← Volver a etiquetas</a>
        </div>
    </form>

    <div class="editor-card">
        <h3 class="section-title">Vista previa</h3>
        <label for="preview_output_id" style="font-weight:700;">Etiqueta para visualizar</label>
        <select id="preview_output_id" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px; margin-top:6px; margin-bottom:10px;">
            <?php if (empty($previewItems)): ?>
                <option value="">No hay etiquetas disponibles</option>
            <?php endif; ?>
            <?php foreach ($previewItems as $row): ?>
                <option value="<?= (int)($row['output_id'] ?? 0) ?>">
                    #<?= (int)($row['output_id'] ?? 0) ?> - <?= htmlspecialchars((string)($row['orden_codigo'] ?? 'S/ORDEN')) ?> - <?= htmlspecialchars((string)($row['producto'] ?? '')) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($previewDefaultId > 0): ?>
            <iframe id="preview-frame" class="preview-frame" src="index.php?action=generarEtiquetaSellado&id=<?= $previewDefaultId ?>" title="Vista previa"></iframe>
        <?php else: ?>
            <div class="preview-frame" style="display:flex; align-items:center; justify-content:center; color:#5b6f88;">No hay etiquetas para mostrar vista previa.</div>
        <?php endif; ?>
    </div>
</div>
</div>

<script>
(function () {
    const form = document.getElementById('sellado-editor-form');
    const btnPreview = document.getElementById('btn-preview');
    const frame = document.getElementById('preview-frame');
    const selector = document.getElementById('preview_output_id');

    if (!form || !btnPreview || !frame || !selector) return;

    function makeUrl() {
        const id = String(selector.value || '').trim();
        if (!id) return '';

        const params = new URLSearchParams();
        params.set('action', 'generarEtiquetaSellado');
        params.set('id', id);
        params.set('preview', '1');

        ['width_cm', 'height_cm', 'title', 'subtitle'].forEach((key) => {
            const val = form.querySelector('#' + key)?.value || '';
            if (val !== '') params.set(key, val);
        });

        Array.from(form.querySelectorAll('input[name="fields[]"]:checked')).forEach((input) => {
            params.append('fields[]', input.value);
        });

        return 'index.php?' + params.toString();
    }

    btnPreview.addEventListener('click', function () {
        const url = makeUrl();
        if (url) frame.src = url;
    });

    selector.addEventListener('change', function () {
        const url = makeUrl();
        if (url) frame.src = url;
    });
})();
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
