<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantenimiento Preventivo | Plásticos Universales</title>
    <link rel="stylesheet" href="public/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        /* BTN VOLVER STANDARD */
        .back-container {
            padding: 0.5rem 0;
            margin-bottom: 1rem;
        }

        .btn-back-custom {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #546e7a;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background-color: #f5f5f5;
            border: 1px solid #cfd8dc;
            transition: all 0.2s ease;
        }

        .btn-back-custom:hover {
            background-color: #eceff1;
            color: #37474f;
            transform: translateX(-3px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* TABS DE NAVEGACIÓN */
        .nav-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 0px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .nav-tabs::-webkit-scrollbar {
            display: none;
        }

        .nav-tab {
            padding: 0.8rem 1.2rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-bottom: none;
            border-radius: 8px 8px 0 0;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            font-size: 0.9rem;
        }

        .nav-tab.active {
            background: white;
            color: #1976d2;
            border-top: 3px solid #1976d2;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.05);
        }

        .nav-tab:hover:not(.active) {
            background: #f0f0f0;
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.3s;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* ESTILOS DE PANELES (EXISTENTE) */
        .grid-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 1rem;
        }

        @media (max-width: 900px) {
            .grid-layout {
                grid-template-columns: 1fr;
            }
        }

        .panel-box {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid #ddd;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .panel-title {
            padding: 1rem;
            font-weight: bold;
            font-size: 1.1rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bg-yellow {
            background: linear-gradient(135deg, #fbc02d, #f57f17);
        }

        .bg-green {
            background: linear-gradient(135deg, #43a047, #2e7d32);
        }

        .list-container {
            flex: 1;
            overflow-y: auto;
            max-height: 400px;
            padding: 1rem;
            background: #f9f9f9;
        }

        .task-item {
            background: white;
            padding: 1.25rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            gap: 1rem;
        }

        @media (max-width: 600px) {
            .task-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .task-item .btn-action {
                width: 100%;
                text-align: center;
            }
        }

        .task-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        .task-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
        }

        .task-item.pendiente::before {
            background: #f59e0b;
        }

        .task-item.realizado::before {
            background: #10b981;
        }

        .task-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .task-info strong {
            display: block;
            color: #1e293b;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .task-date {
            font-size: 0.825rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .task-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            width: fit-content;
        }

        .badge-realizado {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #dcfce7;
        }

        /* SEMÁFORO DE URGENCIA */
        .badge-overdue {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
            animation: pulse-red 2s infinite;
        }

        .badge-today {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fef3c7;
        }

        .badge-upcoming {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #dbeafe;
        }

        @keyframes pulse-red {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }

        /* CHECKLIST ESTILOS */
        .checklist-table th {
            background: #f1f8ff;
            color: #1565c0;
            padding: 1rem;
            text-align: left;
        }

        .checklist-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .badge-freq {
            background: #e0f2f1;
            color: #00695c;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .btn-action {
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            color: white;
            font-weight: bold;
        }

        .btn-do {
            background: #1976d2;
        }

        .btn-edit {
            background: #ff9800;
        }

        .btn-del {
            background: #ef5350;
        }

        /* MODALES PREMIUM */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            padding: 0;
            border-radius: 20px;
            width: 95%;
            max-width: 800px;
            max-height: 90vh;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            overflow-y: auto;
            animation: modalSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: none !important;
        }

        /* Scrollbar Personalizado Premium */
        .modal-content::-webkit-scrollbar {
            width: 8px;
        }

        .modal-content::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 0 20px 20px 0;
        }

        .modal-content::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
            border: 2px solid #f1f5f9;
        }

        .modal-content::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        @keyframes modalSlideUp {
            from {
                transform: translateY(30px) scale(0.95);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .modal-header-premium {
            background: linear-gradient(135deg, #1866a2 0%, #135589 100%) !important;
            color: white !important;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid #7fbc41;
        }

        .modal-header-premium h3 {
            margin: 0;
            color: white !important;
            font-size: 1.4rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-close-premium {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-close-premium:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        /* DASHBOARD / FILTER SYNC WITH CORRECTIVE */
        .dashboard-header-alt {
            background: linear-gradient(90deg, #0d47a1 0%, #1565c0 50%, #2e7d32 100%);
            color: white;
            padding: 1.2rem 2rem;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
        }

        @media (max-width: 600px) {
            .dashboard-header-alt {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
                padding: 1rem 1.5rem;
            }
        }

        .dashboard-title-alt {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: right;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        /* FILTER PANEL STYLES SYNC */
        .filter-panel {
            background: #e3f2fd;
            border: 1px solid #90caf9;
            border-radius: 0 0 8px 8px;
            padding: 1.5rem 2rem;
            margin-top: -1px;
            /* Para que encaje con el header si se usa pegado */
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            align-items: end;
        }

        @media (max-width: 900px) {
            .filter-panel {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            .filter-panel {
                grid-template-columns: 1fr;
            }
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-label {
            font-size: 0.85rem;
            font-weight: bold;
            color: #1565c0;
            text-transform: none;
            /* Quitamos uppercase para seguir el estilo de ordenes */
            letter-spacing: normal;
        }

        .filter-input {
            padding: 0.6rem 0.8rem;
            border: 1px solid #90caf9;
            border-radius: 8px;
            font-size: 0.9rem;
            background-color: white;
            transition: all 0.2s;
            color: #334155;
            width: 100%;
            box-sizing: border-box;
        }

        .filter-input:focus {
            outline: none;
            border-color: #1976d2;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
        }

        .btn-filter-reset {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-filter-reset:hover {
            background: #e2e8f0;
            color: #1e293b;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-submit-modal {
            background: linear-gradient(90deg, #1866a2, #2e7d32) !important;
            color: white !important;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(24, 102, 162, 0.2);
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
        }

        .btn-submit-modal:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(24, 102, 162, 0.3);
            filter: brightness(1.1);
        }

        .btn-submit-modal:hover {
            background-color: #334155;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* BOTÓN PROGRAMAR ESTILO NUEVA ORDEN */
        .btn-programar {
            background-color: #1b5e20 !important;
            /* Verde Botella del gradiente */
            color: white !important;
            border: 1px solid #2e7d32;
            padding: 0.6rem 1.5rem;
            border-radius: 50px !important;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.9);
            /* Brillo solo en letras */
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-programar:hover {
            background-color: #2e7d32 !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.3);
        }

        /* DISEÑO DE TABLA IGUAL A NUEVA ORDEN */
        .grid-container {
            overflow-x: auto;
            border: 1px solid #cfd8dc;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-radius: 4px;
            margin-top: 1.5rem;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .data-table th {
            background: #f5f5f5;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #e0e0e0;
            color: #455a64;
            font-weight: bold;
            white-space: nowrap;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            color: #333;
            vertical-align: middle;
        }

        .data-table tr:hover {
            background-color: #f1f8e9;
            /* Verde muy claro de hover de nueva_orden */
        }

        /* TABLA CATÁLOGO */
        .checklist-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .checklist-table th {
            background: #f1f8ff !important;
            color: #1565c0 !important;
            padding: 1.25rem 1rem !important;
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 800;
            border-bottom: 2px solid #90caf9 !important;
            border-right: 1px solid #d1e9ff;
        }

        .checklist-table th:last-child {
            border-right: none;
        }

        .checklist-table td {
            border-right: 1px solid #f0f7ff;
        }

        .checklist-table td:last-child {
            border-right: none;
        }

        /* Responsive table wrapper */
        .responsive-table-container {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .checklist-table {
            min-width: 600px;
        }

        @media (max-width: 768px) {
            .modal-content {
                width: 98%;
                margin: 0 1%;
            }

            #modal-detalle .modal-body>div:first-child {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            #detalle-img-container {
                flex: 0 0 100% !important;
                margin-bottom: 1rem;
            }

            #detalle-notas {
                text-align: center;
            }
        }

        /* MATERIAL LIST STYLES */
        .materials-container {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            background: #f8fafc;
            min-height: 80px;
            margin-top: 0.5rem;
        }

        .material-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background: white;
            margin-bottom: 0.5rem;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: all 0.2s;
        }

        .material-item:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .search-results-wrapper {
            position: relative;
            z-index: 1001;
        }

        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            max-height: 250px;
            overflow-y: auto;
            z-index: 2000;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            display: none;
            margin-top: 4px;
        }

        .search-item {
            padding: 0.8rem 1.25rem;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.2s;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .search-item:hover {
            background: #f1f5f9;
        }

        .search-item-info {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 500;
        }
    </style>
</head>
<?php include __DIR__ . '/../layout/header.php'; ?>	
<body>
    <main>
        <div class="back-container" style="max-width: 1400px; margin: 0 auto;">
            <a href="index.php?controller=Mantenimiento" class="btn-back-custom">⬅ Volver al Menú</a>
        </div>

        <div id="message-container" style="max-width: 900px; margin: 0 auto 1rem auto;"></div>

        <div style="max-width: 1400px; margin: 0 auto;">

            <!-- TABS DE NAVEGACIÓN -->
            <div class="nav-tabs">
                <div class="nav-tab active" onclick="switchTab('programacion')">📅 Programación</div>
                <div class="nav-tab" onclick="switchTab('checklist')">✅ Catálogo de Tareas Checklist</div>
            </div>

            <!-- 1. TAB PROGRAMACIÓN (Unificada y Rediseñada) -->
            <div id="tab-programacion" class="tab-content active">
                <div class="dashboard-container">
                    <!-- TITULO CON GRADIENTE ESTILO ORDENES -->
                    <div class="dashboard-header-alt" style="border-radius: 8px 8px 0 0;">
                        <h2 class="dashboard-title-alt">📅 Agenda de Mantenimiento Preventivo</h2>
                        <div style="display:flex; gap:0.5rem;">
                            <button type="button" onclick="openScheduleModal()" class="btn-programar">
                                ➕ Programar Preventivo
                            </button>
                        </div>
                    </div>

                    <?php
                    // Combinar arreglos para filtros y lógica global
                    $todos = [];
                    foreach ($pendientes as $p) {
                        $p['status_label'] = 'Pendiente';
                        $todos[] = $p;
                    }
                    foreach ($historial as $h) {
                        $h['status_label'] = 'Completado';
                        $todos[] = $h;
                    }
                    ?>

                    <!-- PANEL DE FILTROS ESTILO ORDENES -->
                    <form class="filter-panel" id="preventivo-filter-form">
                        <div class="filter-group">
                            <label class="filter-label">Equipo / Máquina:</label>
                            <select id="filter-equipo" class="filter-input" onchange="applyFilters()">
                                <option value="">-- Todos --</option>
                                <?php
                                $nombresEquipos = array_unique(array_column($todos, 'equipo'));
                                sort($nombresEquipos);
                                foreach ($nombresEquipos as $ne): ?>
                                    <option value="<?php echo htmlspecialchars(strtolower($ne)); ?>">
                                        <?php echo htmlspecialchars($ne); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Estado:</label>
                            <select id="filter-estado" class="filter-input" onchange="applyFilters()">
                                <option value="">-- Todos los Pendientes --</option>
                                <option value="Pendiente">Pendiente (Agenda)</option>
                                <option value="Completado">Completado (Historial)</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Fecha Desde:</label>
                            <input type="date" id="filter-desde" class="filter-input" onchange="applyFilters()">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Fecha Hasta:</label>
                            <input type="date" id="filter-hasta" class="filter-input" onchange="applyFilters()">
                        </div>

                        <div class="filter-group" style="grid-column: span 3;">
                            <label class="filter-label">Buscar en Tareas / Descripción:</label>
                            <input type="text" id="filter-tareas" class="filter-input"
                                placeholder="Ej: Aceite, Limpieza, Rodamientos..." onkeyup="applyFilters()">
                        </div>

                        <div class="filter-group" style="justify-content: flex-end;">
                            <button type="button" onclick="resetFilters()" class="btn-filter-reset"
                                style="width: 100%; height: 42px;">🔄 Limpiar Filtros</button>
                        </div>
                    </form>

                    <!-- CONTENEDOR DE AGENDA (PRÓXIMOS) -->
                    <div id="agenda-container" style="margin-top: 1.5rem;">
                        <h3
                            style="margin-bottom: 1rem; color: #1e293b; display: flex; align-items: center; gap: 0.5rem; font-size: 1.1rem;">
                            📅 Agenda de Próximos Mantenimientos
                        </h3>
                        <div class="grid-container" style="margin-top: 0;">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th width="80">ID</th>
                                        <th>Equipo / Máquina</th>
                                        <th width="120">Programado</th>
                                        <th width="120" style="text-align:center;">Estado</th>
                                        <th width="150" style="text-align:center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="agenda-table-body">
                                    <!-- PHP renderizado dinámico abajo -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- CONTENEDOR DE HISTORIAL (SOLO VISIBLE SI SE FILTRA) -->
                    <div id="historial-container" style="margin-top: 2rem; display: none;">
                        <h3
                            style="margin-bottom: 1rem; color: #475569; display: flex; align-items: center; gap: 0.5rem; font-size: 1.1rem;">
                            📚 Historial de Mantenimientos Completados
                        </h3>
                        <div class="grid-container" style="margin-top: 0; border-color: #e2e8f0;">
                            <table class="data-table">
                                <thead style="background: #f1f5f9;">
                                    <tr>
                                        <th width="80">ID</th>
                                        <th>Equipo / Máquina</th>
                                        <th width="120">Programado</th>
                                        <th width="150">Fecha Realizado</th>
                                        <th width="120" style="text-align:center;">Estado</th>
                                        <th width="150" style="text-align:center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="historial-table-body">
                                    <!-- PHP renderizado dinámico abajo -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php
                    $pendientesArr = [];
                    $completadosArr = [];
                    foreach ($pendientes as $p) {
                        $p['status_label'] = 'Pendiente';
                        $pendientesArr[] = $p;
                    }
                    foreach ($historial as $h) {
                        $h['status_label'] = 'Completado';
                        $completadosArr[] = $h;
                    }

                    // Render Agenda (Pendientes)
                    ob_start();
                    if (empty($pendientesArr)): ?>
                        <tr class="preventivo-row empty-row" data-estado="Pendiente">
                            <td colspan="5" style="text-align: center; padding: 3rem; color: #94a3b8;">
                                No hay mantenimientos pendientes programados.
                            </td>
                        </tr>
                    <?php else:
                        foreach ($pendientesArr as $item):
                            $fechaProg = !empty($item['fecha_programada']) && $item['fecha_programada'] !== '0000-00-00' ? date('d/m/Y', strtotime($item['fecha_programada'])) : '---';
                            $dataTareas = strtolower($item['tareas_planificadas'] ?? '');
                            $hoy = date('Y-m-d');
                            $badgeClass = 'badge-upcoming';
                            if ($item['fecha_programada'] < $hoy)
                                $badgeClass = 'badge-overdue';
                            else if ($item['fecha_programada'] == $hoy)
                                $badgeClass = 'badge-today';
                            ?>
                            <tr class="preventivo-row"
                                data-equipo="<?php echo htmlspecialchars(strtolower($item['equipo'])); ?>"
                                data-fecha="<?php echo $item['fecha_programada']; ?>" data-estado="Pendiente"
                                data-tareas="<?php echo htmlspecialchars($dataTareas); ?>">
                                <td style="font-weight: bold; color: #94a3b8;">#PV-<?php echo $item['id']; ?></td>
                                <td style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($item['equipo']); ?>
                                </td>
                                <td style="color: #64748b;"><?php echo $fechaProg; ?></td>
                                <td style="text-align: center;">
                                    <span class="badge <?php echo $badgeClass; ?>" style="font-size: 0.75rem;">Pendiente</span>
                                </td>
                                <td style="text-align: center;">
                                    <button
                                        onclick="startExecution(<?php echo $item['id']; ?>, '<?php echo addslashes($item['equipo']); ?>', '<?php echo $fechaProg; ?>')"
                                        class="btn-submit-modal"
                                        style="padding: 0.4rem 1rem; font-size: 0.8rem; min-width: 100px;">
                                        <i class="fas fa-play"></i> Realizar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; endif;
                    $agendaHtml = ob_get_clean();

                    // Render Historial (Completados)
                    ob_start();
                    if (empty($completadosArr)): ?>
                        <tr class="preventivo-row empty-row" data-estado="Completado">
                            <td colspan="6" style="text-align: center; padding: 3rem; color: #94a3b8;">
                                No hay registros de mantenimiento históricos.
                            </td>
                        </tr>
                    <?php else:
                        foreach ($completadosArr as $item):
                            $fechaProg = !empty($item['fecha_programada']) && $item['fecha_programada'] !== '0000-00-00' ? date('d/m/Y', strtotime($item['fecha_programada'])) : '---';
                            $fechaEjec = !empty($item['fecha_ejecucion']) ? date('d/m/Y H:i', strtotime($item['fecha_ejecucion'])) : '---';
                            $json = json_decode($item['tareas_json'] ?? '[]', true);
                            $names = isset($json['checklist']) ? array_column($json['checklist'], 'nombre') : [];
                            $dataTareas = strtolower(implode(" ", $names));
                            ?>
                            <tr class="preventivo-row"
                                data-equipo="<?php echo htmlspecialchars(strtolower($item['equipo'])); ?>"
                                data-fecha="<?php echo date('Y-m-d', strtotime($item['fecha_ejecucion'])); ?>"
                                data-estado="Completado" data-tareas="<?php echo htmlspecialchars($dataTareas); ?>">
                                <td style="font-weight: bold; color: #94a3b8;">#PV-<?php echo $item['id']; ?></td>
                                <td style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($item['equipo']); ?>
                                </td>
                                <td style="color: #64748b;"><?php echo $fechaProg; ?></td>
                                <td style="color: #64748b;"><?php echo $fechaEjec; ?></td>
                                <td style="text-align: center;">
                                    <span class="badge badge-realizado" style="font-size: 0.75rem;">Completado</span>
                                </td>
                                <td style="text-align: center;">
                                    <button
                                        onclick='viewDetail(<?php echo $item['id']; ?>, "<?php echo addslashes($item['equipo']); ?>", "<?php echo $fechaEjec; ?>", <?php echo htmlspecialchars(json_encode($item['tareas_json'] ?? '{}'), ENT_QUOTES, 'UTF-8'); ?>)'
                                        style="border:none; background:#f1f5f9; color:#475569; border-radius:6px; padding:0.4rem 0.8rem; cursor:pointer; font-size:0.8rem; border:1px solid #e2e8f0; font-weight: 700;">
                                        👁 Ver Detalle
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; endif;
                    $historialHtml = ob_get_clean();
                    ?>

                    <script>
                        // Inyectar el HTML generado por PHP en los cuerpos de tabla correspondientes
                        document.addEventListener('DOMContentLoaded', function () {
                            const agendaHtml = <?php echo json_encode(str_replace(["\r", "\n"], '', $agendaHtml)); ?>;
                            const historialHtml = <?php echo json_encode(str_replace(["\r", "\n"], '', $historialHtml)); ?>;

                            document.getElementById('agenda-table-body').innerHTML = agendaHtml;
                            document.getElementById('historial-table-body').innerHTML = historialHtml;

                            // Aplicar filtros iniciales para configurar visibilidad
                            applyFilters();
                        });
                    </script>
                    <!-- MODAL REALIZAR MANTENIMIENTO -->
                    <div id="modal-realizar" class="modal">
                        <div class="modal-content" style="max-width: 850px;">
                            <div class="modal-header-premium"
                                style="background: linear-gradient(90deg, #1e293b 0%, #334155 100%) !important;">
                                <h3
                                    style="color: white !important; display: flex; align-items: center; gap: 10px; margin: 0;">
                                    <i class="fas fa-check-circle"></i> Ejecutar Mantenimiento
                                </h3>
                                <button type="button" onclick="closeRealizarModal()"
                                    class="btn-close-premium">✕</button>
                            </div>

                            <form id="form-realizar">
                                <div class="modal-body">
                                    <input type="hidden" id="realizar-id" name="id">

                                    <div style="display: flex; gap: 2rem; margin-bottom: 2rem; align-items: center;">
                                        <div style="flex: 0 0 150px; height: 150px; position: relative;">
                                            <input type="file" id="evidencia-input" name="foto_evidencia"
                                                accept="image/*" capture="environment" style="display: none;"
                                                onchange="previewEvidence(this)">
                                            <label for="evidencia-input"
                                                style="cursor: pointer; display: flex; width: 100%; height: 100%; background: #f1f5f9; border-radius: 12px; overflow: hidden; align-items: center; justify-content: center; position: relative; border: 2px dashed #cbd5e1; transition: all 0.2s;">
                                                <img id="realizar-img" src="" alt="Evidencia"
                                                    style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                                <div id="realizar-img-placeholder" style="text-align: center;">
                                                    <span
                                                        style="font-size: 2.5rem; display: block; margin-bottom: 5px;">📸</span>
                                                    <span
                                                        style="font-size: 0.7rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Añadir
                                                        Foto</span>
                                                </div>
                                                <div id="realizar-img-overlay"
                                                    style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(30, 41, 59, 0.8); color: white; font-size: 0.75rem; text-align: center; padding: 6px; display: none;">
                                                    Cambiar Imagen</div>
                                            </label>
                                        </div>

                                        <div style="flex: 1;">
                                            <h2 id="realizar-equipo"
                                                style="margin: 0 0 0.25rem 0; color: #1e293b; font-size: 1.5rem;">Nombre
                                                Máquina</h2>
                                            <p style="color: #64748b; margin: 0; font-size: 0.9rem;">Programado para:
                                                <strong id="realizar-fecha"></strong>
                                            </p>
                                            <div
                                                style="margin-top: 0.75rem; padding: 0.5rem 0.75rem; background: #eff6ff; border-radius: 6px; border-left: 4px solid #3b82f6;">
                                                <p style="font-size: 0.85rem; color: #1d4ed8; margin: 0;">Complete el
                                                    checklist y adjunte evidencia del trabajo realizado.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <thead style="background: #f8fafc;">
                                                <tr>
                                                    <th
                                                        style="padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem; text-transform: uppercase;">
                                                        Tarea / Verificación</th>
                                                    <th
                                                        style="padding: 12px 16px; text-align: center; width: 60px; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem; text-transform: uppercase;">
                                                        SI</th>
                                                    <th
                                                        style="padding: 12px 16px; text-align: center; width: 60px; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem; text-transform: uppercase;">
                                                        NO</th>
                                                    <th
                                                        style="padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem; text-transform: uppercase;">
                                                        Observaciones / Hallazgos</th>
                                                </tr>
                                            </thead>
                                            <tbody id="realizar-checklist-body"><!-- JS Dinámico --></tbody>
                                        </table>
                                    </div>

                                    <!-- MATERIALES / REFACCIONES -->
                                    <div style="margin-bottom: 1.5rem;">
                                        <label
                                            style="font-weight: 700; color: #475569; font-size: 0.85rem; display: block; margin-bottom: 0.5rem; text-transform: uppercase;">
                                            Materiales / Refacciones Usadas:
                                        </label>

                                        <div class="search-results-wrapper"
                                            style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">
                                            <input type="text" id="material-search" class="filter-input"
                                                placeholder="🔍 Buscar por nombre o código en Almacén..."
                                                onkeyup="searchWarehouseProducts(this.value)"
                                                onclick="if(this.value === '') searchWarehouseProducts('')"
                                                style="flex: 1; margin: 0;">
                                            <button type="button" onclick="searchWarehouseProducts('')"
                                                style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; padding: 0.6rem 1rem; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem; white-space: nowrap;">
                                                📂 Ver Catálogo
                                            </button>
                                            <div id="material-results" class="search-results"></div>
                                        </div>

                                        <div id="selected-materials-list" class="materials-container">
                                            <div style="color: #94a3b8; text-align: center; padding: 1rem; font-style: italic; font-size: 0.85rem;"
                                                id="empty-materials-msg">
                                                No se han seleccionado materiales del inventario...
                                            </div>
                                        </div>

                                        <input type="hidden" name="materiales_json" id="materiales-json-input"
                                            value="[]">
                                    </div>

                                    <label
                                        style="font-weight: 700; color: #475569; font-size: 0.85rem; display: block; margin-bottom: 0.5rem; text-transform: uppercase;">Notas
                                        y Observaciones:</label>
                                    <textarea name="notas" class="filter-input" rows="3"
                                        style="width: 100%; box-sizing: border-box;"
                                        placeholder="Describa cualquier hallazgo importante o cambio realizado..."></textarea>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" onclick="closeRealizarModal()"
                                        class="btn-filter-reset">Cancelar</button>
                                    <button type="submit" class="btn-submit-modal">✓ Finalizar Mantenimiento</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- MODAL VER DETALLE HISTÓRICO -->
                    <div id="modal-detalle" class="modal">
                        <div class="modal-content" style="max-width: 800px;">
                            <div class="modal-header-premium"
                                style="background: linear-gradient(90deg, #475569 0%, #64748b 100%) !important;">
                                <h3
                                    style="color: white !important; display: flex; align-items: center; gap: 10px; margin: 0;">
                                    <i class="fas fa-file-alt"></i> Detalle de Mantenimiento Realizado
                                </h3>
                                <button type="button" onclick="closeDetalleModal()" class="btn-close-premium">✕</button>
                            </div>
                            <div class="modal-body">
                                <div
                                    style="display: flex; gap: 2rem; margin-bottom: 2rem; align-items: flex-start; flex-wrap: wrap;">
                                    <div id="detalle-img-container" style="flex: 0 0 250px; display: none;">
                                        <img id="detalle-img" src=""
                                            style="width: 100%; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; object-fit: cover;">
                                    </div>
                                    <div style="flex: 1; min-width: 250px;">
                                        <h2 id="detalle-equipo"
                                            style="margin: 0 0 0.25rem 0; color: #1e293b; font-size: 1.6rem;">Nombre
                                            Máquina</h2>
                                        <p style="color: #64748b; margin-bottom: 1.5rem; font-size: 0.95rem;">Ejecutado
                                            el: <strong id="detalle-fecha" style="color: #0d47a1;"></strong></p>
                                        <div
                                            style="background: #f8fafc; padding: 1rem; border-radius: 8px; border-left: 4px solid #475569;">
                                            <h4
                                                style="margin: 0 0 0.5rem 0; color: #475569; font-size: 0.85rem; text-transform: uppercase; font-weight: 800;">
                                                Observaciones Técnicas:</h4>
                                            <p id="detalle-notas"
                                                style="margin: 0; color: #1e293b; font-size: 0.95rem; line-height: 1.5;">
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <h4
                                    style="margin: 0 0 1rem 0; color: #1e293b; font-size: 1rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    📋 Checklist de Verificación</h4>
                                <div
                                    style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                    <table style="width: 100%; border-collapse: collapse;">
                                        <thead style="background: #f8fafc;">
                                            <tr>
                                                <th
                                                    style="padding: 12px 16px; text-align: left; color: #475569; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">
                                                    Tarea / Actividad</th>
                                                <th
                                                    style="padding: 12px 16px; text-align: center; width: 80px; color: #475569; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">
                                                    Estado</th>
                                                <th
                                                    style="padding: 12px 16px; text-align: left; color: #475569; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">
                                                    Observaciones Técnicas</th>
                                            </tr>
                                        </thead>
                                        <tbody id="detalle-checklist-body"><!-- JS Dinámico --></tbody>
                                    </table>
                                </div>

                                <div id="detalle-materiales-container" style="margin-bottom: 1.5rem; display: none;">
                                    <h4 style="color: #1e293b; margin-bottom: 0.5rem; font-size: 1rem;">🛠️ Materiales
                                        Usados:</h4>
                                    <div id="detalle-materiales-list" class="materials-container"
                                        style="background: #fdfdfd;">
                                        <!-- JS Dinámico -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" onclick="closeDetalleModal()" class="btn-filter-reset">Cerrar
                                    Detalle</button>
                            </div>
                        </div>
                    </div>
                </div> <!-- Cierre de dashboard-container -->
            </div> <!-- Cierre de tab-programacion -->

            <!-- 2. TAB CHECKLIST (NUEVO) -->
            <div id="tab-checklist" class="tab-content">
                <!-- TITULO CON GRADIENTE SINCRONIZADO -->
                <div class="dashboard-header-alt">
                    <h2 class="dashboard-title-alt">📋 Catálogo de Actividades</h2>
                    <div style="display:flex; align-items:center; gap:1rem;">
                        <p style="margin:0; opacity: 0.9; font-size: 0.85rem; color: white;">Define las tareas para
                            los
                            checklists preventivos.</p>
                        <button onclick="openChecklistModal()" class="btn-programar">
                            ➕ Nueva Tarea
                        </button>
                    </div>
                </div>

                <div class="responsive-table-container"
                    style="background: white; border: 1px solid #90caf9; border-top: none; border-radius: 0 0 12px 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <table style="width: 100%; border-collapse: collapse;" class="checklist-table">
                        <thead>
                            <tr style="background: #f1f8ff; border-bottom: 2px solid #90caf9;">
                                <th
                                    style="padding: 1.25rem 1rem; text-align: left; color: #1565c0; font-size: 0.85rem; text-transform: uppercase; font-weight: 800;">
                                    Tarea / Actividad</th>
                                <th
                                    style="padding: 1.25rem 1rem; text-align: left; color: #1565c0; font-size: 0.85rem; text-transform: uppercase; font-weight: 800;">
                                    Área / Máquina</th>
                                <th width="150"
                                    style="padding: 1.25rem 1rem; text-align: center; color: #1565c0; font-size: 0.85rem; text-transform: uppercase; font-weight: 800;">
                                    Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tareasChecklist)): ?>
                                <tr>
                                    <td colspan="3"
                                        style="text-align: center; padding: 4rem 2rem; color: #94a3b8; background: #f8fafc;">
                                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem; opacity: 0.5;">📋</div>
                                        <strong style="color: #475569;">El catálogo está actualmente vacío</strong><br>
                                        <span style="font-size: 0.9rem;">Comience agregando una nueva actividad
                                            preventiva.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tareasChecklist as $t): ?>
                                    <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;"
                                        onmouseover="this.style.background='#f0f9ff'"
                                        onmouseout="this.style.background='white'">
                                        <td style="padding: 1.5rem 1rem;">
                                            <div
                                                style="font-weight: 700; color: #0d47a1; margin-bottom: 0.35rem; font-size: 1rem;">
                                                <?php echo htmlspecialchars($t['titulo']); ?>
                                            </div>
                                            <div style="color: #64748b; font-size: 0.9rem; line-height: 1.5; max-width: 450px;">
                                                <?php echo htmlspecialchars($t['descripcion']); ?>
                                            </div>
                                        </td>
                                        <td style="padding: 1.5rem 1rem;">
                                            <span
                                                style="background: #e0f2f1; color: #00695c; padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; border: 1px solid #b2dfdb;">
                                                🏭 <?php echo htmlspecialchars($t['area_maquina']); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1.5rem 1rem; text-align: center;">
                                            <div style="display: flex; gap: 0.6rem; justify-content: center;">
                                                <button class="btn-edit"
                                                    style="border:none; border-radius: 8px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer; background: #fff3e0; color: #ef6c00; transition: all 0.2s; border: 1px solid #ffe0b2;"
                                                    onclick='openChecklistModal(<?php echo json_encode($t); ?>)'
                                                    title="Editar">✏️</button>
                                                <button class="btn-del"
                                                    style="border:none; border-radius: 8px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer; background: #ffebee; color: #c62828; transition: all 0.2s; border: 1px solid #ffcdd2;"
                                                    onclick="deleteTask(<?php echo $t['id']; ?>)" title="Eliminar">✕</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <div id="schedule-modal" class="modal">
        <div class="modal-content" style="max-width: 650px;">
            <div class="modal-header-premium"
                style="background: linear-gradient(90deg, #0d47a1 0%, #1565c0 100%) !important;">
                <h3 style="color: white !important; display: flex; align-items: center; gap: 10px; margin: 0;">
                    <i class="fas fa-calendar-alt"></i> Programar Mantenimiento
                </h3>
                <button type="button" onclick="document.getElementById('schedule-modal').style.display='none'"
                    class="btn-close-premium">✕</button>
            </div>

            <form id="schedule-form">
                <div class="modal-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="filter-group">
                            <label class="filter-label">Equipo / Máquina</label>
                            <select name="equipo" id="schedule-equipo" class="filter-input" required
                                onchange="loadScheduleTasks()">
                                <option value="">-- Seleccionar --</option>
                                <option value="Extrusora 001">Extrusora 001</option>
                                <option value="Molino 204">Molino 204</option>
                                <option value="Inyectora B">Inyectora B</option>
                                <option value="Inyectora C">Inyectora C</option>
                                <option value="Compresor 01">Compresor 01</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label class="filter-label">Fecha Proyectada</label>
                            <input type="date" name="fecha_programada" class="filter-input" required
                                min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="filter-group" style="margin-bottom: 1.5rem;">
                        <label class="filter-label">Ciclo de Repetición (Días)</label>
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <input type="number" name="frecuencia_dias" id="schedule-frecuencia" class="filter-input"
                                placeholder="Ej: 30" style="flex: 1;" min="1" required>
                            <span style="font-weight: 700; color: #64748b; font-size: 0.8rem;">DÍAS</span>
                        </div>
                        <p id="freq-warning"
                            style="margin: 0.5rem 0 0 0; font-size: 0.75rem; color: #e53935; display: none; font-weight: 600;">
                            ⚠️ Atención: Ha seleccionado tareas con diferentes frecuencias sugeridas.
                        </p>
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.75rem; color: #1565c0; font-weight: 600;">
                            💡 Tip: Para tareas <strong>DIARIAS</strong>, asigne una frecuencia de <strong>1
                                día</strong>.
                        </p>
                    </div>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem;">
                        <label
                            style="font-weight: 700; display: block; margin-bottom: 0.75rem; color: #1e293b; font-size: 0.85rem; text-transform: uppercase;">📝
                            Tareas Sugeridas</label>

                        <div id="schedule-tasks-container"
                            style="max-height: 200px; overflow-y: auto; background: white; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0.5rem;">
                            <div style="color: #94a3b8; text-align: center; padding: 2rem; font-size: 0.9rem;">
                                <span style="display:block; font-size: 1.5rem; margin-bottom: 0.5rem;">🔍</span>
                                Seleccione un equipo para ver tareas vinculadas
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="document.getElementById('schedule-modal').style.display='none'"
                        class="btn-filter-reset">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">✓ Crear Programación</button>
                </div>
            </form>
        </div>
    </div>

    <div id="checklist-modal" class="modal">
        <div class="modal-content" style="max-width: 650px;">
            <div class="modal-header-premium"
                style="background: linear-gradient(90deg, #1e293b 0%, #334155 100%) !important;">
                <h3 id="checklist-modal-title"
                    style="color: white !important; display: flex; align-items: center; gap: 10px; margin: 0;">
                    <i class="fas fa-tasks"></i> Gestión de Tareas
                </h3>
                <button type="button" onclick="document.getElementById('checklist-modal').style.display='none'"
                    class="btn-close-premium">✕</button>
            </div>

            <form id="checklist-form">
                <div class="modal-body">
                    <input type="hidden" id="task-id" name="id">

                    <div class="filter-group" style="margin-bottom: 1rem;">
                        <label class="filter-label">Título de la Tarea</label>
                        <input type="text" id="task-titulo" name="titulo" class="filter-input"
                            placeholder="Ej: Verificar nivel de aceite" required>
                    </div>

                    <div class="filter-group" style="margin-bottom: 1rem;">
                        <label class="filter-label">Descripción / Instrucciones</label>
                        <textarea id="task-desc" name="descripcion" class="filter-input" rows="3"
                            placeholder="Detalles de cómo realizar la tarea..."></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="filter-group">
                            <label class="filter-label">Área / Categoría</label>
                            <select id="task-area" name="area" class="filter-input">
                                <option value="General">General</option>
                                <option value="Inyección">Inyección</option>
                                <option value="Extrusión">Extrusión</option>
                                <option value="Molinos">Molinos</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label class="filter-label">Fecha de Inicio / Referencia</label>
                            <input type="date" name="fecha_inicio" id="task-date" class="filter-input"
                                value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="document.getElementById('checklist-modal').style.display='none'"
                        class="btn-filter-reset" style="margin:0;">Cancelar</button>
                    <button type="submit" class="btn"
                        style="background: #1e293b; margin:0; padding: 0.625rem 1.25rem;">Guardar Tarea</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // LOGICA DE MATERIALES DESDE ALMACÉN
        let selectedMaterials = [];

        function searchWarehouseProducts(query) {
            const resultsDiv = document.getElementById('material-results');
            if (!resultsDiv) return;

            const isBrowsing = query.trim().length === 0;

            fetch('index.php?controller=Almacen&action=apiObtenerProductos')
                .then(res => res.json())
                .then(productos => {
                    let filtered;
                    if (isBrowsing) {
                        filtered = productos.slice(0, 15);
                    } else {
                        filtered = productos.filter(p =>
                            p.nombre.toLowerCase().includes(query.toLowerCase()) ||
                            (p.codigo_qr && p.codigo_qr.toLowerCase().includes(query.toLowerCase()))
                        );
                    }

                    if (filtered.length > 0) {
                        resultsDiv.innerHTML = (isBrowsing ? '<div style="padding: 0.6rem 1rem; background: #f8fafc; font-size: 0.75rem; color: #64748b; font-weight: 700; border-bottom: 1px solid #e2e8f0;">📑 SUGERENCIAS / CATÁLOGO RECIENTE</div>' : '') +
                            filtered.map(p => `
                            <div class="search-item" onclick="selectMaterial(${p.id}, '${p.nombre.replace(/'/g, "\\'")}', ${p.stock_actual})">
                                <div style="font-weight:bold; color: #1565c0;">${p.nombre}</div>
                                <div class="search-item-info">Código: ${p.codigo_qr || 'N/A'} | Stock: <strong style="color: ${p.stock_actual > 0 ? '#2e7d32' : '#c62828'}">${p.stock_actual}</strong></div>
                            </div>
                        `).join('');
                        resultsDiv.style.display = 'block';
                    } else {
                        resultsDiv.innerHTML = '<div style="padding:1rem; color:#999; text-align:center;">No se encontraron productos...</div>';
                        resultsDiv.style.display = 'block';
                    }
                })
                .catch(err => console.error('Error buscando productos:', err));
        }

        function selectMaterial(id, nombre, stock) {
            document.getElementById('material-results').style.display = 'none';
            document.getElementById('material-search').value = '';

            if (stock <= 0) { alert('No hay existencias de este material en el almacén.'); return; }
            if (selectedMaterials.find(m => m.id === id)) { alert('Este material ya está en la lista.'); return; }

            selectedMaterials.push({ id, nombre, stock, cantidad: 1 });
            renderMaterialsList();
        }

        function renderMaterialsList() {
            const listDiv = document.getElementById('selected-materials-list');
            const emptyMsg = document.getElementById('empty-materials-msg');
            const jsonInput = document.getElementById('materiales-json-input');

            if (!listDiv) return;

            const items = listDiv.querySelectorAll('.material-item');
            items.forEach(item => item.remove());

            if (selectedMaterials.length === 0) {
                if (emptyMsg) emptyMsg.style.display = 'block';
                if (jsonInput) jsonInput.value = '[]';
                return;
            }

            if (emptyMsg) emptyMsg.style.display = 'none';
            selectedMaterials.forEach((m, index) => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'material-item';
                itemDiv.innerHTML = `
                    <div style="flex:1;">
                        <strong style="color:#1e293b; font-size:0.9rem;">${m.nombre}</strong>
                        <div style="font-size:0.75rem; color:#64748b;">En almacén: <strong>${m.stock}</strong></div>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="font-size: 0.8rem; color: #64748b;">Cant:</span>
                        <input type="number" value="${m.cantidad}" min="1" max="${m.stock}" 
                            class="filter-input" style="width:70px; padding:0.4rem; text-align: center; margin:0;"
                            onchange="updateMaterialQty(${index}, this.value)">
                        <button type="button" onclick="removeMaterial(${index})" 
                            style="background:none; border:none; color:#ef4444; cursor:pointer; font-size:1.2rem; padding: 0 0.5rem;" 
                            title="Quitar">✕</button>
                    </div>
                `;
                listDiv.appendChild(itemDiv);
            });
            if (jsonInput) jsonInput.value = JSON.stringify(selectedMaterials);
        }

        function updateMaterialQty(index, qty) {
            qty = parseInt(qty);
            if (qty > selectedMaterials[index].stock) { alert('La cantidad excede el stock disponible.'); qty = selectedMaterials[index].stock; }
            if (qty < 1) qty = 1;
            selectedMaterials[index].cantidad = qty;
            const jsonInput = document.getElementById('materiales-json-input');
            if (jsonInput) jsonInput.value = JSON.stringify(selectedMaterials);
        }

        function removeMaterial(index) {
            selectedMaterials.splice(index, 1);
            renderMaterialsList();
        }

        // CERRAR RESULTADOS AL HACER CLIC FUERA
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.search-results-wrapper')) {
                const res = document.getElementById('material-results');
                if (res) res.style.display = 'none';
            }
        });

        const messageContainer = document.getElementById('message-container');

        // TABS LOGIC
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.nav-tab').forEach(el => el.classList.remove('active'));

            const targetTab = document.getElementById('tab-' + tabName);
            if (targetTab) targetTab.classList.add('active');

            // Buscar la pestaña por el texto o el parámetro de la función
            const tabs = document.querySelectorAll('.nav-tab');
            tabs.forEach(tab => {
                if (tab.getAttribute('onclick').includes(`'${tabName}'`)) {
                    tab.classList.add('active');
                }
            });
        }

        // CHECKLIST FUNCTIONS
        function openChecklistModal(task = null) {
            const modal = document.getElementById('checklist-modal');
            const form = document.getElementById('checklist-form');
            const title = document.getElementById('checklist-modal-title');

            form.reset();

            // Default date today
            document.getElementById('task-date').value = new Date().toISOString().split('T')[0];

            if (task) {
                title.innerText = '✏️ Editar Tarea';
                document.getElementById('task-id').value = task.id;
                document.getElementById('task-titulo').value = task.titulo;
                document.getElementById('task-desc').value = task.descripcion;
                document.getElementById('task-area').value = task.area_maquina;

                if (task.fecha_inicio) {
                    document.getElementById('task-date').value = task.fecha_inicio;
                }
            } else {
                title.innerText = '➕ Nueva Tarea de Checklist';
                document.getElementById('task-id').value = '';
            }

            modal.style.display = 'flex';
        }

        document.getElementById('checklist-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('index.php?controller=Mantenimiento&action=apiGuardarTarea', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showMessage('✅ Tarea guardada correctamente', 'success');
                        setTimeout(() => location.reload(), 1000); // Reload to see changes
                    } else {
                        alert('Error: ' + data.error);
                    }
                });
        });

        function deleteTask(id) {
            if (!confirm('¿Seguro que deseas eliminar esta tarea?')) return;

            const formData = new FormData();
            formData.append('id', id);

            fetch('index.php?controller=Mantenimiento&action=apiEliminarTarea', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showMessage('🗑️ Tarea eliminada', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        alert('Error al eliminar');
                    }
                });
        }

        // SCHEDULE LOGIC
        function openScheduleModal() { document.getElementById('schedule-modal').style.display = 'flex'; }

        function loadScheduleTasks() {
            const equipo = document.getElementById('schedule-equipo').value;
            const container = document.getElementById('schedule-tasks-container');
            if (!equipo) {
                container.innerHTML = '<div style="color: #999; text-align: center; padding: 1rem;">Seleccione un equipo primero...</div>';
                return;
            }

            container.innerHTML = '<div style="text-align: center; padding: 1rem;">Cargando tareas del catálogo...</div>';

            fetch(`index.php?controller=Mantenimiento&action=apiObtenerTareasPorEquipo&equipo=${encodeURIComponent(equipo)}`)
                .then(res => res.json())
                .then(data => {
                    container.innerHTML = '';
                    if (data.length === 0) {
                        container.innerHTML = '<div style="color: #888; padding: 1rem;">No hay tareas en el catálogo para esta área. Puedes agregarlas en la pestaña de Catálogo de Tareas.</div>';
                        return;
                    }

                    data.forEach(t => {
                        const div = document.createElement('div');
                        div.style.padding = '8px';
                        div.style.borderBottom = '1px solid #eee';
                        div.style.display = 'flex';
                        div.style.alignItems = 'flex-start';
                        div.style.gap = '10px';

                        div.innerHTML = `
                            <input type="checkbox" name="tareas_asignadas[]" value="${t.id}" checked 
                                style="margin-top: 4px; transform: scale(1.2); cursor:pointer;">
                            <div>
                                <div style="font-weight: bold; color: #333;">${t.titulo}</div>
                                <div style="font-size: 0.8rem; color: #666;"><span style="color:#888;">${t.descripcion}</span></div>
                            </div>
                        `;
                        container.appendChild(div);
                    });
                })
                .catch(e => {
                    console.error(e);
                    container.innerHTML = '<div style="color: red; padding: 1rem;">Error al cargar tareas.</div>';
                });
        }


        document.getElementById('schedule-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('index.php?controller=Mantenimiento&action=apiProgramarPreventivo', { method: 'POST', body: formData })
                .then(res => res.json()) // ... logic same as before
                .then(data => {
                    if (data.success) { showMessage('✅ Programado', 'success'); setTimeout(() => location.reload(), 1000); }
                    else { alert(data.error); }
                });
        });

        function showMessage(msg, type) {
            const color = type === 'success' ? '#d4edda' : '#f8d7da';
            const txtColor = type === 'success' ? '#155724' : '#721c24';
            messageContainer.innerHTML = `<div style="background: ${color}; color: ${txtColor}; padding: 1rem; border-radius: 4px; border: 1px solid ${txtColor}; text-align: center; font-weight: bold;">${msg}</div>`;
            setTimeout(() => messageContainer.innerHTML = '', 3000);
        }

        function previewEvidence(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.getElementById('realizar-img');
                    const placeholder = document.getElementById('realizar-img-placeholder');
                    const overlay = document.getElementById('realizar-img-overlay');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    placeholder.style.display = 'none';
                    overlay.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function startExecution(id, equipo, fecha) {
            document.getElementById('realizar-id').value = id;
            document.getElementById('realizar-equipo').innerText = equipo;
            document.getElementById('realizar-fecha').innerText = fecha || new Date().toLocaleDateString('es-ES');

            // RESETEAR CAMPO FOTO
            document.getElementById('evidencia-input').value = '';
            document.getElementById('realizar-img').src = '';
            document.getElementById('realizar-img').style.display = 'none';
            document.getElementById('realizar-img-placeholder').style.display = 'block';
            document.getElementById('realizar-img-overlay').style.display = 'none';

            // RESETEAR MATERIALES
            selectedMaterials = [];
            renderMaterialsList();
            document.getElementById('material-search').value = '';

            // CARGAR CHECKLIST DINÁMICO
            fetch(`index.php?controller=Mantenimiento&action=apiObtenerTareasMantenimiento&id=${id}&equipo=${encodeURIComponent(equipo)}`)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('realizar-checklist-body');
                    tbody.innerHTML = '';

                    const tareas = data.length > 0 ? data : [
                        { titulo: 'Limpieza General', id: 'gen1' },
                        { titulo: 'Verificar Niveles de Aceite', id: 'gen2' },
                        { titulo: 'Revisar Ruidos Extraños', id: 'gen3' },
                        { titulo: 'Verificar Temperatura', id: 'gen4' }
                    ];

                    tareas.forEach((t, index) => {
                        const row = `
                            <tr>
                                <td style="padding: 10px; border-bottom: 1px solid #eee;">
                                    <strong>${t.titulo}</strong>
                                    <div style="font-size: 0.85rem; color: #666;">${t.descripcion || ''}</div>
                                    <input type="hidden" name="tareas[${index}][nombre]" value="${t.titulo}">
                                </td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #eee;">
                                    <input type="radio" name="tareas[${index}][estado]" value="SI" required style="transform: scale(1.5);">
                                </td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #eee;">
                                    <input type="radio" name="tareas[${index}][estado]" value="NO" required style="transform: scale(1.5);">
                                </td>
                                <td style="padding: 10px; border-bottom: 1px solid #eee;">
                                    <textarea name="tareas[${index}][observaciones]" class="filter-input" rows="1" 
                                        style="width: 100%; min-height: 38px; font-size: 0.85rem;" 
                                        placeholder="Nota opcional..."></textarea>
                                </td>
                            </tr>
                        `;
                        tbody.innerHTML += row;
                    });

                    document.getElementById('modal-realizar').style.display = 'flex';
                })
                .catch(err => {
                    console.error(err);
                    alert('Error al cargar checklist');
                });
        }

        function closeRealizarModal() {
            document.getElementById('modal-realizar').style.display = 'none';
        }

        // SUBMIT REALIZAR
        document.getElementById('form-realizar').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('index.php?controller=Mantenimiento&action=apiCompletarPreventivo', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showMessage('✅ Mantenimiento registrado correctamente', 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showMessage('❌ Error: ' + data.error, 'error');
                    }
                });
        });

        // FILTERING LOGIC
        function applyFilters() {
            const equipo = document.getElementById('filter-equipo').value.toLowerCase().trim();
            const estado = document.getElementById('filter-estado').value;
            const desde = document.getElementById('filter-desde').value;
            const hasta = document.getElementById('filter-hasta').value;
            const tareas = document.getElementById('filter-tareas').value.toLowerCase().trim();

            const agendaContainer = document.getElementById('agenda-container');
            const historialContainer = document.getElementById('historial-container');

            // Mostrar u ocultar contenedores principales
            if (estado === 'Completado') {
                agendaContainer.style.display = 'none';
                historialContainer.style.display = 'block';
            } else {
                agendaContainer.style.display = 'block';
                historialContainer.style.display = 'none';
            }

            const rows = document.querySelectorAll('.preventivo-row:not(.empty-row)');

            rows.forEach(row => {
                const nombreEquipo = row.getAttribute('data-equipo') || '';
                const estadoItem = row.getAttribute('data-estado') || '';
                const fechaItem = row.getAttribute('data-fecha') || '';
                const listaTareas = row.getAttribute('data-tareas') || '';

                let matchEquipo = !equipo || nombreEquipo.includes(equipo);
                let matchEstado = !estado || estadoItem === estado;
                let matchTareas = !tareas || listaTareas.includes(tareas);

                // Rango de fechas
                let matchFecha = true;
                if (desde || hasta) {
                    if (desde && fechaItem < desde) matchFecha = false;
                    if (hasta && fechaItem > hasta) matchFecha = false;
                }

                if (matchEquipo && matchEstado && matchFecha && matchTareas) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Ocultar filas vacías de ayuda si hay resultados
            checkEmptyStates();
        }

        function checkEmptyStates() {
            ['agenda', 'historial'].forEach(type => {
                const tbody = document.getElementById(type + '-table-body');
                if (!tbody) return;

                // Buscar filas que no sean la de "vacío" y que estén visibles
                const allRows = tbody.querySelectorAll('.preventivo-row:not(.empty-row)');
                const visibleRows = Array.from(allRows).filter(row => row.style.display !== 'none');

                const emptyRow = tbody.querySelector('.empty-row');
                if (emptyRow) {
                    emptyRow.style.display = (visibleRows.length === 0) ? '' : 'none';
                }
            });
        }

        function resetFilters() {
            document.getElementById('preventivo-filter-form').reset();
            applyFilters();
        }

        // START EXECUTION LOGIC (Legacy kept but currently unused in view for simplification)


        function purgeData() {
            if (!confirm('⚠️ ¿ESTÁS SEGURO? Esta acción borrará TODO el historial y las tareas pendientes de mantenimiento preventivo de forma permanente.')) return;
            if (!confirm('Confirma una segunda vez que deseas borrar TODO el módulo de preventivos.')) return;

            fetch('index.php?controller=Mantenimiento&action=apiVaciarPreventivos')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showMessage('🧹 Módulo reiniciado correctamente', 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error de conexión al servidor');
                });
        }

        // Close Modals on Outside Click
        window.onclick = function (e) {
            if (e.target.classList.contains('modal')) e.target.style.display = 'none';
        }

        function viewDetail(id, equipo, fecha, rawJson) {
            const data = typeof rawJson === 'string' ? JSON.parse(rawJson) : rawJson;
            document.getElementById('detalle-equipo').innerText = equipo;
            document.getElementById('detalle-fecha').innerText = fecha;
            document.getElementById('detalle-notas').innerText = data.notas || 'Sin observaciones.';

            const img = document.getElementById('detalle-img');
            const imgContainer = document.getElementById('detalle-img-container');
            if (data.foto_evidencia) {
                img.src = data.foto_evidencia;
                imgContainer.style.display = 'block';
            } else {
                imgContainer.style.display = 'none';
            }

            const tbody = document.getElementById('detalle-checklist-body');
            tbody.innerHTML = '';
            if (data.checklist && Array.isArray(data.checklist)) {
                data.checklist.forEach(t => {
                    const row = `
                        <tr>
                            <td style="padding: 12px 16px; border-bottom: 1px solid #eee;">
                                <div style="font-weight: 700; color: #1e293b;">${t.nombre}</div>
                            </td>
                            <td style="padding: 12px 16px; text-align: center; border-bottom: 1px solid #eee;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 4px; font-weight: 700; font-size: 0.8rem; background: ${t.estado === 'SI' ? '#f0fdf4' : '#fee2e2'}; color: ${t.estado === 'SI' ? '#15803d' : '#991b1b'}; border: 1px solid ${t.estado === 'SI' ? '#dcfce7' : '#fecaca'};">
                                    ${t.estado}
                                </span>
                            </td>
                            <td style="padding: 12px 16px; border-bottom: 1px solid #eee; font-size: 0.9rem; color: #475569;">
                                ${t.observaciones || '<span style="color:#94a3b8; font-style:italic;">Sin notas</span>'}
                            </td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="3" style="padding: 1.5rem; text-align: center; color: #94a3b8;">No hay tareas registradas en este mantenimiento.</td></tr>';
            }

            // RENDERIZAR MATERIALES USADOS (HISTÓRICOS)
            const matContainer = document.getElementById('detalle-materiales-container');
            const matList = document.getElementById('detalle-materiales-list');

            if (data.materiales && data.materiales.length > 0) {
                matContainer.style.display = 'block';
                matList.innerHTML = data.materiales.map(m => `
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:0.6rem 1rem; background:white; border:1px solid #e2e8f0; border-radius:10px; margin-bottom:0.4rem; box-shadow:0 1px 2px rgba(0,0,0,0.03);">
                        <span style="font-weight:600; color:#1e293b; font-size:0.9rem;">${m.nombre}</span>
                        <span style="background:#f1f5f9; color:#475569; padding:0.25rem 0.75rem; border-radius:6px; font-size:0.8rem; font-weight:800; border:1px solid #e2e8f0;">Cant: ${m.cantidad}</span>
                    </div>
                `).join('');
            } else {
                matContainer.style.display = 'none';
            }

            document.getElementById('modal-detalle').style.display = 'flex';
        }

        function closeDetalleModal() {
            document.getElementById('modal-detalle').style.display = 'none';
        }
    </script>
</body>
</html>