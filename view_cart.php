<?php
session_start();


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if (isset($_POST['action'])) {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if ($_POST['action'] == 'remove') {

        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['product_id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
    
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    } 
    else if ($_POST['action'] == 'update') {
        $quantity = (int)$_POST['quantity'];

        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $item['quantity'] = max(1, $quantity);
                break;
            }
        }
    }
    

    header('Location: view_cart.php');
    exit;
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
    <title>Carrito de Compras - Marketplace</title>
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
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .cart-table th, .cart-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .cart-table th {
            background-color: #BFA27A;
            color: white;
        }
        .cart-table tr:hover {
            background-color: #f5f5f5;
        }
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #3E5F4B;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-danger {
            background-color: #d9534f;
        }
        .btn-primary {
            background-color: #C6A15B;
        }
        .quantity-input {
            width: 50px;
            padding: 5px;
            text-align: center;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
        }
        .total-section .total {
            font-weight: bold;
            color: #3E5F4B;
            font-size: 24px;
        }
        .actions {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .empty-cart {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Carrito de Compras</h1>
        </div>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <h2>Tu carrito está vacío</h2>
                <p>Agrega productos para continuar con tu compra</p>
                <a href="marketplace.php" class="btn btn-primary">Seguir comprando</a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Puesto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center;">
                                    <div style="margin-right: 10px;">
                                        <img src="<?php echo $item['image'] ?? 'default_product.jpg'; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-img">
                                    </div>
                                    <div>
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($item['stall_name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <form method="post" style="display: flex; align-items: center;">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                    <button type="submit" class="btn" style="margin-left: 5px;">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total-section">
                <p>Total: <span class="total">$<?php echo number_format($total, 2); ?></span></p>
            </div>
            
            <div class="actions">
                <a href="marketplace.php" class="btn">Seguir comprando</a>

<a href="<?php echo !isset($_SESSION['buyer_id']) ? 'buyer_login.php' : 'checkout.php'; ?>" class="btn btn-primary">
  Proceder al pago
</a>

            </div>
        <?php endif; ?>
    </div>
</body>
</html>
