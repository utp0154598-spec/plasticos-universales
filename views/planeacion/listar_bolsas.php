<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
    .catalogo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .catalogo-card {
        background: linear-gradient(135deg, #2c5f8d 0%, #1e4976 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        text-align: center;
        cursor: pointer;
        position: relative;
        border: 3px solid transparent;
    }

    .catalogo-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }

    .catalogo-card.active {
        background: linear-gradient(135deg, #27AE60 0%, #229954 100%);
        border-color: #1E8449;
        transform: scale(1.03);
        box-shadow: 0 8px 24px rgba(39, 174, 96, 0.5);
    }

    .catalogo-card.active::after {
        content: '✓';
        position: absolute;
        top: 12px;
        right: 12px;
        background: white;
        color: #27AE60;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
        line-height: 32px;
        text-align: center;
    }

    .catalogo-emoji {
        font-size: 3rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .catalogo-tipo {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 0.75rem;
    }

    .catalogo-count {
        background: rgba(255, 255, 255, 0.25);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .search-box {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .search-box:focus {
        outline: none;
        border-color: #2c5f8d;
        box-shadow: 0 0 0 3px rgba(44, 95, 141, 0.1);
    }

    .tabla-wrapper {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        overflow-x: auto;
        margin-bottom: 2rem;
    }

    .tabla-wrapper table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    .tabla-wrapper thead {
        background: #2c5f8d;
        color: white;
    }

    .tabla-wrapper th {
        padding: 16px 14px;
        text-align: left;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tabla-wrapper td {
        padding: 14px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }

    .tabla-wrapper tbody tr {
        transition: background 0.2s;
    }

    .tabla-wrapper tbody tr:hover {
        background: #f8f9ff;
    }

    .tabla-wrapper tbody tr:last-child td {
        border-bottom: none;
    }

    .action-btn {
        padding: 8px 10px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        width: 38px;
        height: 38px;
        min-width: 38px;
        border: 1px solid transparent;
    }

    .action-btn-edit {
        background: #E8F4FC;
        color: #3498DB;
        border-color: #3498DB;
    }

    .action-btn-edit:hover {
        background: #D4E6F1;
        transform: translateY(-2px);
    }

    .action-btn-delete {
        background: #FDEDEC;
        color: #E74C3C;
        border-color: #E74C3C;
    }

    .action-btn-delete:hover {
        background: #FADBD8;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        main { padding: 0 1rem; }
        .catalogo-grid { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
    }
</style>

<a href="index.php?action=planeacion" class="btn btn-secondary" style="margin-bottom: 1rem;">← Volver a planeación</a>

<div class="page-header">
    <h1>🎨 Catálogo de Bolsas</h1>
    <p>Gestión de códigos de bolsas y tipos de productos</p>
</div>

<?php
$tipoLabels = [
    'SENCILLA' => ['label' => 'Sencilla', 'emoji' => '📄'],
    'FUENTE' => ['label' => 'Fuelle', 'emoji' => '🔦'],
    'ROLLO_PUNTEADO' => ['label' => 'Rollo punteado', 'emoji' => '📌'],
    'TUBULAR' => ['label' => 'Tubular', 'emoji' => '🔲'],
    'LAMINA' => ['label' => 'Lamina', 'emoji' => '📰']
];
$tipoCounts = array_fill_keys(array_keys($tipoLabels), 0);
foreach ($bag_codes as $b) {
    $tipo = $b['tipo_bolsa'] ?? '';
    if (isset($tipoCounts[$tipo])) {
        $tipoCounts[$tipo]++;
    }
}
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="margin: 0;">📊 Distribución por Tipo de Bolsa</h3>
            <p style="margin: 0.5rem 0 0 0; color: #666; font-size: 0.9rem;">Click en una tarjeta para filtrar</p>
        </div>
        <button class="btn btn-secondary" onclick="resetearFiltro()" style="display: none;" id="btnResetFilter">🔄 Mostrar Todos</button>
    </div>

    <div class="catalogo-grid">
        <?php foreach ($tipoLabels as $tipoKey => $tipoInfo): ?>
            <div class="catalogo-card" onclick="filtrarPorTipo('<?= $tipoKey ?>', '<?= htmlspecialchars($tipoInfo['label']) ?>')" data-tipo="<?= $tipoKey ?>">
                <span class="catalogo-emoji"><?= $tipoInfo['emoji'] ?></span>
                <div class="catalogo-tipo"><?= htmlspecialchars($tipoInfo['label']) ?></div>
                <div class="catalogo-count"><?= $tipoCounts[$tipoKey] ?> código(s)</div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
        <h3 id="titulo-tabla" style="margin: 0;">📋 Todos los Códigos de Bolsa</h3>
        <a href="index.php?action=crearBagCode" class="btn btn-primary">➕ Nuevo código</a>
    </div>

    <div style="margin-bottom: 1.5rem;">
        <input type="text" id="searchInput" class="search-box" placeholder="🔍 Buscar por código, tipo o descripción..." onkeyup="filtrarTabla()">
    </div>

    <?php if (empty($bag_codes)): ?>
        <div class="alert alert-info">No hay códigos de bolsa registrados</div>
    <?php else: ?>
        <div class="tabla-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Medida</th>
                        <th>Ancho</th>
                        <th>Calibre</th>
                        <th>Espesor</th>
                        <th>Aditivos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bag_codes as $b): ?>
                        <tr data-tipo-bolsa="<?= htmlspecialchars($b['tipo_bolsa'] ?? '') ?>">
                            <td><strong><?= htmlspecialchars($b['codigo'] ?? '') ?></strong></td>
                            <td>
                                <?php 
                                $t = $b['tipo_bolsa'] ?? ''; 
                                if (isset($tipoLabels[$t])) { 
                                    echo '<span style="white-space: nowrap;">' . htmlspecialchars($tipoLabels[$t]['emoji'] . ' ' . $tipoLabels[$t]['label']) . '</span>'; 
                                } else { 
                                    echo '<span style="color: #999;">Sin tipo</span>'; 
                                } 
                                ?>
                            </td>
                            <td><?= htmlspecialchars($b['descripcion'] ?? '') ?></td>
                            <td><?= htmlspecialchars($b['medida'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($b['ancho'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($b['calibre'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($b['espesor'] ?? '-') ?></td>
                            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($b['aditivos'] ?? '') ?>">
                                <?= htmlspecialchars($b['aditivos'] ?? '-') ?>
                            </td>
                            <td>
                                <?php $bagCodeId = htmlspecialchars($b['bag_code_id'] ?? ''); ?>
                                <div style="display: flex; gap: 6px;">
                                    <a href="index.php?action=editarBagCode&id=<?= $bagCodeId ?>" class="action-btn action-btn-edit" title="Editar" aria-label="Editar código de bolsa">
                                        <span aria-hidden="true">✏</span>
                                    </a>
                                    <a href="index.php?action=eliminarBagCode&id=<?= $bagCodeId ?>" class="action-btn action-btn-delete" onclick="return confirm('¿Está seguro que desea eliminar este código de bolsa?');" title="Eliminar" aria-label="Eliminar código de bolsa">
                                        <span aria-hidden="true">🗑</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</main>

<script>
let tipoFiltroActual = null;

function filtrarTabla() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const table = document.querySelector('table tbody');
    if (!table) return;
    
    const rows = table.getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const codigo = row.cells[0].textContent || row.cells[0].innerText;
        const tipo = row.cells[1].textContent || row.cells[1].innerText;
        const descripcion = row.cells[2].textContent || row.cells[2].innerText;
        
        const textoCompleto = codigo + ' ' + tipo + ' ' + descripcion;
        
        // Aplicar filtro de búsqueda
        const coincideBusqueda = textoCompleto.toUpperCase().indexOf(filter) > -1;
        
        // Aplicar filtro de tipo si existe
        const tipoBolsa = row.getAttribute('data-tipo-bolsa');
        const coincideTipo = !tipoFiltroActual || tipoBolsa === tipoFiltroActual;
        
        // Mostrar solo si coincide con ambos filtros
        if (coincideBusqueda && coincideTipo) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}

function filtrarPorTipo(tipo, nombreTipo) {
    // Si ya estaba seleccionado este tipo, deseleccionar (mostrar todos)
    if (tipoFiltroActual === tipo) {
        resetearFiltro();
        return;
    }
    
    tipoFiltroActual = tipo;
    
    // Actualizar UI de las cards
    const cards = document.querySelectorAll('.catalogo-card');
    cards.forEach(card => {
        if (card.getAttribute('data-tipo') === tipo) {
            card.classList.add('active');
        } else {
            card.classList.remove('active');
        }
    });
    
    // Mostrar botón de resetear
    document.getElementById('btnResetFilter').style.display = 'inline-block';
    
    // Actualizar título de la tabla
    const titulo = document.getElementById('titulo-tabla');
    if (titulo) {
        titulo.innerHTML = `📋 Códigos de Bolsa: <span style="color: #2c5f8d;">${nombreTipo}</span>`;
    }
    
    // Aplicar filtro
    filtrarTabla();
}

function resetearFiltro() {
    tipoFiltroActual = null;
    
    // Quitar selección de todas las cards
    const cards = document.querySelectorAll('.catalogo-card');
    cards.forEach(card => card.classList.remove('active'));
    
    // Ocultar botón de resetear
    document.getElementById('btnResetFilter').style.display = 'none';
    
    // Restaurar título original
    const titulo = document.getElementById('titulo-tabla');
    if (titulo) {
        titulo.innerHTML = '📋 Todos los Códigos de Bolsa';
    }
    
    // Limpiar búsqueda y mostrar todos
    document.getElementById('searchInput').value = '';
    filtrarTabla();
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>