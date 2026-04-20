<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 980px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
    .label-editor-shell {
        background: linear-gradient(135deg, #eef5ff 0%, #f7fbff 55%, #ffffff 100%);
        border: 1px solid #d9e6f7;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 12px 32px rgba(30, 64, 110, 0.08);
    }

    .label-editor-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 16px;
        align-items: start;
    }

    .label-editor-card {
        background: #fff;
        border: 1px solid #d9e6f7;
        border-radius: 12px;
        padding: 16px;
    }

    .section-title {
        margin: 0 0 10px;
        font-size: 15px;
        color: #1a3a5c;
    }

    .label-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 10px;
    }

    .label-check {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid #e4ecf8;
        background: #fbfdff;
        font-size: 14px;
    }

    .preview-box {
        border: 1px dashed #a7bfdc;
        border-radius: 12px;
        padding: 10px;
        background: #f5f9ff;
    }

    .preview-frame {
        width: 100%;
        height: 560px;
        border: 1px solid #d0deef;
        border-radius: 10px;
        background: #fff;
    }

    .toolbar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .btn-preview {
        background: #1f6bb3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 14px;
        font-weight: 700;
        cursor: pointer;
    }

    @media (max-width: 980px) {
        .label-editor-grid {
            grid-template-columns: 1fr;
        }

        .preview-frame {
            height: 460px;
        }
    }
</style>

<div class="page-header">
    <h1>⚙️ Editor de Etiqueta de Costal</h1>
    <p>Configura campos, activa modo reventa con siglas y visualiza la etiqueta antes de imprimir.</p>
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
    $previewCostales = is_array($previewCostales ?? null) ? $previewCostales : [];
    $has = function ($key) use ($fields) {
        return in_array($key, $fields, true);
    };
    $fieldDefinitions = is_array($fieldDefinitions ?? null) ? $fieldDefinitions : [];
    $useSupplierAcronym = !empty($labelConfig['use_supplier_acronym']);
    $supplierAcronym = (string)($labelConfig['supplier_acronym'] ?? '');
    $previewDefaultId = !empty($previewCostales) ? (int)$previewCostales[0]['bag_id'] : 0;
?>

<div class="label-editor-shell">
<div class="label-editor-grid">
    <form id="label-editor-form" method="POST" action="index.php?action=guardarEditorEtiquetaCostal" class="label-editor-card">
        <h3 class="section-title">1) Medidas de etiqueta</h3>
        <div class="label-grid" style="margin-bottom:14px;">
            <div>
                <label for="width_cm" style="font-weight:700;">Ancho (cm)</label>
                <input id="width_cm" name="width_cm" type="number" step="0.1" min="4" max="30" value="<?= htmlspecialchars((string)($labelConfig['width_cm'] ?? 10)) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
            <div>
                <label for="height_cm" style="font-weight:700;">Alto (cm)</label>
                <input id="height_cm" name="height_cm" type="number" step="0.1" min="4" max="30" value="<?= htmlspecialchars((string)($labelConfig['height_cm'] ?? 15)) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
            <div>
                <label for="title" style="font-weight:700;">Título</label>
                <input id="title" name="title" type="text" maxlength="60" value="<?= htmlspecialchars((string)($labelConfig['title'] ?? 'ETIQUETA MASTER')) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
            <div>
                <label for="subtitle" style="font-weight:700;">Subtítulo</label>
                <input id="subtitle" name="subtitle" type="text" maxlength="80" value="<?= htmlspecialchars((string)($labelConfig['subtitle'] ?? 'MATERIA PRIMA - COSTAL')) ?>" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
            </div>
        </div>

        <h3 class="section-title">2) Privacidad para reventa</h3>
        <div style="display:grid; gap:10px; margin-bottom:14px;">
            <label class="label-check" style="cursor:pointer;">
                <input id="use_supplier_acronym" type="checkbox" name="use_supplier_acronym" value="1" <?= $useSupplierAcronym ? 'checked' : '' ?>>
                Mostrar proveedor con siglas en lugar de nombre completo
            </label>
            <div>
                <label for="supplier_acronym" style="font-weight:700;">Siglas fijas (opcional)</label>
                <input id="supplier_acronym" name="supplier_acronym" type="text" maxlength="20" value="<?= htmlspecialchars($supplierAcronym) ?>" placeholder="Ejemplo: CTE o CL-A" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px;">
                <small style="color:#516b8b;">Si dejas este campo vacio, se generan siglas automaticas del proveedor.</small>
            </div>
        </div>

        <h3 class="section-title">3) Campos visibles en etiqueta</h3>
        <div class="label-grid" style="margin-bottom:16px;">
            <?php foreach ($fieldDefinitions as $key => $meta): ?>
                <label class="label-check" style="cursor:pointer;">
                    <input type="checkbox" name="fields[]" value="<?= htmlspecialchars((string)$key) ?>" <?= $has($key) ? 'checked' : '' ?>>
                    <?= htmlspecialchars((string)($meta['label'] ?? $key)) ?>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="toolbar">
            <button type="submit" class="btn btn-success">💾 Guardar configuración</button>
            <button type="button" id="btn-preview" class="btn-preview">👁 Visualizar</button>
            <a href="index.php?action=listarCostales" class="btn btn-secondary">← Volver a costales</a>
        </div>
    </form>

    <div class="label-editor-card">
        <h3 class="section-title">Vista previa</h3>
        <div class="preview-box">
            <label for="preview_bag_id" style="font-weight:700;">Costal para visualizacion</label>
            <select id="preview_bag_id" style="width:100%; padding:10px; border:1px solid #d2dfef; border-radius:8px; margin-top:6px; margin-bottom:10px;">
                <?php if (empty($previewCostales)): ?>
                    <option value="">No hay costales disponibles</option>
                <?php endif; ?>
                <?php foreach ($previewCostales as $bag): ?>
                    <option value="<?= (int)($bag['bag_id'] ?? 0) ?>">
                        <?= htmlspecialchars((string)($bag['serial'] ?? 'S/N')) ?> - <?= htmlspecialchars((string)($bag['tipo_material'] ?? '-')) ?> (<?= number_format((float)($bag['peso_disponible'] ?? 0), 1) ?> kg)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($previewDefaultId > 0): ?>
                <iframe
                    id="preview-frame"
                    class="preview-frame"
                    src="index.php?action=etiquetaMasterCostal&id=<?= $previewDefaultId ?>"
                    title="Vista previa de etiqueta"
                ></iframe>
            <?php else: ?>
                <div class="preview-frame" style="display:flex; align-items:center; justify-content:center; color:#5b6f88;">
                    No hay costales para mostrar una vista previa.
                </div>
            <?php endif; ?>
        </div>
        <div style="margin-top:10px; color:#516b8b; font-size:13px;">
            La visualizacion usa el costal seleccionado y aplica los valores actuales del editor, aun sin guardar.
        </div>
    </div>
</div>

<div class="card" style="padding:14px; margin-top:12px; background:#f8fbff; border-left:4px solid #2c5f8d;">
    Esta configuracion solo muestra campos existentes en base de datos y se aplica en la Etiqueta Master.
</div>

</div>

<script>
    (function () {
        const form = document.getElementById('label-editor-form');
        const btnPreview = document.getElementById('btn-preview');
        const previewFrame = document.getElementById('preview-frame');
        const previewBagId = document.getElementById('preview_bag_id');

        if (!form || !btnPreview || !previewFrame || !previewBagId) {
            return;
        }

        function buildPreviewUrl() {
            const bagId = String(previewBagId.value || '').trim();
            if (!bagId) {
                return '';
            }

            const params = new URLSearchParams();
            params.set('action', 'etiquetaMasterCostal');
            params.set('id', bagId);
            params.set('preview', '1');

            const width = form.querySelector('#width_cm')?.value;
            const height = form.querySelector('#height_cm')?.value;
            if (width) params.set('width_cm', width);
            if (height) params.set('height_cm', height);
            const title = form.querySelector('#title')?.value;
            const subtitle = form.querySelector('#subtitle')?.value;
            if (title) params.set('title', title);
            if (subtitle) params.set('subtitle', subtitle);

            const checkedFields = Array.from(form.querySelectorAll('input[name="fields[]"]:checked'));
            checkedFields.forEach((input) => {
                params.append('fields[]', input.value);
            });

            const useAcronym = form.querySelector('#use_supplier_acronym')?.checked ? '1' : '0';
            const supplierAcronym = form.querySelector('#supplier_acronym')?.value || '';
            params.set('use_supplier_acronym', useAcronym);
            params.set('supplier_acronym', supplierAcronym);

            return 'index.php?' + params.toString();
        }

        btnPreview.addEventListener('click', function () {
            const url = buildPreviewUrl();
            if (url) {
                previewFrame.src = url;
            }
        });

        previewBagId.addEventListener('change', function () {
            const url = buildPreviewUrl();
            if (url) {
                previewFrame.src = url;
            }
        });
    })();
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
