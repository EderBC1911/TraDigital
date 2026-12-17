<?php
session_start();
require 'db_config.php';


if (!isset($_SESSION['buyer_id'])) {
    $_SESSION['error'] = "No estás logueado. Por favor, inicia sesión.";
    header("Location: login.php");
    exit();
}


$comprador_id = $_SESSION['buyer_id'];
$stmt = $conn->prepare("SELECT nombre, apellido, email, telefono, direccion FROM compradores WHERE id_comprador = ?");
$stmt->bind_param("i", $comprador_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $comprador = $result->fetch_assoc();
} else {
    $_SESSION['error'] = "No se encontró información de tu cuenta.";
    header("Location: marketplace.php");
    exit();
}


if (!empty($_POST['products'])) {
    $selectedProducts = [];
    $total = 0.00;
    
    foreach ($_POST['products'] as $id => $product) {
        if ((int)$product['quantity'] > 0) {
            $selectedProducts[$id] = [
                'name' => htmlspecialchars($product['name']),
                'price' => (float)$product['price'],
                'quantity' => (int)$product['quantity'],
                'image' => filter_var($product['image'] ?? '', FILTER_SANITIZE_URL)
            ];
            $total += (float)$product['price'] * (int)$product['quantity'];
        }
    }
    
    if (empty($selectedProducts)) {
        $_SESSION['error'] = "Debes seleccionar al menos un producto";
        header("Location: stall_products.php?id=".($_GET['id'] ?? ''));
        exit();
    }
    

    $stmt = $conn->prepare("SELECT id_puesto FROM puestos WHERE id_puesto = ?");
    $puesto_id = (int)$_GET['id'];
    $stmt->bind_param("i", $puesto_id);
    $stmt->execute();
    
    if (!$stmt->get_result()->num_rows) {
        $_SESSION['error'] = "El puesto seleccionado no existe";
        header("Location: marketplace.php");
        exit();
    }
    
    $_SESSION['current_order'] = [
        'products' => $selectedProducts,
        'total' => $total,
        'stall_id' => $puesto_id
    ];
} else {
    $selectedProducts = $_SESSION['current_order']['products'] ?? [];
    $total = $_SESSION['current_order']['total'] ?? 0.00;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    $error = null;
    
  
    $required = ['nombre', 'apellido', 'email', 'telefono', 'direccion'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $error = "El campo ".ucfirst($field)." es obligatorio";
            break;
        }
    }
    
    if (!$error) {
        $conn->begin_transaction();
        try {

            $nombre = htmlspecialchars($_POST['nombre'] ?? $comprador['nombre']);
            $apellido = htmlspecialchars($_POST['apellido'] ?? $comprador['apellido']);
            $email = filter_var($_POST['email'] ?? $comprador['email'], FILTER_SANITIZE_EMAIL);
            $telefono = htmlspecialchars($_POST['telefono'] ?? $comprador['telefono']);
            $direccion = htmlspecialchars($_POST['direccion'] ?? $comprador['direccion']);
            

            if ($nombre !== $comprador['nombre'] || $apellido !== $comprador['apellido'] || $email !== $comprador['email'] || $telefono !== $comprador['telefono'] || $direccion !== $comprador['direccion']) {

                $stmt = $conn->prepare("UPDATE compradores SET nombre = ?, apellido = ?, email = ?, telefono = ?, direccion = ? WHERE id_comprador = ?");
                $stmt->bind_param("sssssi", $nombre, $apellido, $email, $telefono, $direccion, $comprador_id);
                $stmt->execute();
            }

        
            $puesto_id = $_SESSION['current_order']['stall_id'];
            $stmt = $conn->prepare("INSERT INTO pedidos (id_comprador, id_puesto) VALUES (?, ?)");
            $stmt->bind_param("ii", $comprador_id, $puesto_id);
            $stmt->execute();
            $pedido_id = $stmt->insert_id;

           
            foreach ($_SESSION['current_order']['products'] as $product_id => $product) {
                $cantidad = $product['quantity'];
                $precio = $product['price'];
                
              
                $stmt = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $pedido_id, $product_id, $cantidad, $precio);
                $stmt->execute();
                
               
                $stmt = $conn->prepare("UPDATE productos SET cantidad = cantidad - ? WHERE id_producto = ?");
                $stmt->bind_param("ii", $cantidad, $product_id);
                $stmt->execute();
            }

            $conn->commit();
            $_SESSION['order_success'] = true;
            unset($_SESSION['current_order']);
            header("Location: order_success.php");
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error al procesar el pedido: ".$e->getMessage();
        }
    }
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Pedido</title>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .order-summary {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        .product-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .product-image-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .btn-confirm {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
        }
        .error-message {
            color: #f44336;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #ffebee;
            border-radius: 4px;
        }
        .total-amount {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Confirmar Pedido</h2>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php elseif (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="order-summary">
            <h3>Productos seleccionados:</h3>
            <?php foreach ($selectedProducts as $id => $product): ?>
                <div class="product-item">
                    <div class="product-info">
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?php echo $product['image']; ?>" class="product-image-preview">
                        <?php endif; ?>
                        <div>
                            <h4><?php echo $product['name']; ?></h4>
                            <p>Precio unitario: $<?php echo number_format($product['price'], 2); ?></p>
                        </div>
                    </div>
                    <div>
                        <p><?php echo $product['quantity']; ?> unidades</p>
                        <p><strong>Subtotal: $<?php echo number_format($product['price'] * $product['quantity'], 2); ?></strong></p>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="total-amount">
                <strong>TOTAL: $<?php echo number_format($total, 2); ?></strong>
            </div>
        </div>
        
        <form method="POST">
            <h3>Tus datos:</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input type="text" name="nombre" value="<?php echo $comprador['nombre']; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Apellido *</label>
                    <input type="text" name="apellido" value="<?php echo $comprador['apellido']; ?>" readonly>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?php echo $comprador['email']; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Teléfono *</label>
                    <input type="tel" name="telefono" value="<?php echo $comprador['telefono']; ?>" readonly>
                </div>
            </div>
            
            <div class="form-group">
                <label>Dirección de envío *</label>
                <input name="direccion" value="<?php echo $comprador['direccion']; ?>" readonly>
            </div>

            <button type="submit" name="confirm_order" class="btn-confirm">Confirmar Pedido</button>
        </form>
    </div>
</body>
</html>
