<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Seleccionar Centro de Trabajo</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        body {
            background: #2c5f8d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 90%;
        }
        h2 {
            color: #2c5f8d;
            text-align: center;
            margin-bottom: 40px;
        }
        .centro-item {
            display: block;
            background: #2c5f8d;
            color: white;
            text-decoration: none;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            transition: all 0.3s;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }
        .centro-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .centro-item.extrusora {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            color: #333;
        }
        .centro-item.sello {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🏭 Selecciona tu Centro de Trabajo</h2>
    
    <?php 
    $centros_filtrados = array_filter($centros, function($c) {
        // Filtrar para mostrar solo "Extrusión" y "Sellado", NO "Impresión"
        return strtolower($c['nombre']) !== 'impresión';
    });
    
    if (!empty($centros_filtrados)):
    ?>
        <div>
            <?php foreach ($centros_filtrados as $c): 
                $clase = '';
                if (strpos(strtolower($c['nombre']), 'extrus') !== false) {
                    $clase = 'extrusora';
                } elseif (strpos(strtolower($c['nombre']), 'sello') !== false) {
                    $clase = 'sello';
                }
            ?>
                <a href="index.php?action=pendientes&wc=<?= $c['work_center_id'] ?>" class="centro-item <?= $clase ?>">
                    👷 <?= htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No hay centros disponibles</div>
    <?php endif; ?>
</div>

</body>
</html>

