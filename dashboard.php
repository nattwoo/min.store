<?php
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION['usuario'];
$rol = $_SESSION['rol'];

$ventasMes = 248900.00;
$ventasHoy = 18450.00;
$totalEmpleados = 14;

$vendedores = [
    ["nombre" => "Emmanuel O.", "ventas" => 52, "status" => "Online"],
    ["nombre" => "Beatriz V.", "ventas" => 41, "status" => "Active"],
    ["nombre" => "Elena R.", "ventas" => 29, "status" => "Active"]
];

$inventario = [
    ["producto" => "GPU RTX 4070 Ti Super", "stock" => 4, "precio" => 849.00, "tag" => "graphics"],
    ["producto" => "AMD Ryzen 7 7800X3D", "stock" => 2, "precio" => 399.00, "tag" => "cpu"],
    ["producto" => "RAM DDR5 32GB Corsair 6000MHz", "stock" => 18, "precio" => 125.00, "tag" => "memory"],
    ["producto" => "SSD NVMe Gen4 2TB Crucial", "stock" => 25, "precio" => 145.00, "tag" => "storage"]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>min.store — dashboard</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f8fafc; color: #334155; margin: 0; padding: 0; }
        
        /* Layout Flexbox de la Barra Superior */
        .nav { 
            background: #ffffff; 
            padding: 18px 50px; 
            display: flex; 
            justify-content: space-between; /* Distribución balanceada */
            align-items: center; 
            border-bottom: 1px solid #e2e8f0;
        }
        .nav-logo { font-weight: 700; font-size: 18px; letter-spacing: -0.5px; color: #1e293b; }
        .nav-logo span { color: #8ba3b4; }
        
        .container { max-width: 1150px; margin: 0 auto; padding: 50px 40px; }
        h1 { color: #1e293b; font-size: 24px; font-weight: 700; margin-bottom: 5px; letter-spacing: -0.5px; }
        .subtitle { color: #94a3b8; font-size: 13px; margin: 0 0 40px 0; font-weight: 500; }
        
        /* Cajas proporcionales usando Flexbox space-between */
        .grid-stats { display: flex; gap: 20px; margin-bottom: 40px; }
        .card-stat { 
            flex: 1; 
            background: #ffffff; 
            padding: 25px; 
            border-radius: 16px; 
            border: 1px solid #e2e8f0;
        }
        .card-stat b { font-size: 11px; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.8px; font-weight: 600; }
        .card-stat p { margin: 10px 0 0 0; font-size: 24px; font-weight: 700; color: #1e293b; }
        
        /* Layout Elástico de dos Columnas para Tablas */
        .tables-layout { display: flex; gap: 25px; }
        .section-clean { background: #ffffff; padding: 30px; border-radius: 16px; flex: 1; border: 1px solid #e2e8f0; }
        .section-clean h3 { margin-top: 0; font-size: 16px; color: #1e293b; font-weight: 700; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 14px 10px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        th { color: #94a3b8; text-transform: uppercase; font-size: 10px; font-weight: 700; letter-spacing: 0.8px; border-bottom: 2px solid #f1f5f9; }
        
        /* Badges de estados sutiles estilo estético */
        .badge { background: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .badge.muted-green { background: #e2e8f0; color: #475569; }
        
        .action-tile-view { 
            padding: 60px; 
            text-align: center; 
            background: #ffffff; 
            border-radius: 16px; 
            border: 1px solid #e2e8f0; 
        }
        .action-tile-view h2 { font-size: 22px; font-weight: 700; color: #1e293b; margin: 0 0 8px 0; }
        
        .products-grid { display: flex; gap: 20px; flex-wrap: wrap; }
        .product-card { 
            background: #ffffff; 
            border: 1px solid #e2e8f0; 
            padding: 25px 20px; 
            border-radius: 16px; 
            width: 21%; 
            transition: all 0.2s ease;
        }
        .product-card:hover { transform: translateY(-2px); border-color: #cbd5e1; }
        .product-card h4 { margin: 0 0 5px 0; color: #334155; font-size: 14px; font-weight: 600; }
        .tag { font-size: 10px; text-transform: uppercase; color: #94a3b8; font-weight: 700; letter-spacing: 0.5px; }
        .price { color: #475569; font-weight: 700; font-size: 16px; display: block; margin-top: 15px; }
        
        .btn-logout {
            color: #6b7280; 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 13px; 
            background: #f3f4f6; 
            padding: 8px 16px; 
            border-radius: 8px;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: #e5e7eb; color: #1f2937; }
    </style>
</head>
<body>

<div class="nav">
    <span class="nav-logo">min<span>.</span>store</span>
    <div style="font-size: 14px; color: #6b7280; font-weight: 500;">
        user: <strong style="color: #334155;"><?php echo $nombre; ?></strong> (<?php echo strtolower($rol); ?>)
    </div>
    <a href="logout.php" class="btn-logout">Sign Out</a>
</div>

<div class="container">

    <?php if ($rol === "Administrador"): ?>
        <h1>Overview</h1>
        <p class="subtitle">Panel de operaciones y balances generales de hardware</p>
        
        <div class="grid-stats">
            <div class="card-stat" style="border-top: 4px solid #8ba3b4;"> <b>Monthly Revenue</b>
                <p>$<?php echo number_format($ventasMes, 2); ?></p>
            </div>
            <div class="card-stat" style="border-top: 4px solid #a3b899;"> <b>Daily Sales</b>
                <p>$<?php echo number_format($ventasHoy, 2); ?></p>
            </div>
            <div class="card-stat" style="border-top: 4px solid #cbd5e1;"> <b>Staff Members</b>
                <p><?php echo $totalEmpleados; ?> registrados</p>
            </div>
        </div>

        <div class="tables-layout">
            <div class="section-clean">
                <h3>Sales Performance</h3>
                <table>
                    <thead>
                        <tr><th>Asesor</th><th>Despachos</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($vendedores as $v): ?>
                            <tr>
                                <td><strong><?php echo $v['nombre']; ?></strong></td>
                                <td><?php echo $v['ventas']; ?> unidades</td>
                                <td><span class="badge <?php echo ($v['status'] !== 'Online') ? 'muted-green' : ''; ?>"><?php echo $v['status']; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="section-clean">
                <h3>Critical Stock Alert</h3>
                <table>
                    <thead>
                        <tr><th>Componente</th><th>Existencia</th><th>Precio</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($inventario as $i): ?>
                            <tr>
                                <td><?php echo $i['producto']; ?></td>
                                <td style="color: <?php echo ($i['stock'] <= 5) ? '#9f1239' : '#334155'; ?>">
                                    <strong><?php echo $i['stock']; ?> disponibles</strong>
                                </td>
                                <td style="color: #475569; font-weight: 600;">$<?php echo number_format($i['precio'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($rol === "Vendedor"): ?>
        <h1>Sales Terminal</h1>
        <p class="subtitle">Módulo de facturación directa en mostrador</p>
        <div class="action-tile-view">
            <h2>Punto de Venta Activo</h2>
            <p style="color: #94a3b8; max-width: 450px; margin: 0 auto; font-size: 14px; line-height: 1.5;">La terminal se encuentra enlazada. Listo para procesar salidas de componentes y asignación de garantías físicas.</p>
        </div>

    <?php else: ?>
        <h1>Hardware Catalog</h1>
        <p class="subtitle">Selección de componentes premium disponibles para ensamble</p>
        
        <div class="products-grid">
            <?php foreach($inventario as $i): ?>
                <div class="product-card">
                    <span class="tag">#<?php echo $i['tag']; ?></span>
                    <h4><?php echo $i['producto']; ?></h4>
                    <span class="price">$<?php echo number_format($i['precio'], 2); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>