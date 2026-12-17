
<?php
session_start();
if (!isset($_SESSION['order_success'])) {
    header("Location: marketplace.php");
    exit();
}


require 'db_config.php';
$pedido = $conn->query("SELECT MAX(id_pedido) as last_id FROM pedidos")->fetch_assoc();
$detalles = $conn->query("
    SELECT p.nombre, dp.cantidad, dp.precio_unitario 
    FROM detalle_pedido dp
    JOIN productos p ON dp.id_producto = p.id_producto
    WHERE dp.id_pedido = ".$pedido['last_id']
);

unset($_SESSION['order_success']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedido Confirmado</title>
    <style>
        .success-container {
            text-align: center;
            padding: 40px;
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .success-icon {
            color: #4CAF50;
            font-size: 72px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✓</div>
        <h2>¡Pedido realizado con éxito!</h2>
        <p>Hemos recibido tu pedido correctamente. El vendedor se pondrá en contacto contigo para coordinar la entrega.</p>
        <a href="marketplace.php" class="btn">Volver al marketplace</a>
    </div>
</body>
</html>