<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['seller_id']) || !isset($_GET['id'])) {
    header("Location: seller_login.php");
    exit();
}


$stmt = $conn->prepare("
    SELECT p.* 
    FROM productos p
    JOIN puestos pu ON p.id_puesto = pu.id_puesto
    WHERE p.id_producto = ? AND pu.id_vendedor = ?
");
$stmt->bind_param("ii", $_GET['id'], $_SESSION['seller_id']);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: seller_dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $imagen_url = $_POST['imagen_url'];
    
    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, cantidad = ?, precio = ?, imagen_url = ? WHERE id_producto = ?");
    $stmt->bind_param("ssidsi", $nombre, $descripcion, $cantidad, $precio, $imagen_url, $_GET['id']);
    
    if ($stmt->execute()) {
        $success = "Producto actualizado exitosamente!";

        $product['nombre'] = $nombre;
        $product['descripcion'] = $descripcion;
        $product['cantidad'] = $cantidad;
        $product['precio'] = $precio;
        $product['imagen_url'] = $imagen_url;
    } else {
        $error = "Error al actualizar el producto: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        .root {
            --Verde-planta: #3E5F4B;
            --Marrón-crema: #BFA27A;
            --Blanco-crema: #F9F6F0;
            --Dorado-suave: #C6A15B;
            --Azul-grisáceo: #8CAFB9;
        }

        .logo-section {
            text-align: center;
            background-color: #BFA27A;
            padding: 20px;
        }

        .logo img {
            height: 150px;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        .titulo-editar {
        color: #3E5F4B;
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
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn {
            background-color: #C6A15B;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        .btnv {
            background-color: #8CAFB9;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .success {
            background-color: #dff0d8;
            color: #3c763d;
        }

        .error {
            background-color: #f2dede;
            color: #a94442;
        }

        footer {
            background-color: #BFA27A;
            color: #F9F6F0;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body>


    <section class="logo-section">
        <div class="logo">
            <img src="logo2.png" alt="Logo de Marketplace">
        </div>
    </section>


    <main>
        <div class="form-container">
        <h2 class="titulo-editar">Editar Producto</h2>
            
            <?php if (isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php elseif (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre del Producto</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($product['nombre']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($product['descripcion']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="cantidad">Cantidad Disponible</label>
                    <input type="number" id="cantidad" name="cantidad" min="0" value="<?php echo htmlspecialchars($product['cantidad']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="precio">Precio Unitario</label>
                    <input type="number" id="precio" name="precio" min="0" step="0.01" value="<?php echo htmlspecialchars($product['precio']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="imagen_url">URL de la Imagen</label>
                    <input type="url" id="imagen_url" name="imagen_url" value="<?php echo htmlspecialchars($product['imagen_url']); ?>" placeholder="https://ejemplo.com/imagen.jpg">
                </div>
                
                <button type="submit" class="btn">Actualizar Producto</button>
            </form>
            
            <p style="text-align: center; margin-top: 15px;">
            <button type="button" class="btnv" onclick="location.href='seller_dashboard.php'">Volver al Panel</button>
            </p>
        </div>
    </main>

    <footer>
        <p>Piesero con información de contacto del sitio</p>
    </footer>

</body>
</html>
