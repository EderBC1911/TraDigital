<?php
session_start();
require 'db_config.php';


if (!isset($_SESSION['buyer_id'])) {

    header('Location: login.php?redirect=checkout.php');
    exit;
}


if (empty($_SESSION['cart'])) {
    header('Location: view_cart.php');
    exit;
}


$buyer_id = $_SESSION['buyer_id'];
$stmt = $conn->prepare("SELECT * FROM compradores WHERE id_comprador = ?");
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$buyer = $stmt->get_result()->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stall_products = [];
    foreach ($_SESSION['cart'] as $item) {
        $stall_id = $item['stall_id'];
        if (!isset($stall_products[$stall_id])) {
            $stall_products[$stall_id] = [];
        }
        $stall_products[$stall_id][] = $item;
    }
    

    $conn->begin_transaction();
    
    try {
 
        foreach ($stall_products as $stall_id => $products) {

            $stmt = $conn->prepare("INSERT INTO pedidos (id_comprador, id_puesto, estado) VALUES (?, ?, 'pendiente')");
            $stmt->bind_param("ii", $buyer_id, $stall_id);
            $stmt->execute();
            

            $order_id = $conn->insert_id;
            

            foreach ($products as $product) {
                $product_id = $product['product_id'];
                $quantity = $product['quantity'];
                $price = $product['price'];
                
                $stmt = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);
                $stmt->execute();
                

                $stmt = $conn->prepare("UPDATE productos SET cantidad = cantidad - ? WHERE id_producto = ?");
                $stmt->bind_param("ii", $quantity, $product_id);
                $stmt->execute();
            }
        }
        

        $conn->commit();
        

        unset($_SESSION['cart']);
        

        header('Location: order_confirmation.php');
        exit;
    } catch (Exception $e) {

        $conn->rollback();
        $error_message = "Error al procesar el pedido: " . $e->getMessage();
    }
}


$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Marketplace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F9F6F0;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #3E5F4B;
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .checkout-container {
            display: flex;
            gap: 20px;
        }
        .checkout-form {
            flex: 1;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .order-summary {
            width: 350px;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            align-self: flex-start;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #3E5F4B;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            background-color: #3E5F4B;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }
        .btn-primary {
            background-color: #C6A15B;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px solid #3E5F4B;
            font-weight: bold;
            font-size: 18px;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
            }
            .order-summary {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Finalizar Compra</h1>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="checkout-form">
                <h2>Información de Entrega</h2>
                <form method="post" action="">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($buyer['nombre']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($buyer['apellido']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($buyer['email']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($buyer['telefono']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="direccion">Dirección de Entrega</label>
                        <textarea id="direccion" name="direccion" required><?php echo htmlspecialchars($buyer['direccion']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="notas">Notas adicionales (opcional)</label>
                        <textarea id="notas" name="notas"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Confirmar Pedido</button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Resumen del Pedido</h2>
                
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="summary-item">
                        <div>
                            <strong><?php echo htmlspecialchars($item['product_name']); ?></strong> x <?php echo $item['quantity']; ?>
                            <div><?php echo htmlspecialchars($item['stall_name']); ?></div>
                        </div>
                        <div>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
                
                <div class="summary-total">
                    <div>Total</div>
                    <div>$<?php echo number_format($total, 2); ?></div>
                </div>
                
                <div style="margin-top: 20px;">
                    <a href="view_cart.php" class="btn">Volver al Carrito</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
