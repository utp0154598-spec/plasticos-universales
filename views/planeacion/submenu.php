<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planeación de Producción | Plásticos Universales</title>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-title h1 {
            color: var(--color-primary, #1866A2);
            font-weight: 300;
            font-size: 2rem;
            margin: 0;
        }

        .section-title p {
            color: #666;
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1866A2;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 2rem;
            transition: all 0.2s;
        }

        .back-link:hover {
            gap: 12px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            padding: 1rem 0;
        }

        .menu-card {
            background: white;
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-decoration: none;
            color: var(--color-dark, #222222);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            height: 100%;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px rgba(0,0,0,0.1);
            border-color: var(--color-secondary, #7FBC41);
        }

        .icon-large {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--color-primary, #1866A2);
            margin-bottom: 0.5rem;
        }

        .card-desc {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            main {
                padding: 0 1rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .section-title h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <a href="/planeacion" class="back-link">
            <span>←</span>
            <span>Volver</span>
        </a>

        <div class="section-title">
            <h1>📅 Planeación de Producción</h1>
            <p>Gestión de órdenes y planificación de recursos</p>
        </div>

        <div class="menu-grid">
            <a href="/index.php?controller=Planning&action=crear" class="menu-card">
                <div class="icon-large">➕</div>
                <div class="card-title">Crear Planeación</div>
                <div class="card-desc">Crea una nueva orden de producción con asignación de recursos.</div>
            </a>

            <a href="/index.php?controller=Planning&action=index" class="menu-card">
                <div class="icon-large">📋</div>
                <div class="card-title">Historial de Planeaciones</div>
                <div class="card-desc">Ver, editar o seguimiento de planeaciones existentes.</div>
            </a>
        </div>
    </main>

    <footer>
       <?php include __DIR__ . '/../layout/footer.php'; ?>
    </footer>
</body>
</html>
