<?php
require_once __DIR__ . '/../../app/config/app.php';
require_once __DIR__ . '/../../app/middlewares/role.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}

$availableModules = get_available_modules();
$userName = $_SESSION['user_nombre'] ?? $_SESSION['user_name'] ?? 'Usuario';

$svgMap = [
    'produccion'    => 'Produccion.svg',
    'planeacion'    => 'Planeacion.svg',
    'mantenimiento' => 'Mantenimiento.svg',
    'ventas'        => 'Ventas.svg',
    'logistica'     => 'Logistica.svg',
    'usuarios'      => 'Usuario.svg'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Portal Principal | Plásticos Universales</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">
    
    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --text-dark: #1A202C;
            --text-muted: #718096;
            --radius-premium: 28px;
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }

        main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
            animation: fadeInPage 0.6s ease-out;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* BIENVENIDA RESPONSIVE */
        .welcome-section {
            background: white;
            padding: 2.5rem;
            border-radius: var(--radius-premium);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            margin-bottom: 2.5rem;
            border-left: 6px solid var(--mint);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .welcome-text h2 { font-size: clamp(1.5rem, 4vw, 2.2rem); font-weight: 800; color: var(--text-dark); margin: 0; letter-spacing: -1px; }
        .welcome-text p { color: var(--text-muted); margin-top: 0.4rem; font-size: clamp(0.9rem, 2vw, 1.1rem); }

        /* GRID INTELIGENTE */
        .dashboard-grid-modern {
            display: grid;
            /* Se adapta automáticamente: 1 col en móvil, 2 en tablet, 3-4 en desktop */
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .menu-card {
            background: white;
            border-radius: var(--radius-premium);
            padding: 2.5rem 1.5rem;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            position: relative;
        }

        .menu-card.enabled:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 208, 148, 0.12);
            border-color: rgba(0, 208, 148, 0.2);
            background: linear-gradient(180deg, #ffffff 0%, #F0FFF9 100%);
        }

        .illustration-wrapper {
            width: 100%;
            height: clamp(120px, 20vw, 160px);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .illustration-wrapper img {
            max-width: 80%;
            height: auto;
            transition: all 0.5s ease;
        }

        .card-title {
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.6rem;
            letter-spacing: -0.5px;
        }

        .card-desc {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.4;
            max-width: 28ch;
        }

        /* MEDIA QUERIES ESPECÍFICOS */
        @media (max-width: 1024px) {
            main { padding: 1.5rem 1rem; }
            .dashboard-grid-modern { grid-template-columns: repeat(2, 1fr); } /* 2 columnas en Tablets */
        }

        @media (max-width: 768px) {
            .welcome-section { 
                flex-direction: column; 
                text-align: center; 
                padding: 2rem 1.5rem; 
                border-left: none; 
                border-top: 6px solid var(--mint); 
            }
            .welcome-badge { width: 100%; justify-content: center; }
            .dashboard-grid-modern { grid-template-columns: 1fr; } /* 1 columna en Móviles */
            
            .menu-card { padding: 2rem 1rem; }
            .illustration-wrapper { height: 130px; }
            .illustration-wrapper img { max-width: 60%; }
        }

        /* Evitar que los cards se vean gigantes en móviles muy anchos */
        @media (min-width: 480px) and (max-width: 767px) {
            .dashboard-grid-modern {
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <div class="welcome-section">
            <div class="welcome-text">
                <h2>¡Hola de nuevo, <?php echo htmlspecialchars($userName); ?>!</h2>
                <p>Bienvenido al Centro de Control de Plásticos Universales.</p>
            </div>
            <div class="welcome-badge" style="background: var(--mint-soft); color: var(--mint); padding: 0.6rem 1.2rem; border-radius: 50px; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 8px;">
            </div>
        </div>

        <div class="dashboard-grid-modern" id="dashboardModulesGrid">
            <?php foreach ($availableModules as $key => $module): ?>
                <a href="<?php echo htmlspecialchars($module['url']); ?>" 
                   class="menu-card <?php echo $module['enabled'] ? 'enabled' : 'disabled'; ?>"
                   data-module-key="<?php echo htmlspecialchars($key); ?>"
                   draggable="<?php echo $module['enabled'] ? 'true' : 'false'; ?>">
                    
                    <div class="drag-handle" style="position: absolute; top: 15px; right: 15px; color: #CBD5E0; opacity: 0; transition: opacity 0.3s;"><i data-lucide="grip-vertical" style="width: 20px;"></i></div>
                    
                    <div class="illustration-wrapper">
                        <?php 
                        if (isset($svgMap[$key])) {
                            echo '<img src="/assets/img/Ilustraciones/' . $svgMap[$key] . '" alt="' . $module['name'] . '">';
                        } else {
                            echo '<span style="font-size: 3.5rem;">' . ($module['icon'] ?? '📦') . '</span>';
                        }
                        ?>
                    </div>
                    
                    <div class="card-title"><?php echo htmlspecialchars($module['name']); ?></div>
                    <div class="card-desc"><?php echo htmlspecialchars($module['desc']); ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        lucide.createIcons();

        // LÓGICA DE REORDENAMIENTO (Se mantiene intacta)
        (function () {
            const grid = document.getElementById('dashboardModulesGrid');
            const STORAGE_KEY = 'dashboard_module_order_v2';

            function persistOrder() {
                const order = Array.from(grid.querySelectorAll('.menu-card')).map(c => c.dataset.moduleKey);
                localStorage.setItem(STORAGE_KEY, JSON.stringify(order));
            }

            const stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
            if (stored.length > 0) {
                const cards = Array.from(grid.querySelectorAll('.menu-card'));
                stored.forEach(key => {
                    const card = cards.find(c => c.dataset.moduleKey === key);
                    if (card) grid.appendChild(card);
                });
            }

            let draggingCard = null;
            grid.addEventListener('dragstart', (e) => {
                draggingCard = e.target.closest('.menu-card');
                if (draggingCard) draggingCard.classList.add('dragging');
            });
            grid.addEventListener('dragend', () => {
                if (draggingCard) draggingCard.classList.remove('dragging');
                persistOrder();
            });
            grid.addEventListener('dragover', (e) => {
                e.preventDefault();
                const afterElement = getDragAfterElement(grid, e.clientY);
                if (afterElement == null) grid.appendChild(draggingCard);
                else grid.insertBefore(draggingCard, afterElement);
            });

            function getDragAfterElement(container, y) {
                const draggableElements = [...container.querySelectorAll('.menu-card:not(.dragging)')];
                return draggableElements.reduce((closest, child) => {
                    const box = child.getBoundingClientRect();
                    const offset = y - box.top - box.height / 2;
                    if (offset < 0 && offset > closest.offset) return { offset: offset, element: child };
                    else return closest;
                }, { offset: Number.NEGATIVE_INFINITY }).element;
            }
        })();
    </script>

    <?php include __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>