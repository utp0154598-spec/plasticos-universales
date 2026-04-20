<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1280px; margin: 2rem auto; padding: 0 1rem;">

<style>
    .costal-create-shell {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.8fr);
        gap: 1.2rem;
        align-items: start;
    }

    .costal-create-card,
    .costal-create-aside {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(18, 52, 86, 0.08);
        border: 1px solid #e4ebf2;
        overflow: hidden;
    }

    .costal-create-hero {
        background: linear-gradient(135deg, #1866A2 0%, #1f8f84 100%);
        color: #fff;
        padding: 1.4rem 1.5rem;
    }

    .costal-create-hero h1 {
        margin: 0 0 0.35rem;
        font-size: 1.65rem;
        font-weight: 800;
    }

    .costal-create-hero p {
        margin: 0;
        opacity: 0.95;
        line-height: 1.45;
    }

    .costal-create-body {
        padding: 1.4rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .form-grid .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .form-group label {
        font-weight: 700;
        color: #243447;
        font-size: 0.92rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid #cfd9e3;
        border-radius: 12px;
        padding: 0.9rem 1rem;
        font-size: 0.98rem;
        background: #fff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2c5f8d;
        box-shadow: 0 0 0 4px rgba(44, 95, 141, 0.12);
    }

    .form-group input[readonly] {
        background: #f5f7fa;
        color: #51606f;
    }

    .form-group small {
        color: #6b7280;
        line-height: 1.4;
    }

    .costal-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 1.25rem;
    }

    .costal-actions .btn {
        padding: 0.95rem 1.2rem;
        border-radius: 12px;
        font-weight: 700;
        min-width: 180px;
        justify-content: center;
    }

    .costal-help {
        padding: 1.2rem;
    }

    .costal-help h3 {
        margin: 0 0 0.8rem;
        color: #1866A2;
        font-size: 1.05rem;
    }

    .costal-help-list {
        margin: 0;
        padding-left: 1.15rem;
        color: #5a6e80;
        line-height: 1.55;
    }

    .costal-help-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.7rem;
        border-radius: 999px;
        background: #e8f4fc;
        color: #1b4b73;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    @media (max-width: 980px) {
        .costal-create-shell {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        main { padding: 0 0.75rem; }
        .form-grid {
            grid-template-columns: 1fr;
        }
        .costal-actions .btn {
            width: 100%;
            min-width: 0;
        }
    }
</style>

<div class="costal-create-shell">
    <section class="costal-create-card">
        <div class="costal-create-hero">
            <h1>📦 Gestión de Materia Prima (Costales)</h1>
            <p>Registra un nuevo costal con proveedor, material, peso inicial y ubicación de forma clara y visible.</p>
        </div>

        <div class="costal-create-body">
            <form method="POST" action="index.php?action=guardarCostal">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Serial *</label>
                        <input type="text" name="serial" value="<?= htmlspecialchars($serial_sugerido ?? '') ?>" readonly>
                        <small>Serial generado automáticamente.</small>
                    </div>

                    <div class="form-group">
                        <label>Proveedor *</label>
                        <select name="supplier_id" required>
                            <option value="">-- Seleccionar Proveedor --</option>
                            <?php foreach ($proveedores as $p): ?>
                                <option value="<?= $p['supplier_id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= htmlspecialchars($p['codigo']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Lote del Proveedor</label>
                        <input type="text" name="lote_proveedor" placeholder="Ej: LOTE-A-2024-001">
                    </div>

                    <div class="form-group full">
                        <label>Tipo de Material *</label>
                        <input type="text" name="tipo_material" list="tipos-material-list" placeholder="Ej: BAJA, LINEAL, RECICLADO" required style="text-transform: uppercase;">
                        <datalist id="tipos-material-list">
                            <?php foreach (($tiposMateriales ?? ['BAJA','LINEAL','ALTA','ADITIVO']) as $tipo): ?>
                                <option value="<?= htmlspecialchars($tipo) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                        <small>Puedes seleccionar uno existente o escribir uno nuevo.</small>
                    </div>

                    <div class="form-group full">
                        <label>Descripci&oacute;n *</label>
                        <input type="text" name="descripcion" required placeholder="Ej: Resina HDPE transparente">
                    </div>

                    <div class="form-group">
                        <label>Peso Inicial (kg) *</label>
                        <input type="number" step="0.01" name="peso_inicial" required placeholder="25.00">
                    </div>

                    <div class="form-group">
                        <label>Fecha de Recepci&oacute;n *</label>
                        <input type="date" name="fecha_recepcion" required value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="form-group">
                        <label>Fecha de Vencimiento</label>
                        <input type="date" name="fecha_vencimiento">
                    </div>

                    <div class="form-group">
                        <label>Ubicaci&oacute;n en Almac&eacute;n</label>
                        <input type="text" name="ubicacion" placeholder="Ej: RACK-A-01">
                    </div>

                    <div class="form-group full">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="4" placeholder="Notas adicionales del costal, proveedor o ubicación."></textarea>
                    </div>
                </div>

                <div class="costal-actions">
                    <button type="submit" class="btn">💾 Guardar Costal</button>
                    <a href="index.php?action=listarCostales" class="btn btn-secondary">← Cancelar</a>
                </div>
            </form>
        </div>
    </section>

    <aside class="costal-create-aside">
        <div class="costal-help">
            <span class="costal-help-badge">🧭 Alta rápida</span>
            <h3>Recomendaciones</h3>
            <ul class="costal-help-list">
                <li>Verifica que el proveedor exista antes de guardar.</li>
                <li>Usa un tipo de material consistente para que el stock quede agrupado.</li>
                <li>La ubicación ayuda a encontrar el costal en almacén sin abrir otros módulos.</li>
                <li>La fecha de vencimiento es opcional, pero útil para control de inventario.</li>
            </ul>
        </div>
    </aside>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
