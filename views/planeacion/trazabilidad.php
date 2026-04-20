<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<main style="max-width: 1400px; margin: 2rem auto; padding: 0 2rem;">
    <div class="page-header">
        <h1>🔗 Trazabilidad</h1>
        <p>Consulta consolidada de órdenes de sellado y extrusión.</p>
    </div>

    <a href="index.php?action=planeacion" class="btn btn-secondary" style="margin-bottom: 1rem;">← Volver a planeación</a>
	 <a href="dashboard" class="btn btn-secondary" style="margin-bottom: 1rem;">← Atrás</a>

    <div class="card">
        <div class="table-wrapper">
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
        </div>

        <div id="emptyState" class="empty-state" style="display: none;">
                <i class="fas fa-inbox"></i>
                <p>No hay órdenes para mostrar</p>
        </div>

        <style>
            .prioridad {
                color: #e74c3c;
                font-weight: 700;
                background: #fdedec;
                padding: 6px 10px;
                border-radius: 999px;
                display: inline-block;
            }

            .normal {
                color: #1b7f3a;
                font-weight: 600;
                background: #eafaf1;
                padding: 6px 10px;
                border-radius: 999px;
                display: inline-block;
            }

            .orden-number {
                font-weight: 700;
                color: var(--color-primary);
            }

            .empty-state {
                text-align: center;
                padding: 30px 20px;
                color: #6b7280;
            }
        </style>
    </div>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<script>
    function cargarOrdenes() {
        const tabla = document.querySelector("#tablaOrdenes tbody");
        const emptyState = document.getElementById('emptyState');
        tabla.innerHTML = "";

        let todasLasOrdenes = [];

        // Cargar órdenes de sellado (modulo produccion)
        const ordenesSellado = JSON.parse(localStorage.getItem('ordenes') || '[]');
        ordenesSellado.forEach(o => {
            todasLasOrdenes.push({
                ...o,
                tipo: 'Sellado'
            });
        });

        // Cargar órdenes de extrusión (modulo produccion)
        const ordenesExtrusion = JSON.parse(localStorage.getItem('ordenesExtrusion') || '[]');
        ordenesExtrusion.forEach(o => {
            todasLasOrdenes.push({
                ...o,
                tipo: 'Extrusión'
            });
        });

        if (todasLasOrdenes.length === 0) {
            tabla.closest('.table-wrapper').style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        tabla.closest('.table-wrapper').style.display = 'block';
        emptyState.style.display = 'none';

        todasLasOrdenes.forEach(o => {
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

    cargarOrdenes();
</script>
