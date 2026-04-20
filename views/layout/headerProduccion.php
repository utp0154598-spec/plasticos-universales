<?php 
if (!defined('HEADER_PRODUCCION_LOADED')): 
    define('HEADER_PRODUCCION_LOADED', true);
    
    // INICIAR SESIÓN ANTES DE CUALQUIER OUTPUT
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Procesar notificaciones ANTES de enviar headers
    $notificaciones = [];
    if (!empty($_SESSION['flash_success'])) {
        $notificaciones[] = ['tipo' => 'success', 'mensaje' => $_SESSION['flash_success']];
        unset($_SESSION['flash_success']);
    }
    if (!empty($_SESSION['flash_error'])) {
        $notificaciones[] = ['tipo' => 'error', 'mensaje' => $_SESSION['flash_error']];
        unset($_SESSION['flash_error']);
    }
    if (!empty($_SESSION['flash_warning'])) {
        $notificaciones[] = ['tipo' => 'warning', 'mensaje' => $_SESSION['flash_warning']];
        unset($_SESSION['flash_warning']);
    }
    if (!empty($_SESSION['flash_info'])) {
        $notificaciones[] = ['tipo' => 'info', 'mensaje' => $_SESSION['flash_info']];
        unset($_SESSION['flash_info']);
    }
    
?>

    <style>
        /* Header Producción - Diseño Discreto */
        .production-nav-container {
            background: #f0f5fa;
            padding: 0;
            box-shadow: 0 2px 6px rgba(24, 102, 162, 0.06);
            display: none;
        }

        .production-nav {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 0;
            width: 100%;
        }

        .production-nav-section {
            display: flex;
            align-items: center;
            gap: 0;
            flex: 1;
        }

        .production-nav-section.nav-links-section {
            flex: 1;
            overflow: auto;
        }

        .production-nav a {
            color: #555;
            text-decoration: none;
            padding: 14px 16px;
            font-size: 0.9rem;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .production-nav a:hover {
            background: rgba(24, 102, 162, 0.06);
            color: #1866A2;
        }

        .production-nav a:active {
            background: rgba(24, 102, 162, 0.12);
            color: #1866A2;
        }

        .production-nav-divider {
            width: 1px;
            height: 40px;
            background: #d0d4e0;
            margin: 0 4px;
        }

        /* Mobile */
        @media (max-width: 1024px) {
            .production-nav a {
                padding: 12px 12px;
                font-size: 0.85rem;
            }
            
            .production-search input {
                width: 150px;
            }
        }

        @media (max-width: 768px) {
            .production-nav-container {
                padding: 8px;
            }

            .production-nav {
                flex-wrap: wrap;
            }

            .production-nav a {
                padding: 10px 10px;
                font-size: 0.8rem;
                flex: 1;
                min-width: 120px;
            }
        }

        @media (max-width: 768px) {
            .production-nav-container {
                padding: 8px;
            }

            .production-nav {
                flex-wrap: wrap;
            }

            .production-nav a {
                padding: 10px 10px;
                font-size: 0.8rem;
                flex: 1;
                min-width: 120px;
            }
        }

        @media (max-width: 480px) {
            .production-nav a {
                padding: 10px 8px;
                font-size: 0.75rem;
            }
        }

        .production-search {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 16px;
            border-left: 1px solid rgba(24, 102, 162, 0.15);
            min-width: 250px;
        }

        .production-search input {
            padding: 8px 12px;
            border: 1px solid rgba(24, 102, 162, 0.2);
            border-radius: 4px;
            font-size: 0.9rem;
            width: 150px;
            transition: all 0.2s;
        }

        .production-search input:focus {
            outline: none;
            border-color: #1866A2;
            box-shadow: 0 0 0 2px rgba(24, 102, 162, 0.1);
        }

        .production-search button {
            padding: 8px 12px;
            background: #1866A2;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .production-search button:hover {
            background: #1450a8;
        }

        @media (max-width: 1024px) {
            .production-search {
                padding: 0 12px;
                min-width: 200px;
            }

            .production-search input {
                width: 120px;
            }
        }

        @media (max-width: 768px) {
            .production-search {
                border-left: none;
                border-top: 1px solid rgba(24, 102, 162, 0.15);
                padding: 10px;
                min-width: 100%;
            }

            .production-search input {
                flex: 1;
                width: 100%;
            }
        }
    </style>

    <div class="production-nav-container">
        <div class="production-nav">
            <div class="production-nav-section nav-links-section">
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=planeacion'; ?>" title="Planeación">📋 Planeación</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=panelOperadores'; ?>" title="Panel de Operadores">📊 Panel</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=trazabilidad'; ?>" title="Trazabilidad">🔍 Trazabilidad</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=etiquetasSellado'; ?>" title="Producto Terminado">🏷️ Producto Terminado</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=listarBagCodes'; ?>" title="Catálogo de Bolsas">🎨 Bolsas</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=listarCostales'; ?>" title="Materia Prima">📦 Materia Prima</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=listarBobinas'; ?>" title="Bobinas">🎞️ Bobinas</a>
                <a href="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php?action=listarMaquinas'; ?>" title="Máquinas">⚙️ Máquinas</a>
            </div>
            <div class="production-search">
                <form id="form-busqueda-global" method="GET" action="<?php echo (defined('APP_URL') ? APP_URL : 'http://localhost/intranet') . '/index.php'; ?>" style="display: flex; gap: 8px; align-items: center; width: 100%;">
                    <input type="hidden" name="action" value="buscarGlobal">
                    <input 
                        type="text" 
                        id="busqueda-global" 
                        name="q" 
                        placeholder="🔍 Buscar orden, cliente, máquina..." 
                        autocomplete="off"
                    />
                    <button type="submit" style="white-space: nowrap;">Buscar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Sistema de toasts automáticos
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.toast');
            toasts.forEach(function(toast) {
                // Auto-cerrar después de 5 segundos
                setTimeout(function() {
                    toast.classList.add('removing');
                    setTimeout(function() {
                        toast.remove();
                    }, 300);
                }, 5000);
            });
        });

        // Sistema de modales de confirmación
        var accionConfirmada = null;

        function mostrarConfirmacion(titulo, mensaje, callback) {
            const modal = document.getElementById('modal-confirmacion');
            if (modal) {
                document.getElementById('modal-titulo').textContent = titulo;
                document.getElementById('modal-mensaje').textContent = mensaje;
                accionConfirmada = callback;
                modal.style.display = 'flex';
            }
        }

        function cerrarModal() {
            const modal = document.getElementById('modal-confirmacion');
            if (modal) {
                modal.style.display = 'none';
                accionConfirmada = null;
            }
        }

        function confirmarAccion() {
            if (accionConfirmada && typeof accionConfirmada === 'function') {
                accionConfirmada();
            }
            cerrarModal();
        }

        // Cerrar modal al hacer clic fuera
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('modal-confirmacion');
            if (event.target === modal) {
                cerrarModal();
            }
        });

        // Helper para confirmar acciones
        function confirmarYRedireccionar(titulo, mensaje, url) {
            mostrarConfirmacion(titulo, mensaje, function() {
                window.location.href = url;
            });
        }
    </script>

    <!-- Modal de Confirmación -->
    <div id="modal-confirmacion" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-titulo">Confirmar Acción</h3>
                <button class="modal-close" onclick="cerrarModal()">×</button>
            </div>
            <div class="modal-body">
                <p id="modal-mensaje"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button class="btn btn-danger" id="btn-confirmar" onclick="confirmarAccion()">Confirmar</button>
            </div>
        </div>
    </div>

    <!-- Notificaciones Toast -->
    <?php
    // Mostrar notificaciones (ya procesadas arriba)
    foreach ($notificaciones as $notif): 
        $iconos = [
            'success' => '✅',
            'error' => '❌',
            'warning' => '⚠️',
            'info' => 'ℹ️'
        ];
        $icono = $iconos[$notif['tipo']] ?? '';
    ?>
        <div class="toast toast-<?= $notif['tipo'] ?>" role="alert">
            <span class="toast-icon"><?= $icono ?></span>
            <span class="toast-message"><?= htmlspecialchars($notif['mensaje']) ?></span>
            <button type="button" class="toast-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>