<?php
session_start();
require 'db_config.php'; 

if (!isset($_SESSION['buyer_id']) || empty($_SESSION['buyer_id'])) {
    header('Location: login.php');
    exit;
}

$buyer_id = $_SESSION['buyer_id'];

$sql = "
    SELECT 
        p.id_pedido, 
        DATE_FORMAT(p.fecha_pedido, '%Y-%m-%d %H:%i:%s') as fecha_exacta,
        p.estado, 
        ps.nombre_puesto, 
        pr.nombre AS nombre_producto, 
        dp.cantidad, 
        dp.precio_unitario
    FROM pedidos p
    JOIN puestos ps ON p.id_puesto = ps.id_puesto
    JOIN detalle_pedido dp ON p.id_pedido = dp.id_pedido
    JOIN productos pr ON dp.id_producto = pr.id_producto
    WHERE p.id_comprador = ?
    ORDER BY fecha_exacta DESC, p.id_pedido DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();

$agrupados = [];
while ($row = $result->fetch_assoc()) {
    $id_pedido = $row['id_pedido'];
    if (!isset($agrupados[$id_pedido])) {
        $agrupados[$id_pedido] = [
            'fecha_exacta' => $row['fecha_exacta'],
            'estado' => $row['estado'],
            'tiendas' => []
        ];
    }
    $puesto = $row['nombre_puesto'];
    if (!isset($agrupados[$id_pedido]['tiendas'][$puesto])) {
        $agrupados[$id_pedido]['tiendas'][$puesto] = [
            'productos' => []
        ];
    }
    $agrupados[$id_pedido]['tiendas'][$puesto]['productos'][] = [
        'nombre_producto' => $row['nombre_producto'],
        'cantidad' => $row['cantidad'],
        'precio_unitario' => $row['precio_unitario']
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis pedidos</title>
    <link rel="stylesheet" href="estilos-index.css">
    <style>
    body {
        font-family: "Georgia", "Times New Roman", serif;
        min-height: 100vh;
        background-color: #f4ecd8;
        color: #4e3b1f;
        margin: 0;
        padding: 0;
    }

    .cuenta {
        background-color: #f4ecd8;
        padding: 40px 20px;
        border-radius: 18px;
        margin: 40px auto;
        width: 90%;
        max-width: 1000px;
        color: #4e3b1f;
        border: 4px double #a97c50;
        text-align: center;
        box-shadow: none;
    }

    .cuenta h3 {
        font-size: 28px;
        color: #6b4b23;
        margin-bottom: 18px;
        font-family: 'Georgia', serif;
        letter-spacing: 1px;
    }

    .invoice-container {
        margin-bottom: 60px;
        padding: 25px 10px 35px 10px;
        background: #fffcf5;
        border: 3px solid #a97c50;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(169, 124, 80, 0.08);
        transition: transform 0.3s ease;
        width: 97%;
        margin-left: auto;
        margin-right: auto;
    }

    .invoice-container:hover {
        transform: translateY(-5px) scale(1.01);
        box-shadow: 0 12px 30px rgba(169, 124, 80, 0.11);
    }

    .pedido-table {
        width: 95%;
        margin: 25px auto;
        border-collapse: separate;
        border-spacing: 0;
        background: #f7f1e1;
        border-radius: 12px;
        overflow: hidden;
        border: 3px solid #a97c50;
        box-shadow: none;
        font-family: 'Georgia', serif;
    }

    .pedido-header th {
        padding: 18px;
        font-size: 1.15em;
        font-family: 'Georgia', serif;
        letter-spacing: 1.5px;
        background: #c2a176 !important;
        border-bottom: 3px solid #a97c50;
    }

    .fecha-estado {
        padding: 18px;
        background: #e8d9c0;
        font-size: 1.1em;
        border-bottom: 2px dashed #a97c50;
    }

    .estado-badge {
        padding: 8px 25px;
        border-radius: 15px;
        font-size: 1em;
        letter-spacing: 1px;
        font-weight: bold;
        border: 2px solid #a97c50;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        font-family: 'Georgia', serif;
        display: inline-block;
    }

    .estado-pendiente { background: #e2c290; color: #5b3917; }
    .estado-completado { background: #b6a16b; color: #fff; }
    .estado-cancelado { background: #a97c50; color: #fff; }

    .tienda-table {
        width: 100%;
        margin: 20px 0;
        border-collapse: collapse;
        background: #f7f1e1;
        border: 2px solid #a97c50;
        border-radius: 8px;
        font-family: 'Georgia', serif;
    }

    .tienda-table th {
        background: #d2b48c !important;
        color: #4e3b1f;
        padding: 12px;
        border-bottom: 2px solid #a97c50;
        border-right: 1px solid #a97c50;
        font-size: 1.05em;
        font-family: 'Georgia', serif;
        letter-spacing: 1px;
    }

    .tienda-table th:last-child {
        border-right: none;
    }

    .tienda-table td {
        padding: 12px 8px;
        border-bottom: 1px solid #a97c50;
        border-right: 1px solid #a97c50;
        text-align: center;
        font-size: 1em;
        background: #f7f1e1;
    }

    .tienda-table td:last-child {
        border-right: none;
    }

    .tienda-table tr:last-child td {
        border-bottom: none;
    }

    .total-tienda {
        background: #d2b48c !important;
        color: #4e3b1f;
        font-weight: bold;
        border-top: 2px solid #a97c50;
        font-size: 1.1em;
        letter-spacing: 1px;
    }

    .logo-section {
        text-align: center;
        padding: 15px 0;
        background-color: #bfa27a;
        border-bottom: 3px double #a97c50;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .logo {
        display: inline-block;
        padding: 5px 10px;
        color: white;
        border-radius: 20px;
        font-size: 24px;
        font-weight: bold;
    }

    .logo img {
        height: 90px;
        vertical-align: middle;
        margin-right: 10px;
        border-radius: 10px;
    }

    .btn {
        display: inline-block;
        margin: 25px 0;
        padding: 12px 25px;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        font-size: 1.1em;
        transition: all 0.3s ease;
        cursor: pointer;
        background-color: #a97c50;
        color: white;
        border: 2px solid #a97c50;
        font-family: 'Georgia', serif;
    }

    .btn:hover {
        background-color: #bfa27a;
        color: #4e3b1f;
        border-color: #bfa27a;
    }

    .no-pedidos {
        font-size: 18px;
        margin: 40px 0 0 0;
        color: #a97c50;
    }

    .pedido-id {
        font-weight: bold;
        font-size: 1.15em;
        letter-spacing: 1px;
        display: inline-block;
        margin-right: 15px;
    }
    .pedido-fecha {
        font-size: 1em;
        color: #7a6643;
        display: inline-block;
    }
    </style>
</head>
<body>
    <div class="logo-section">
        <span class="logo">
            <img src="Logo2.png" alt="Logo Marketplace">
        </span>
        <a href="marketplace.php" class="btn seller-btn" style="margin-left:20px;">Volver al Marketplace</a>
    </div>
    <div class="cuenta">
        <h3>Mis pedidos</h3>
        <?php if (empty($agrupados)): ?>
            <p class="no-pedidos">No tienes pedidos realizados.</p>
        <?php else: ?>
            <?php foreach ($agrupados as $id_pedido => $info): ?>
                <div class="invoice-container">
                    <table class="pedido-table">
                        <thead class="pedido-header">
                            <tr>
                                <th colspan="4">
                                    <span class="pedido-id">Pedido #<?= $id_pedido ?></span>
                                    <span class="pedido-fecha"><?= date('d/m/Y H:i:s', strtotime($info['fecha_exacta'])) ?></span>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="4" class="fecha-estado">
                                    Estado actual:
                                    <span class="estado-badge estado-<?= strtolower($info['estado']) ?>">
                                        <?= htmlspecialchars($info['estado']) ?>
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($info['tiendas'] as $nombre_puesto => $datos): ?>
                                <tr>
                                    <td colspan="4">
                                        <table class="tienda-table">
                                            <thead>
                                                <tr>
                                                    <th colspan="4" class="tienda-header">
                                                        <?= htmlspecialchars($nombre_puesto) ?>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Cantidad</th>
                                                    <th>Precio unitario</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $total_tienda = 0;
                                                foreach ($datos['productos'] as $prod): 
                                                    $subtotal = $prod['cantidad'] * $prod['precio_unitario'];
                                                    $total_tienda += $subtotal;
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($prod['nombre_producto']) ?></td>
                                                    <td><?= $prod['cantidad'] ?></td>
                                                    <td>$<?= number_format($prod['precio_unitario'], 2) ?></td>
                                                    <td>$<?= number_format($subtotal, 2) ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <tr class="total-tienda">
                                                    <td colspan="3">Total tienda</td>
                                                    <td>$<?= number_format($total_tienda, 2) ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
