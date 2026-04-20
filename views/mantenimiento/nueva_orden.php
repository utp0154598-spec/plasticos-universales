<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php
// Cargar máquinas desde la tabla machines si el controlador no las pasó
if (empty($maquinas)) {
    try {
        require_once __DIR__ . '/../../app/models/MachineModel.php';
        $maquinas = (new MachineModel())->getAll() ?: [];
    } catch (Throwable $e) { $maquinas = []; }
}
$solicitanteActual = trim((string)($_SESSION['user_name'] ?? ''));
if ($solicitanteActual === '') {
    $nombre = trim((string)($_SESSION['user_nombre'] ?? ''));
    $apellido = trim((string)($_SESSION['user_apellido'] ?? ''));
    $solicitanteActual = trim($nombre . ' ' . $apellido);
}
if ($solicitanteActual === '') $solicitanteActual = 'Admin General';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Órdenes | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">

    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --text-dark: #1A202C;
            --text-muted: #718096;
            --radius-premium: 24px;
            --shadow-soft: 0 10px 25px rgba(0, 0, 0, 0.03);
            --shadow-hover: 0 20px 40px rgba(0, 208, 148, 0.1);
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; color: var(--text-dark); }

        .dashboard-container { max-width: 1400px; margin: 0 auto; padding: 2rem 1.2rem; display: flex; flex-direction: column; gap: 2rem; }

        /* CABECERA */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .header-info h2 { font-weight: 800; font-size: 2rem; letter-spacing: -1px; margin: 0; }
        .header-info p { color: var(--text-muted); margin-top: 0.3rem; font-weight: 500; }

        /* BOTONES PILL */
        .btn-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: none;
            cursor: pointer;
        }

        .btn-mint { background: var(--mint); color: white; box-shadow: 0 8px 20px rgba(0, 208, 148, 0.2); }
        .btn-mint:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0, 208, 148, 0.3); }
        
        .btn-white { background: white; color: var(--text-muted); border: 1px solid #edf2f7; box-shadow: var(--shadow-soft); }
        .btn-white:hover { color: var(--mint); transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.05); }

        /* FILTROS PREMIUM */
        .filter-panel {
            background: white;
            border-radius: var(--radius-premium);
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .filter-group label {
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.6rem;
            display: block;
        }

        .custom-input {
            width: 100%;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            border: 1px solid #edf2f7;
            background: #F8FAFB;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .custom-input:focus {
            outline: none;
            border-color: var(--mint);
            background: white;
            box-shadow: 0 0 0 4px var(--mint-soft);
        }

        /* TABLA DE ÓRDENES */
        .table-wrapper {
            background: white;
            border-radius: var(--radius-premium);
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; }
        th {
            background: #F8FAFB;
            padding: 1.2rem 1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #F1F5F9;
        }

        td { padding: 1.2rem 1rem; border-bottom: 1px solid #F1F5F9; font-size: 0.95rem; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: var(--mint-soft); }

        /* BADGES */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-block;
        }

        .badge-alta { background: #FEF2F2; color: #EF4444; }
        .badge-media { background: #FFFBEB; color: #F59E0B; }
        .badge-baja { background: #F0FFF9; color: #00D094; }
        .status-asignado { background: #EFF6FF; color: #3B82F6; }
        .status-cerrado { background: #F1F5F9; color: #475569; }

        /* MODALES PREMIUM */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(26, 32, 44, 0.4);
            backdrop-filter: blur(8px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .modal-content {
            background: white;
            border-radius: 32px;
            width: 100%;
            max-width: 750px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            animation: modalIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-header {
            padding: 2.5rem 2.5rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 { font-size: 1.5rem; font-weight: 800; margin: 0; letter-spacing: -0.5px; }
        
        .modal-body { padding: 1.5rem 2.5rem 2.5rem; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }

        /* CIERRE TÉCNICO ESPECÍFICO */
        .material-card {
            background: #F8FAFB;
            border: 1px solid #edf2f7;
            border-radius: 16px;
            padding: 1rem 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
            transition: all 0.2s;
        }

        .file-upload-zone {
            border: 2px dashed #edf2f7;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #F8FAFB;
        }

        .file-upload-zone:hover { border-color: var(--mint); background: var(--mint-soft); }

        .search-wrapper { position: relative; }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        .search-input { padding-left: 45px !important; }

        .premium-results-dropdown {
            background: white;
            border-radius: 12px;
            position: absolute;
            width: 100%;
            z-index: 100;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin-top: 5px;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #edf2f7;
        }

        .premium-search-item { padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #F1F5F9; }
        .premium-search-item:hover { background: var(--mint-soft); }

    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<main class="dashboard-container">
    
    <div class="dashboard-header">
        <div class="header-info">
            <a href="index.php?controller=Mantenimiento" class="btn-pill btn-white" style="margin-bottom: 1rem;">
                <i data-lucide="arrow-left" style="width: 18px;"></i> Regresar
            </a>
            <div style="display: inline-block; background: var(--mint-soft); color: var(--mint); padding: 0.3rem 1rem; border-radius: 50px; font-weight: 800; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">
                Control de Actividades
            </div>
            <h2>Mantenimiento Correctivo</h2>
            <p>Monitoreo y resolución de incidencias técnicas</p>
        </div>
        <div style="display:flex; gap:1rem;">
            <a href="index.php?controller=Mantenimiento&action=equipos" class="btn-pill btn-white">
                <i data-lucide="factory" style="width: 18px;"></i> Catálogo Equipos
            </a>
            <button onclick="openModal()" class="btn-pill btn-mint">
                <i data-lucide="plus-circle" style="width: 18px;"></i> Nueva Solicitud
            </button>
        </div>
    </div>

    <!-- FILTROS -->
    <form class="filter-panel" id="filter-form">
        <div class="filter-group">
            <label>Equipo / Folio</label>
            <div class="search-wrapper">
                <i data-lucide="search" class="search-icon" style="width: 18px;"></i>
                <input type="text" class="custom-input search-input" id="filter-equipo" placeholder="Buscar incidencia..." onkeyup="applyFilters()">
            </div>
        </div>
        <div class="filter-group">
            <label>Estado</label>
            <select class="custom-input" id="filter-estado" onchange="applyFilters()">
                <option value="">-- Todos los estados --</option>
                <option value="Pendiente">⏳ Pendiente</option>
                <option value="Asignado">🔧 Asignado</option>
                <option value="Cerrado">✅ Cerrado</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Prioridad</label>
            <select class="custom-input" id="filter-prioridad" onchange="applyFilters()">
                <option value="">-- Todas las prioridades --</option>
                <option value="Alta">🔴 Alta</option>
                <option value="Media">🟡 Media</option>
                <option value="Baja">🟢 Baja</option>
            </select>
        </div>
        <div class="filter-group" style="display: flex; align-items: flex-end;">
            <button type="button" onclick="resetFilters()" class="btn-pill btn-white" style="width: 100%; justify-content: center; height: 50px;">
                <i data-lucide="rotate-ccw" style="width: 18px;"></i> Limpiar
            </button>
        </div>
    </form>

    <!-- TABLA -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem;">Folio</th>
                    <th>Equipo</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th style="text-align:center;">Prioridad</th>
                    <th>Fecha</th>
                    <th style="text-align:center;">Estado</th>
                    <th style="text-align:center; padding-right: 2rem;">Acciones</th>
                </tr>
            </thead>
            <tbody id="orders-body">
                <tr id="no-results-row" style="display:none;"><td colspan="8" style="text-align:center; padding:5rem; color:var(--text-muted); font-weight: 600;">No se encontraron resultados que coincidan.</td></tr>
                <?php foreach ($ordenes as $o): ?>
                    <?php 
                        $oJson = htmlspecialchars(json_encode($o), ENT_QUOTES, 'UTF-8'); 
                        $prioClass = 'badge-' . strtolower($o['prioridad']);
                        $estClass = 'status-' . strtolower($o['estado']);
                    ?>
                    <tr>
                        <td style="padding-left: 2rem; font-weight:800; color:var(--mint);"><?php echo $o['folio']; ?></td>
                        <td><a href="index.php?controller=Mantenimiento&action=detalle_equipo&equipo=<?php echo urlencode($o['equipo']); ?>" style="color: var(--text-dark); font-weight: 700; text-decoration:none;"><?php echo $o['equipo']; ?></a></td>
                        <td><span style="background:#F1F5F9; padding:0.3rem 0.6rem; border-radius:8px; font-size:0.75rem; font-weight:700; color:#475569;"><?php echo $o['tipo_mantenimiento']; ?></span></td>
                        <td style="color:var(--text-muted); font-weight: 500; font-size: 0.85rem;"><?php echo mb_strimwidth($o['descripcion'], 0, 40, "..."); ?></td>
                        <td style="text-align:center;"><span class="badge <?php echo $prioClass; ?>"><?php echo $o['prioridad']; ?></span></td>
                        <td style="color:var(--text-muted); font-weight: 600; font-size: 0.8rem;"><?php echo date('d/m/Y', strtotime($o['fecha'])); ?></td>
                        <td style="text-align:center;"><span class="badge <?php echo $estClass; ?>"><?php echo $o['estado']; ?></span></td>
                        <td style="text-align:center; padding-right: 2rem;">
                            <div style="display:flex; gap:10px; justify-content:center;">
                                <button onclick='openViewModal(<?php echo $oJson; ?>)' title="Ver Detalles" style="background:var(--mint-soft); color:var(--mint); border:none; padding:8px; border-radius:10px; cursor:pointer; display:flex;">
                                    <i data-lucide="eye" style="width: 18px;"></i>
                                </button>
                                <?php if ($o['estado'] !== 'Cerrado'): ?>
                                    <button onclick='openCloseModal(<?php echo $o["id"]; ?>, "<?php echo $o["folio"]; ?>", "<?php echo $o["equipo"]; ?>")' title="Cierre Técnico" style="background:var(--text-dark); color:white; border:none; padding:8px; border-radius:10px; cursor:pointer; display:flex;">
                                        <i data-lucide="wrench" style="width: 18px;"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- MODAL VER DETALLES -->
<div id="viewOrderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Detalles de la Orden <span id="view-folio" style="color:var(--mint)"></span></h3>
            <button onclick="document.getElementById('viewOrderModal').style.display='none'" style="background:none; border:none; cursor:pointer;"><i data-lucide="x" style="color:var(--text-muted)"></i></button>
        </div>
        <div class="modal-body">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; background: var(--mint-soft); padding: 1.5rem; border-radius: 20px;">
                <div>
                    <span style="font-size: 0.7rem; font-weight: 800; color: var(--mint); text-transform: uppercase; letter-spacing: 1px; display: block;">Equipo Reportado</span>
                    <strong id="view-equipo-txt" style="font-size: 1.5rem; letter-spacing: -0.5px;"></strong>
                </div>
                <span id="view-estado-badge" class="badge"></span>
            </div>

            <div class="form-row">
                <div><label style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Fecha Reporte</label><div id="view-fecha" style="font-weight:700; margin-top:0.3rem;"></div></div>
                <div><label style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Prioridad</label><div id="view-prioridad" style="font-weight:700; margin-top:0.3rem;"></div></div>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Sintomatología / Descripción</label>
                <p id="view-descripcion" style="margin-top:0.6rem; line-height:1.6; color:var(--text-dark); background:#F8FAFB; padding:1.2rem; border-radius:16px; border:1px solid #edf2f7;"></p>
            </div>

            <!-- Detalle Cierre -->
            <div id="view-closure-info" style="display: none; border-top: 2px dashed #edf2f7; padding-top: 2rem;">
                <h4 style="margin: 0 0 1.5rem 0; font-weight: 800; color: var(--text-dark); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="check-circle" style="color:var(--mint); width:20px;"></i> Informe de Cierre Técnico
                </h4>
                <div class="form-row">
                    <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted);">Diagnóstico</label><p id="view-diagnostico" style="background:#FFFBEB; padding:1rem; border-radius:12px; margin-top:0.4rem; font-size:0.9rem;"></p></div>
                    <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted);">Solución</label><p id="view-solucion" style="background:#F0FFF4; padding:1rem; border-radius:12px; margin-top:0.4rem; font-size:0.9rem;"></p></div>
                </div>
                <div class="form-row">
                    <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted);">Técnico Asignado</label><strong id="view-tecnico" style="display:block; margin-top:0.4rem;"></strong></div>
                    <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted);">Refacciones Utilizadas</label><p id="view-materiales" style="background:#F1F5F9; padding:1rem; border-radius:12px; margin-top:0.4rem; font-family:monospace; font-size:0.85rem;"></p></div>
                </div>
                <div id="view-img-container" style="margin-top:1.5rem;">
                    <label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); display:block; margin-bottom:0.8rem;">Evidencia del Servicio</label>
                    <img id="view-img" src="" style="width:100%; border-radius:24px; border:1px solid #edf2f7; display:none;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL NUEVA ORDEN -->
<div id="createOrderModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Nueva Solicitud de Reporte</h3>
            <button onclick="closeModal()" style="background:none; border:none; cursor:pointer;"><i data-lucide="x" style="color:var(--text-muted)"></i></button>
        </div>
        <form id="create-order-form" class="modal-body">
            <div class="form-row">
                <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Fecha Sistema</label><input type="text" id="crear-fecha" name="fecha" class="custom-input" style="color:var(--text-muted); border:none;" readonly></div>
                <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Hora Reporte</label><input type="text" id="crear-hora" name="hora" class="custom-input" style="color:var(--text-muted); border:none;" readonly></div>
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Equipo afectado</label>
                <select name="equipo" class="custom-input" required>
                    <option value="">-- Seleccionar equipo --</option>
                    <?php foreach($maquinas as $m): ?><option value="<?php echo $m['nombre']; ?>"><?php echo $m['nombre']; ?></option><?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Descripción de la falla</label>
                <textarea name="descripcion" class="custom-input" rows="4" style="resize:none;" placeholder="Escribe aquí los síntomas o el problema detectado..." required></textarea>
            </div>
            <div class="form-row">
                <div>
                    <label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Tipo de servicio</label>
                    <select name="tipo_mantenimiento" class="custom-input">
                        <option value="Correctivo">Correctivo</option>
                        <option value="Mejora">Mejora</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Nivel de Prioridad</label>
                    <select name="prioridad" class="custom-input">
                        <option value="Media">Media</option>
                        <option value="Alta">Alta</option>
                        <option value="Baja">Baja</option>
                    </select>
                </div>
            </div>
            <input type="hidden" name="solicitante" value="<?php echo $solicitanteActual; ?>">
            <div style="margin-top:2rem;">
                <button type="submit" class="btn-pill btn-mint" style="width:100%; justify-content:center;">Enviar Solicitud al Departamento</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CIERRE TÉCNICO -->
<div id="closeOrderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Cierre Técnico #<span id="close-folio-txt" style="color:var(--mint)"></span></h3>
            <button onclick="document.getElementById('closeOrderModal').style.display='none'" style="background:none; border:none; cursor:pointer;"><i data-lucide="x" style="color:var(--text-muted)"></i></button>
        </div>
        <form id="close-form" class="modal-body" enctype="multipart/form-data">
            <input type="hidden" id="close-id" name="id">
            <input type="hidden" id="close-folio-input" name="folio">
            <input type="hidden" id="materiales-json-input" name="materiales_json" value="[]">
            
            <div class="form-row">
                <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Diagnóstico de Falla</label><textarea name="diagnostico" class="custom-input" rows="4" style="resize:none;" placeholder="¿Cuál fue el origen del problema?" required></textarea></div>
                <div><label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Solución Aplicada</label><textarea name="solucion" class="custom-input" rows="4" style="resize:none;" placeholder="Detalla los trabajos realizados..." required></textarea></div>
            </div>

            <div style="position:relative; margin-bottom:1.5rem;">
                <label style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; display:block; margin-bottom:0.8rem;">Refacciones y Consumibles Utilizados</label>
                <div style="display:flex; gap:10px; margin-bottom:1rem;">
                    <div class="search-wrapper" style="flex:1;">
                        <i data-lucide="search" class="search-icon" style="width:16px;"></i>
                        <input type="text" id="mat-search" class="custom-input search-input" placeholder="Buscar por nombre o código..." onkeyup="searchWarehouseProducts(this.value)">
                    </div>
                    <button type="button" onclick="searchWarehouseProducts('')" class="btn-pill btn-white" style="padding:0 1.5rem; border-radius:12px;">Catálogo</button>
                </div>
                <div id="material-results" class="premium-results-dropdown"><div id="material-results-body"></div></div>
            </div>

            <div id="selected-materials-list" style="background:#F8FAFB; padding:1.2rem; border-radius:20px; min-height:60px; border:1px solid #edf2f7; margin-bottom:1.5rem;">
                <p style="text-align:center; color:var(--text-muted); font-size:0.85rem; font-weight:500;">No se han añadido materiales para esta orden.</p>
            </div>

            <div class="form-row" style="align-items: flex-end;">
                <div><label style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Técnico Responsable</label><input type="text" id="close-tecnico" name="tecnico" class="custom-input" style="color:var(--text-muted); background:#F8FAFB;" readonly></div>
                <div>
                    <label style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; display:block; margin-bottom:0.8rem;">Evidencia Fotográfica</label>
                    <label for="foto_cierre" class="file-upload-zone" style="display:flex; align-items:center; justify-content:center; gap:10px; font-weight:700; color:var(--text-muted); font-size:0.85rem;">
                        <i data-lucide="camera" style="color:var(--mint); width:20px;"></i> <span id="file-name-display">Subir archivo</span>
                    </label>
                    <input type="file" id="foto_cierre" name="foto_cierre" accept="image/*" style="display:none;" onchange="previewFile(this)">
                </div>
            </div>

            <div style="margin-top:2.5rem; pt:1.5rem; border-top:1px solid #edf2f7;">
                <button type="submit" class="btn-pill btn-mint" style="width:100%; justify-content:center; height:55px;">Cerrar Orden y Actualizar Inventario</button>
            </div>
        </form>
    </div>
</div>

<script>
    /* --- LÓGICA DE MATERIALES --- */
    window.selectedMaterials = [];

    function previewFile(input) { 
        document.getElementById('file-name-display').innerText = input.files[0] ? "✅ " + input.files[0].name : "Subir archivo"; 
    }

    function searchWarehouseProducts(query) {
        const body = document.getElementById('material-results-body');
        const dropdown = document.getElementById('material-results');
        fetch('index.php?controller=Almacen&action=apiObtenerProductos').then(r => r.json()).then(prods => {
            let filtered = query ? prods.filter(p => p.nombre.toLowerCase().includes(query.toLowerCase()) || (p.codigo && p.codigo.toLowerCase().includes(query.toLowerCase()))) : prods.slice(0, 10);
            body.innerHTML = filtered.map(p => {
                const nombreEsc = p.nombre.replace(/'/g,"\\'");
                return `
                <div class="premium-search-item" onclick="selectMaterial(${p.id_producto}, '${nombreEsc}', ${p.stock_actual})">
                    <strong style="color:var(--text-dark); display:block;">${p.nombre}</strong>
                    <small style="color:var(--text-muted);">Stock: <b style="color:${p.stock_actual>0? 'var(--mint)' : '#EF4444'}">${p.stock_actual}</b> | Categoría: ${p.categoria}</small>
                </div>`;
            }).join('');
            dropdown.style.display = 'block';
        });
    }

    function selectMaterial(id, nombre, stock) {
        if(stock <= 0) return alert('No hay existencias de este material.');
        const idx = window.selectedMaterials.findIndex(m => m.id === id);
        if(idx !== -1) {
            if(window.selectedMaterials[idx].cantidad < stock) window.selectedMaterials[idx].cantidad++;
        } else {
            window.selectedMaterials.push({ id, nombre, stock, cantidad: 1 });
        }
        document.getElementById('material-results').style.display = 'none';
        document.getElementById('mat-search').value = '';
        renderMaterials();
    }

    function renderMaterials() {
        const box = document.getElementById('selected-materials-list');
        if(!box) return;
        box.innerHTML = window.selectedMaterials.length ? window.selectedMaterials.map((m, i) => `
            <div class="material-card">
                <div>
                    <div style="font-weight:800; color:var(--text-dark); font-size:0.9rem;">${m.nombre}</div>
                    <div style="font-size:0.7rem; color:var(--text-muted); font-weight:600;">DISPONIBLE: ${m.stock}</div>
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <span style="font-size:0.65rem; font-weight:800; color:var(--text-muted);">CANT:</span>
                    <input type="number" value="${m.cantidad}" min="1" max="${m.stock}" class="qty-input" style="width:50px; padding:6px; border-radius:10px; border:1px solid #edf2f7; text-align:center; font-weight:800; font-family:'Inter';" onchange="updateQty(${i}, this.value)">
                    <button type="button" onclick="removeMaterial(${i})" style="color:#EF4444; background:none; border:none; cursor:pointer; font-size:0.9rem; padding:5px;"><i data-lucide="trash-2" style="width:18px;"></i></button>
                </div>
            </div>`).join('') : '<p style="text-align:center;color:var(--text-muted); font-size:0.85rem; font-weight:500;">No se han añadido materiales para esta orden.</p>';
        document.getElementById('materiales-json-input').value = JSON.stringify(window.selectedMaterials);
        lucide.createIcons();
    }

    function updateQty(i, v) { 
        let n = parseInt(v); 
        if(isNaN(n) || n < 1) n = 1;
        window.selectedMaterials[i].cantidad = (n > window.selectedMaterials[i].stock) ? window.selectedMaterials[i].stock : n; 
        renderMaterials();
    }
    function removeMaterial(i) { window.selectedMaterials.splice(i, 1); renderMaterials(); }

    /* --- GESTIÓN DE MODALES --- */
    function openModal() {
        const d = new Date();
        document.getElementById('crear-fecha').value = d.toISOString().split('T')[0];
        document.getElementById('crear-hora').value = d.toLocaleTimeString('es-MX', {hour12:false, hour:'2-digit', minute:'2-digit'});
        document.getElementById('createOrderModal').style.display = 'flex';
    }
    function closeModal() { document.getElementById('createOrderModal').style.display = 'none'; }

    function openViewModal(o) {
        document.getElementById('view-folio').innerText = '#' + (o.folio || '');
        document.getElementById('view-equipo-txt').innerText = o.equipo || '';
        document.getElementById('view-descripcion').innerText = o.descripcion || '';
        document.getElementById('view-fecha').innerText = o.fecha ? o.fecha.split('-').reverse().join('/') : '';
        document.getElementById('view-prioridad').innerText = o.prioridad || '';
        
        const badge = document.getElementById('view-estado-badge');
        badge.innerText = o.estado || 'Pendiente';
        badge.className = 'badge status-' + (o.estado || 'pendiente').toLowerCase();

        const closure = document.getElementById('view-closure-info');
        if(o.estado === 'Cerrado') {
            closure.style.display = 'block';
            document.getElementById('view-diagnostico').innerText = o.diagnostico || 'Información no disponible';
            document.getElementById('view-solucion').innerText = o.solucion || 'Información no disponible';
            document.getElementById('view-tecnico').innerText = o.tecnico_cierre || 'N/A';
            document.getElementById('view-materiales').innerText = o.materiales_usados || 'Ninguno registrado';
            const img = document.getElementById('view-img');
            if(o.foto_cierre && o.foto_cierre.trim() !== '') {
                img.src = o.foto_cierre;
                img.style.display = 'block';
            } else {
                img.style.display = 'none';
            }
        } else {
            closure.style.display = 'none';
        }
        document.getElementById('viewOrderModal').style.display = 'flex';
    }

    function openCloseModal(id, folio, equipo) {
        document.getElementById('close-form').reset();
        document.getElementById('close-id').value = id;
        document.getElementById('close-folio-input').value = folio;
        document.getElementById('close-folio-txt').innerText = folio;
        document.getElementById('close-tecnico').value = "<?php echo $solicitanteActual; ?>";
        document.getElementById('file-name-display').innerText = "Subir archivo";
        window.selectedMaterials = []; 
        renderMaterials();
        document.getElementById('closeOrderModal').style.display = 'flex';
    }

    /* --- FILTROS --- */
    function applyFilters() {
        const q = document.getElementById('filter-equipo').value.toLowerCase();
        const s = document.getElementById('filter-estado').value.toLowerCase();
        const p = document.getElementById('filter-prioridad').value.toLowerCase();
        let visible = 0;
        document.querySelectorAll('#orders-body tr:not(#no-results-row)').forEach(row => {
            const rowFolio = row.children[0].innerText.toLowerCase();
            const rowEq = row.children[1].innerText.toLowerCase();
            const rowS = row.children[6].innerText.toLowerCase();
            const rowP = row.children[4].innerText.toLowerCase();
            const match = (rowEq.includes(q) || rowFolio.includes(q)) && rowS.includes(s) && rowP.includes(p);
            row.style.display = match ? '' : 'none';
            if(match) visible++;
        });
        document.getElementById('no-results-row').style.display = visible === 0 ? '' : 'none';
    }
    function resetFilters() { document.getElementById('filter-form').reset(); applyFilters(); }

    /* --- ENVÍOS --- */
    document.getElementById('close-form').onsubmit = function(e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerText = "⏳ Procesando Cierre...";

        fetch('index.php?controller=Mantenimiento&action=apiCerrarOrden', { method: 'POST', body: new FormData(this) })
        .then(r => r.json()).then(data => { 
            if(data.success) location.reload(); 
            else { 
                alert(data.error); 
                submitBtn.disabled = false;
                submitBtn.innerText = "Cerrar Orden y Actualizar Inventario";
            } 
        })
        .catch(err => {
            alert("Error de servidor.");
            submitBtn.disabled = false;
            submitBtn.innerText = "Cerrar Orden y Actualizar Inventario";
        });
    };

    document.getElementById('create-order-form').onsubmit = function(e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        
        fetch('index.php?controller=Mantenimiento&action=apiGuardarOrden', { method: 'POST', body: new FormData(this) })
        .then(r => r.json()).then(d => { 
            if(d.success) location.reload(); 
            else { 
                alert(d.error); 
                submitBtn.disabled = false;
            } 
        });
    };

    window.onclick = e => { if(e.target.classList.contains('modal')) e.target.style.display = 'none'; };
    
    // Init icons
    lucide.createIcons();
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>