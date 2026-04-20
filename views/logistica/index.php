<?php
require_once __DIR__ . '/../../app/config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}

$baseUrl = defined('APP_URL') ? APP_URL : '/intranet';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logística | Plásticos Universales</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        .logistica-wrap {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }

        .logistica-hero {
            background: linear-gradient(130deg, #1866A2 0%, #1f8f84 50%, #7FBC41 100%);
            color: #fff;
            border-radius: 20px;
            padding: 1.8rem;
            margin-bottom: 1.6rem;
            box-shadow: 0 14px 30px rgba(24, 102, 162, 0.22);
            position: relative;
            overflow: hidden;
        }

        .logistica-hero::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            right: -80px;
            top: -70px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.35) 0%, rgba(255, 255, 255, 0) 72%);
        }

        .logistica-hero h1 {
            margin: 0;
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .logistica-hero p {
            margin: 0.45rem 0 0;
            opacity: 0.95;
            font-size: 1rem;
        }

        .logistica-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1rem;
        }

        .logistica-card.principal {
            background: linear-gradient(165deg, #ffffff 0%, #f2fbf5 100%);
            border-color: #b9dfc4;
            box-shadow: 0 12px 28px rgba(20, 88, 58, 0.16);
        }

        .logistica-chip {
            display: inline-block;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 700;
            background: rgba(24, 102, 162, 0.12);
            color: #1b4b73;
            padding: 0.25rem 0.55rem;
            border-radius: 999px;
            margin-bottom: 0.6rem;
        }

        .logistica-card {
            text-decoration: none;
            color: #1a2d40;
            background: #fff;
            border: 1px solid #e4ebf2;
            border-radius: 18px;
            padding: 1.3rem;
            box-shadow: 0 8px 24px rgba(8, 45, 70, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            display: block;
        }

        .logistica-card:hover {
            transform: translateY(-6px);
            border-color: #b6d7ee;
            box-shadow: 0 16px 30px rgba(8, 45, 70, 0.14);
        }

        .logistica-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            margin-bottom: 0.9rem;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.3);
        }

        .icon-bobinas {
            background: linear-gradient(145deg, #156ea3, #2ea6d8);
            color: #fff;
        }

        .icon-mp {
            background: linear-gradient(145deg, #3c8d49, #7fbc41);
            color: #fff;
        }

        .icon-etiquetas {
            background: linear-gradient(145deg, #f39c12, #f1c40f);
            color: #fff;
        }

        .logistica-card h3 {
            margin: 0 0 0.4rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: #1b4b73;
        }

        .logistica-card p {
            margin: 0;
            color: #5a6e80;
            line-height: 1.45;
            font-size: 0.95rem;
        }

        .go-back {
            margin-top: 1.2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: #1866A2;
            font-weight: 600;
        }

        .go-back:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .logistica-wrap {
                margin: 1.2rem auto;
                padding: 0 0.9rem;
            }

            .logistica-hero {
                border-radius: 16px;
                padding: 1.2rem;
            }

            .logistica-hero h1 {
                font-size: 1.45rem;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main class="logistica-wrap">
        <section class="logistica-hero">
            <h1>Logística de Producción</h1>
            <p>Accesos rápidos para gestionar materia prima, bobinas y producto terminado.</p>
        </section>

        <section class="logistica-grid">
            <a class="logistica-card principal" href="<?php echo $baseUrl; ?>/index.php?action=listarCostales">
                <span class="logistica-icon icon-mp">📦</span>
                <span class="logistica-chip"></span>
                <h3>Materia Prima</h3>
                <p>Controla inventario de costales y estado de stock por tipo.</p>
            </a>

            <a class="logistica-card" href="<?php echo $baseUrl; ?>/index.php?action=listarBobinas">
                <span class="logistica-icon icon-bobinas">🎞️</span>
                <span class="logistica-chip"></span>
                <h3>Bobinas</h3>
                <p>Consulta, registra y da seguimiento a bobinas de extrusión.</p>
            </a>

            <a class="logistica-card" href="<?php echo $baseUrl; ?>/index.php?action=etiquetasSellado">
                <span class="logistica-icon icon-etiquetas">🛍️</span>
                <span class="logistica-chip"></span>
                <h3>Producto Terminado</h3>
                <p>Genera e imprime etiquetas para trazabilidad de producto final.</p>
            </a>
        </section>

        <a class="go-back" href="<?php echo $baseUrl; ?>/dashboard">← Volver al dashboard</a>
    </main>
</body>
</html>
