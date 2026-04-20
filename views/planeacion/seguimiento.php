<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Órdenes | Plásticos Universales</title>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/assets/css/cotizaciones.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .header-section {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .back-btn:hover {
            background: #e0e0e0;
            border-color: #ccc;
        }

        .header-section h1 {
            margin: 0;
            color: var(--color-primary, #1866A2);
            font-weight: 300;
            font-size: 2rem;
        }

        .content-wrapper {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: #3498db;
            color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px 8px;
            text-align: left;
            font-size: 0.95rem;
        }

        th {
            font-weight: 600;
            background: #3498db;
            color: white;
        }

        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        tbody tr:hover {
            background: #f0f0f0;
        }

        .prioridad {
            color: #e74c3c;
            font-weight: bold;
            background: #fdedec;
            padding: 6px 10px;
            border-radius: 4px;
            display: inline-block;
        }

        .normal {
            color: #27ae60;
            font-weight: 600;
            background: #eafaf1;
            padding: 6px 10px;
            border-radius: 4px;
            display: inline-block;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .orden-number {
            font-weight: 600;
            color: #1866A2;
        }

        .filters {
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .filter-btn:hover {
            background: #f5f5f5;
            border-color: #999;
        }

        .filter-btn.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        @media (max-width: 768px) {
            main {
                padding: 0 1rem;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-section h1 {
                font-size: 1.5rem;
            }

            .content-wrapper {
                padding: 12px;
            }

            th, td {
                padding: 8px 4px;
                font-size: 0.85rem;
            }

            .content-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <div class="header-section">
            <a href="/planeacion" class="back-btn">
                <span style="font-size: 18px;">←</span>
                <span>Atrás</span>
            </a>
            <h1>📋 Seguimiento de Órdenes</h1>
        </div>

        <div class="filters">
            <button class="filter-btn active" data-filter="todos">
                <i class="fas fa-list"></i> Todas
            </button>
            <button class="filter-btn" data-filter="sellado">
                <i class="fas fa-seal"></i> Sellado
            </button>
            <button class="filter-btn" data-filter="extrusion">
                <i class="fas fa-industry"></i> Extrusión
            </button>
            <button class="filter-btn" data-filter="urgente">
                <i class="fas fa-exclamation-circle"></i> Urgentes
            </button>
        </div>

        <div class="content-wrapper">
            <table id="tablaOrdenes">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Código</th>
                        <th>Bolsa</th>
                        <th>Medidas</th>
                        <th>Cantidad Kg</th>
                        <th>Fecha Entrega</th>
                        <th>Prioridad</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <div id="emptyState" class="empty-state" style="display: none;">
                <i class="fas fa-inbox"></i>
                <p>No hay órdenes para mostrar</p>
            </div>
        </div>
    </main>

    <footer>
        <?php include __DIR__ . '/../layout/footer.php'; ?>
    </footer>

    <script>
        let ordenesCompletas = [];
        let filtroActual = 'todos';

        function cargarOrdenes() {
            const tabla = document.querySelector("#tablaOrdenes tbody");
            const emptyState = document.getElementById('emptyState');
            tabla.innerHTML = "";

            // Cargar órdenes de sellado (modulo produccion)
            const ordenesSellado = JSON.parse(localStorage.getItem('ordenes') || '[]');
            ordenesSellado.forEach(o => {
                ordenesCompletas.push({
                    ...o,
                    tipo: 'Sellado',
                    tipoKey: 'sellado'
                });
            });

            // Cargar órdenes de extrusión (modulo produccion)
            const ordenesExtrusion = JSON.parse(localStorage.getItem('ordenesExtrusion') || '[]');
            ordenesExtrusion.forEach(o => {
                ordenesCompletas.push({
                    ...o,
                    tipo: 'Extrusión',
                    tipoKey: 'extrusion'
                });
            });

            // Cargar órdenes de trazabilidad sellado
            const trazaSellado = JSON.parse(localStorage.getItem('trazabilidadOrdenes') || '[]');
            trazaSellado.forEach(o => {
                ordenesCompletas.push({
                    ...o,
                    tipo: 'Sellado (Trazabilidad)',
                    tipoKey: 'sellado'
                });
            });

            // Cargar órdenes de trazabilidad extrusión
            const trazaExtrusion = JSON.parse(localStorage.getItem('trazabilidadOrdenesExtrusion') || '[]');
            trazaExtrusion.forEach(o => {
                ordenesCompletas.push({
                    ...o,
                    tipo: 'Extrusión (Trazabilidad)',
                    tipoKey: 'extrusion'
                });
            });

            // Ordenar por fecha descendente
            ordenesCompletas.sort((a, b) => {
                const dateA = new Date(a.timestamp || 0);
                const dateB = new Date(b.timestamp || 0);
                return dateB - dateA;
            });

            renderizarOrdenesFiltradasQue();
        }

        function renderizarOrdenesFiltradasQue() {
            const tabla = document.querySelector("#tablaOrdenes tbody");
            const emptyState = document.getElementById('emptyState');
            tabla.innerHTML = "";

            let ordenesFiltradas = ordenesCompletas;

            if (filtroActual === 'sellado') {
                ordenesFiltradas = ordenesFiltradas.filter(o => o.tipoKey === 'sellado');
            } else if (filtroActual === 'extrusion') {
                ordenesFiltradas = ordenesFiltradas.filter(o => o.tipoKey === 'extrusion');
            } else if (filtroActual === 'urgente') {
                ordenesFiltradas = ordenesFiltradas.filter(o => o.priority === true);
            }

            if (ordenesFiltradas.length === 0) {
                tabla.parentElement.style.display = 'none';
                emptyState.style.display = 'block';
                return;
            }

            tabla.parentElement.style.display = 'table';
            emptyState.style.display = 'none';

            ordenesFiltradas.forEach(o => {
                const fila = document.createElement('tr');
                const prioridadClass = o.priority ? 'prioridad' : 'normal';
                const prioridadText = o.priority ? 'URGENTE' : 'Normal';

                fila.innerHTML = `
                    <td><span class="orden-number">#${o.orderNumber || '-'}</span></td>
                    <td>${o.client || '-'}</td>
                    <td>${o.tipo || '-'}</td>
                    <td>${o.code || '-'}</td>
                    <td>${o.bagType || '-'}</td>
                    <td>${o.width || '-'} x ${o.length || '-'} cm</td>
                    <td>${o.quantityKg || '-'} kg</td>
                    <td>${o.deliveryDate || o.productionDate || '-'}</td>
                    <td><span class="${prioridadClass}">${prioridadText}</span></td>
                `;
                tabla.appendChild(fila);
            });
        }

        // Event listeners para filtros
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                filtroActual = this.dataset.filter;
                renderizarOrdenesFiltradasQue();
            });
        });

        // Cargar al iniciar
        cargarOrdenes();
    </script>

</body>
</html>
