<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['action']) && $_POST['action'] == 'add_to_cart') {
    $product_id = (int)$_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = (float)$_POST['product_price'];
    $stall_id = (int)$_POST['stall_id'];
    $stall_name = $_POST['stall_name'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $product_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = [
            'product_id' => $product_id,
            'product_name' => $product_name,
            'price' => $product_price,
            'quantity' => 1,
            'stall_id' => $stall_id,
            'stall_name' => $stall_name
        ];
    }
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_filter = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "
    SELECT p.*, v.nombre, v.apellido, v.telefono, v.email, pr.id_producto, pr.nombre AS nombre_producto, pr.descripcion AS descripcion_producto, pr.precio, pr.imagen_url AS imagen_producto
    FROM puestos p 
    JOIN vendedores v ON p.id_vendedor = v.id_vendedor
    LEFT JOIN productos pr ON p.id_puesto = pr.id_puesto
    WHERE 1=1
";

$params = [];
$types = '';

if (!empty($category_filter)) {
    $sql .= " AND p.categoria = ?";
    $params[] = $category_filter;
    $types .= 's';
}

if (!empty($search_filter)) {
    $sql .= " AND (p.nombre_puesto LIKE ? OR p.descripcion LIKE ?)";
    $params[] = "%$search_filter%";
    $params[] = "%$search_filter%";
    $types .= 'ss';
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$all_rows = $result->fetch_all(MYSQLI_ASSOC);

$stalls = [];
foreach ($all_rows as $row) {
    $id_puesto = $row['id_puesto'];
    if (!isset($stalls[$id_puesto])) {
        $stalls[$id_puesto] = [
            'id_puesto' => $row['id_puesto'],
            'nombre_puesto' => $row['nombre_puesto'],
            'categoria' => $row['categoria'],
            'descripcion' => $row['descripcion'],
            'logo_url' => $row['logo_url'],
            'ubicacion' => $row['ubicacion'],
            'vendedor' => [
                'nombre' => $row['nombre'],
                'apellido' => $row['apellido'],
                'telefono' => $row['telefono'],
                'email' => $row['email'],
            ],
            'productos' => []
        ];
    }
    if (!empty($row['id_producto'])) {
        $stalls[$id_puesto]['productos'][] = [
            'id_producto' => $row['id_producto'],
            'nombre_producto' => $row['nombre_producto'],
            'descripcion_producto' => $row['descripcion_producto'],
            'precio' => $row['precio'],
            'imagen_producto' => $row['imagen_producto']
        ];
    }
}

$categories_query = $conn->query("SELECT DISTINCT categoria FROM puestos");
$categories = $categories_query->fetch_all(MYSQLI_ASSOC);

$nombre_usuario = '';
if (isset($_SESSION['buyer_id'])) {
    $stmt_user = $conn->prepare("SELECT nombre FROM compradores WHERE id_comprador = ?");
    $stmt_user->bind_param("i", $_SESSION['buyer_id']);
    $stmt_user->execute();
    $res_user = $stmt_user->get_result();
    if ($res_user->num_rows > 0) {
        $row = $res_user->fetch_assoc();
        $nombre_usuario = $row['nombre'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - Compradores</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F9F6F0;
            margin: 0;
            padding: 0;
        }
        .root {
            --Verde-planta: #3E5F4B;
            --Marrón-crema: #BFA27A;
            --Blanco-crema: #F9F6F0;
            --Dorado-suave: #C6A15B;
            --Azul-grisáceo: #8CAFB9;
        }
        .logo-section {
            position: relative;
            text-align: center;
            background-color: #BFA27A;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo img {
            height: 150px;
        }
        .logout-btn {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: #F9F6F0;
            color: #3E5F4B;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .container {
            max-width: 1200px;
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
        .filter-section {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .stalls-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .stall-card {
            background-color: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            display: flex;
            flex-direction: row;
            width: 100%;
        }
        .stall-card:hover {
            transform: translateY(-5px);
        }
        .stall-info-container {
            flex: 0 0 30%;
            display: flex;
            flex-direction: column;
        }
        .stall-logo {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .stall-info {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .stall-name {
            margin: 0;
            color: #3E5F4B;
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
            color: #666;
            font-size: 14px;
            margin: 10px 0 15px 0;
            flex-grow: 1;
        }
        .seller-info {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #eee;
            font-size: 13px;
        }
        .seller-info p {
            margin: 3px 0;
        }
        .view-products-btn {
            display: inline-block;
            background-color: #C6A15B;
            color: white;
            text-align: center;
            padding: 8px 12px;
            border-radius: 3px;
            text-decoration: none;
            margin-top: 10px;
            font-weight: bold;
            align-self: flex-start;
        }
        .stall-products-container {
            flex: 0 0 70%;
            padding: 15px;
        }
        .stall-products-carousel-container {
            position: relative;
            overflow: hidden;
            padding: 0 40px;
        }
        .products-carousel {
            display: flex;
            transition: transform 0.5s;
            gap: 15px;
        }
        .product-card {
            background-color: #F9F6F0;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s;
            position: relative;
            flex: 0 0 calc(33.333% - 10px);
            min-width: calc(33.333% - 10px);
            box-sizing: border-box;
        }
        .product-card:hover {
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .product-card img {
            max-width: 100%;
            height: 120px;
            object-fit: contain;
            border-radius: 4px;
            margin-bottom: 8px;
        }
        .product-card h4 {
            margin: 5px 0;
            font-size: 16px;
            color: #3E5F4B;
        }
        .product-card p {
            margin: 5px 0;
            font-size: 13px;
            color: #555;
            min-height: 38px;
        }
        .product-card .price {
            font-weight: bold;
            color: #C6A15B;
            margin-top: 5px;
        }
        .add-to-cart {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #3E5F4B;
            color: white;
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .add-to-cart:hover {
            background-color: #C6A15B;
        }
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #3E5F4B;
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 2;
            font-size: 22px;
        }
        .carousel-btn.prev { left: 0; }
        .carousel-btn.next { right: 0; }
        .carousel-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .cart-icon {
            position: fixed;
            top: 20px;
            right: 80px;
            background-color: #3E5F4B;
            color: white;
            padding: 10px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #C6A15B;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        footer {
            background-color: #BFA27A;
            color: #F9F6F0;
            text-align: center;
            padding: 10px;
            margin-top: 40px;
        }
        .seller-link {
            position: absolute;
            top: 85%;
            transform: translateY(-50%);
            background-color: #3E5F4B;
            color: #F9F6F0;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .seller-link:hover {
            background-color: #C6A15B;
        }
        .seller-link i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
<section class="logo-section">
    <div class="logo">
        <img src="logo2.png" alt="Logo de Marketplace">
    </div>
    <a href="seller_login.php" class="seller-link">
        <i class="fas fa-store"></i> Vender
    </a>
    <?php if (!empty($nombre_usuario)): ?>
        <form method="post" action="logout.php">
            <a href="mis_pedidos.php" style="margin-left: 30px;">Ver Mis Pedidos</a>
            <button class="logout-btn" type="submit">Cerrar sesión</button>
        </form>
    <?php else: ?>
        <button class="logout-btn" onclick="location.href='buyer_login.php'">Iniciar Sesion</button>
    <?php endif; ?>
</section>

<div class="cart-icon" onclick="location.href='view_cart.php'">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-count"><?php echo $cart_count; ?></span>
</div>

<h3 style="text-align:center;">
    <?php if (!empty($nombre_usuario)): ?>
        ¡Hola <?php echo htmlspecialchars($nombre_usuario); ?>! Explora los mejores puestos disponibles
    <?php else: ?>
        Bienvenido al Marketplace
    <?php endif; ?>
</h3>

<div class="container">
    <div class="header">
        <h1>Marketplace</h1>
        <p>Encuentra los mejores productos locales</p>
    </div>
    <div class="filter-section">
        <form method="GET">
            <div class="filter-controls">
                <select name="category">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['categoria']); ?>"
                            <?php if (isset($_GET['category']) && $_GET['category'] == $category['categoria']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($category['categoria']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="search" placeholder="Buscar puestos..."
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">Filtrar</button>
                <button type="button" onclick="location.href='marketplace.php'">Limpiar</button>
            </div>
        </form>
    </div>
    <div class="stalls-container">
        <?php foreach ($stalls as $stall): ?>
            <div class="stall-card">
                <div class="stall-info-container">
                    <?php if (!empty($stall['logo_url'])): ?>
                        <img src="<?php echo htmlspecialchars($stall['logo_url']); ?>" alt="Logo del puesto" class="stall-logo">
                    <?php else: ?>
                        <div class="stall-logo" style="background-color: #eee; display: flex; align-items: center; justify-content: center;">
                            <span>Sin logo</span>
                        </div>
                    <?php endif; ?>
                    <div class="stall-info">
                        <h3 class="stall-name"><?php echo htmlspecialchars($stall['nombre_puesto']); ?></h3>
                        <span class="stall-category"><?php echo htmlspecialchars($stall['categoria']); ?></span>
                        <p class="stall-description"><?php echo htmlspecialchars($stall['descripcion']); ?></p>
                        <div class="seller-info">
                            <p><strong>Vendedor:</strong> <?php echo htmlspecialchars($stall['vendedor']['nombre'] . ' ' . $stall['vendedor']['apellido']); ?></p>
                            <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($stall['ubicacion']); ?></p>
                            <p><strong>Contacto:</strong> <?php echo htmlspecialchars($stall['vendedor']['telefono']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="stall-products-container">
                    <h4>Productos disponibles</h4>
                    <?php if (!empty($stall['productos'])): ?>
                        <div class="stall-products-carousel-container">
                            <button class="carousel-btn prev" onclick="moveCarousel(this, -1)">‹</button>
                            <button class="carousel-btn next" onclick="moveCarousel(this, 1)">›</button>
                            <div class="products-carousel" data-position="0">
                                <?php foreach ($stall['productos'] as $product): ?>
                                    <div class="product-card">
                                        <?php if (!empty($product['imagen_producto'])): ?>
                                            <img src="<?php echo htmlspecialchars($product['imagen_producto']); ?>" alt="Producto" />
                                        <?php else: ?>
                                            <div style="background-color: #eee; height: 100px; display: flex; align-items: center; justify-content: center;">
                                                <span>Sin imagen</span>
                                            </div>
                                        <?php endif; ?>
                                        <form method="post" action="">
                                            <input type="hidden" name="action" value="add_to_cart">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id_producto']; ?>">
                                            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['nombre_producto']); ?>">
                                            <input type="hidden" name="product_price" value="<?php echo $product['precio']; ?>">
                                            <input type="hidden" name="stall_id" value="<?php echo $stall['id_puesto']; ?>">
                                            <input type="hidden" name="stall_name" value="<?php echo htmlspecialchars($stall['nombre_puesto']); ?>">
                                            <button type="submit" class="add-to-cart">+</button>
                                        </form>
                                        <h4><?php echo htmlspecialchars($product['nombre_producto']); ?></h4>
                                        <p><?php echo htmlspecialchars($product['descripcion_producto']); ?></p>
                                        <p class="price">$<?php echo htmlspecialchars(number_format($product['precio'], 2)); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p>No hay productos disponibles</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<footer>
    <p>&copy; 2025 Marketplace | Todos los derechos reservados</p>
</footer>
<script>
function moveCarousel(btn, direction) {
    const container = btn.closest('.stall-products-carousel-container');
    const carousel = container.querySelector('.products-carousel');
    const productCount = carousel.children.length;
    const visibleProducts = 3;
    let currentPosition = parseInt(carousel.getAttribute('data-position')) || 0;
    currentPosition += direction * visibleProducts;
    const maxPosition = productCount - visibleProducts;
    if (currentPosition < 0) currentPosition = 0;
    if (currentPosition > maxPosition) currentPosition = maxPosition;
    carousel.style.transform = `translateX(-${currentPosition * (100 / visibleProducts)}%)`;
    carousel.setAttribute('data-position', currentPosition);
    container.querySelector('.prev').disabled = currentPosition === 0;
    container.querySelector('.next').disabled = currentPosition >= maxPosition;
}
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.stall-products-carousel-container').forEach(container => {
        const carousel = container.querySelector('.products-carousel');
        const productCount = carousel ? carousel.children.length : 0;
        const prevBtn = container.querySelector('.prev');
        const nextBtn = container.querySelector('.next');
        if (prevBtn) prevBtn.disabled = true;
        if (nextBtn) nextBtn.disabled = productCount <= 3;
    });
});
</script>
</body>
</html>
