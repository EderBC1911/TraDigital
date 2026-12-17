<?php
session_start();
require 'db_config.php';



$stmt = $conn->prepare("
    SELECT p.*, v.nombre, v.apellido, v.telefono, v.email 
    FROM puestos p
    JOIN vendedores v ON p.id_vendedor = v.id_vendedor
    WHERE p.id_puesto = ?
");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$stall = $stmt->get_result()->fetch_assoc();

if (!$stall) {
    header("Location: marketplace.php");
    exit();
}


$stmt = $conn->prepare("SELECT * FROM productos WHERE id_puesto = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($stall['nombre_puesto']); ?> - Productos</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>

        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background-color: #F9F6F0;
        }

        .container {
            flex: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .logo-section {
            text-align: center;
            padding: 15px;
            background-color: #BFA27A;
        }

        .logo {
            display: inline-block;
            background-color: #BFA27A;
            border-radius: 20px;
        }

        .logo img {
            height: 150px;
            vertical-align: middle;
        }

        .user-session {
            color: white;
            margin-top: 10px;
            font-size: 14px;
        }

        .stall-header {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            min-height: 200px;
        }

        .stall-logo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 20px;
        }

        .stall-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stall-name {
            margin: 0;
            color: #C6A15B;
        }

        .stall-category {
            display: inline-block;
            background-color: #8CAFB9;
            color: #F9F6F0;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            margin: 5px 0;
        }

        .stall-description {
            margin-top: 10px;
            font-size: 14px;
            max-height: 45px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .seller-info {
            margin-top: 10px;
            font-size: 14px;
        }

        .products-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 20px;
            padding-bottom: 20px;
        }

        .product-card {
            background-color: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            flex: 0 0 250px;
            display: flex;
            flex-direction: column;
            height: 500px;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-name {
            margin: 0;
            color: #333;
            font-weight: bold;
        }

        .product-price {
            color: #3E5F4B;
            font-weight: bold;
            margin: 10px 0;
        }

        .product-stock {
            color: #666;
            font-size: 14px;
        }

        .product-description {
            font-size: 13px;
            flex-grow: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 40px;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .quantity-input {
            width: 60px;
            padding: 8px;
        }

        .order-btn {
            background-color: #C6A15B;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 15px;
        }

        .vorder-btn {
            background-color: #C6A15B;
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 3px;
            cursor: pointer;
            margin-bottom: 10px;
        }

        .order-summary {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
            border: 1px solid #eee;
        }

        .order-summary h3 {
            margin-bottom: 15px;
            color: #333;
        }

        #totalAmount {
            color: #BFA27A;
            font-weight: bold;
        }

        footer {
            background-color: #BFA27A;
            color: #F9F6F0;
            text-align: center;
            padding: 10px;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <section class="logo-section">
        <div class="logo">
            <img src="logo2.png" alt="Logo de TraDigital">
        </div>
        <p class="user-session">Sesión activa como: <?php echo htmlspecialchars($_SESSION['nombre_comprador'] ?? 'Comprador'); ?></p>
    </section>

    <div class="container">
        <button class="vorder-btn" onclick="location.href='marketplace.php'">Volver al Marketplace</button>

        <div class="stall-header">
            <?php if (!empty($stall['logo_url'])): ?>
                <img src="<?php echo htmlspecialchars($stall['logo_url']); ?>" alt="Logo del puesto" class="stall-logo">
            <?php else: ?>
                <div class="stall-logo" style="background-color: #eee; display: flex; align-items: center; justify-content: center;">
                    <span>Sin logo</span>
                </div>
            <?php endif; ?>

            <div class="stall-info">
                <div>
                    <h1 class="stall-name"><?php echo htmlspecialchars($stall['nombre_puesto']); ?></h1>
                    <span class="stall-category"><?php echo htmlspecialchars($stall['categoria']); ?></span>
                    <p class="stall-description"><?php echo htmlspecialchars($stall['descripcion']); ?></p>
                </div>
                <div class="seller-info">
                    <p><strong>Vendedor:</strong> <?php echo htmlspecialchars($stall['nombre'] . ' ' . $stall['apellido']); ?></p>
                    <p><strong>Contacto:</strong> <?php echo htmlspecialchars($stall['telefono'] . ' | ' . $stall['email']); ?></p>
                    <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($stall['ubicacion']); ?></p>
                </div>
            </div>
        </div>

        <h2>Productos Disponibles</h2>

        <form method="POST" action="order_form.php?id=<?php echo $_GET['id']; ?>" id="orderForm">
            <div class="products-container">
                <?php while ($product = $products->fetch_assoc()): ?>
                    <div class="product-card">
                        <?php if (!empty($product['imagen_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['imagen_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['nombre']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <div class="product-image" style="background-color: #eee; display: flex; align-items: center; justify-content: center;">
                                <span>Sin imagen</span>
                            </div>
                        <?php endif; ?>

                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['nombre']); ?></h3>
                            <p class="product-price">$<?php echo number_format($product['precio'], 2); ?></p>
                            <p class="product-stock">Disponibles: <?php echo htmlspecialchars($product['cantidad']); ?></p>
                            <p class="product-description"><?php echo htmlspecialchars($product['descripcion']); ?></p>

                            <div class="quantity-selector">
                                <label>Cantidad:</label>
                                <input type="number" 
                                       name="products[<?php echo $product['id_producto']; ?>][quantity]" 
                                       class="quantity-input" 
                                       min="0" 
                                       max="<?php echo $product['cantidad']; ?>" 
                                       value="0"
                                       onchange="updateTotal()">
                                <input type="hidden" name="products[<?php echo $product['id_producto']; ?>][name]" value="<?php echo htmlspecialchars($product['nombre']); ?>">
                                <input type="hidden" name="products[<?php echo $product['id_producto']; ?>][price]" value="<?php echo $product['precio']; ?>">
                                <input type="hidden" name="products[<?php echo $product['id_producto']; ?>][image]" value="<?php echo htmlspecialchars($product['imagen_url']); ?>">
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="order-summary">
                <h3>Total: $ <span id="totalAmount">0.00</span></h3>
                <button type="submit" class="order-btn">Encargar productos seleccionados</button>
            </div>
        </form>
    </div>

    <footer>
        <p>Piesero con información de contacto del sitio</p>
    </footer>

    <script>
        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.quantity-input').forEach(input => {
                const price = parseFloat(input.nextElementSibling.nextElementSibling.value);
                const quantity = parseInt(input.value);
                total += price * quantity;
            });
            document.getElementById('totalAmount').textContent = total.toFixed(2);
        }
    </script>
</body>
</html>
