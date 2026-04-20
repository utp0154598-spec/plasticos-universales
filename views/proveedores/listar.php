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
<script src="https://unpkg.com/lucide@latest"></script>

<main class="proveedores-main">

<div class="proveedores-header">
    <div class="proveedores-header-info">
        <h1>Gestión de Proveedores</h1>
        <p>Administra datos de abastecimiento y acceso rápido a costales por proveedor.</p>
    </div>
    <div class="proveedores-header-actions">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/ventas" class="proveedores-return-btn" aria-label="Regresar a planeacion">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Regresar
        </a>
    </div>
</div>

<div class="proveedores-toolbar">
    <span class="proveedores-count"><strong id="proveedoresCount"><?= (int) count($proveedores) ?></strong> proveedores registrados</span>
    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=crearProveedor" class="proveedores-create-btn"><i data-lucide="plus"></i> Crear nuevo proveedor</a>
</div>

<?php if (empty($proveedores)): ?>
    <div class="card proveedores-empty">
        <div style="display:flex;justify-content:center;margin-bottom:1rem;"><i data-lucide="folder-open" style="width:50px;height:50px;color:#00D094;"></i></div>
        <h3>No hay proveedores registrados</h3>
        <p><a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=crearProveedor" class="proveedores-empty-link">Crear primer proveedor -></a></p>
    </div>
<?php else: ?>
    <div class="card proveedores-card">
        <div class="proveedores-filters">
            <div class="proveedores-filter-group">
                <i data-lucide="search" style="color:#718096;width:18px;"></i>
                <label for="proveedorSearch">Buscar proveedor</label>
                <input id="proveedorSearch" type="text" placeholder="Nombre, contacto, email, teléfono o dirección">
            </div>
            <div class="proveedores-filter-group">
                <label for="proveedorField">Filtrar por</label>
                <select id="proveedorField">
                    <option value="all">Todos los campos</option>
                    <option value="name">Nombre</option>
                    <option value="contact">Contacto</option>
                    <option value="email">Email</option>
                    <option value="phone">Teléfono</option>
                </select>
            </div>
            <button id="clearProveedorFilters" type="button" class="proveedores-clear-btn">Limpiar filtros</button>
        </div>

        <div id="proveedoresNoResults" class="proveedores-no-results">No se encontraron proveedores con el filtro actual.</div>

        <div class="proveedores-table-wrap">
            <table class="proveedores-table" id="proveedoresTable">
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>Contacto</th>
                        <th>Teléfono / Email</th>
                        <th>Dirección</th>
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proveedores as $p): ?>
                        <?php $proveedorId = (int)($p['supplier_id'] ?? $p['id'] ?? 0); ?>
                        <tr>
                            <td>
                                <div class="proveedor-nombre"><?= htmlspecialchars($p['nombre'] ?? 'N/A') ?></div>
                                <?php if (!empty($p['codigo_proveedor'])): ?>
                                    <div class="proveedor-codigo">Código: <?= htmlspecialchars($p['codigo_proveedor']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($p['contacto'] ?? '-') ?></div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($p['telefono'] ?? '-') ?></div>
                                <div class="proveedor-email"><?= htmlspecialchars($p['email'] ?? '-') ?></div>
                            </td>
                            <td class="direccion-cell"><?= htmlspecialchars($p['direccion'] ?? '-') ?></td>
                            <td>
                                <span class="proveedor-status <?= !empty($p['activo']) ? 'activo' : 'inactivo' ?>">
                                    <?= !empty($p['activo']) ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <div class="proveedores-actions">
                                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarCostales&proveedor=<?= $proveedorId ?>" class="btn btn-info" title="Ver costales" aria-label="Ver costales">
                                        <i data-lucide="package-search" style="width:18px;"></i>
                                    </a>
                                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=editarProveedor&id=<?= $proveedorId ?>" class="btn btn-outline" title="Editar proveedor" aria-label="Editar proveedor">
                                        <i data-lucide="edit-3" style="width:18px;"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (function () {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }

            const table = document.getElementById('proveedoresTable');
            const searchInput = document.getElementById('proveedorSearch');
            const fieldSelect = document.getElementById('proveedorField');
            const clearButton = document.getElementById('clearProveedorFilters');
            const noResults = document.getElementById('proveedoresNoResults');
            const countNode = document.getElementById('proveedoresCount');

            if (!table || !searchInput || !fieldSelect || !clearButton || !noResults || !countNode) {
                return;
            }

            const rows = Array.from(table.querySelectorAll('tbody tr'));

            function getValues(row) {
                const cells = row.querySelectorAll('td');
                return {
                    name: (cells[0]?.innerText || '').toLowerCase(),
                    contact: (cells[1]?.innerText || '').toLowerCase(),
                    phone: (cells[2]?.innerText || '').toLowerCase(),
                    email: (cells[2]?.innerText || '').toLowerCase(),
                    address: (cells[3]?.innerText || '').toLowerCase()
                };
            }

            function filterRows() {
                const query = searchInput.value.trim().toLowerCase();
                const mode = fieldSelect.value;
                let visibleCount = 0;

                rows.forEach((row) => {
                    const values = getValues(row);
                    const haystack = [values.name, values.contact, values.phone, values.address].join(' ');
                    let isVisible = true;

                    if (query.length > 0) {
                        if (mode === 'all') {
                            isVisible = haystack.includes(query);
                        } else {
                            isVisible = (values[mode] || '').includes(query);
                        }
                    }

                    row.style.display = isVisible ? '' : 'none';
                    if (isVisible) {
                        visibleCount += 1;
                    }
                });

                countNode.textContent = String(visibleCount);
                noResults.classList.toggle('visible', visibleCount === 0);
            }

            searchInput.addEventListener('input', filterRows);
            fieldSelect.addEventListener('change', filterRows);
            clearButton.addEventListener('click', () => {
                searchInput.value = '';
                fieldSelect.value = 'all';
                filterRows();
                searchInput.focus();
            });
        })();
    </script>
<?php endif; ?>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
