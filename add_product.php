<?php 
session_start(); 
require 'db_config.php';  

if (!isset($_SESSION['seller_id'])) {     
    header("Location: seller_login.php");     
    exit(); 
}

if (isset($_SESSION['estadisticas'])) {
    unset($_SESSION['estadisticas']);
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {     
    $nombre = $_POST['nombre'];     
    $descripcion = $_POST['descripcion'];     
    $cantidad = $_POST['cantidad'];     
    $precio = $_POST['precio'];     
    $imagen_url = $_POST['imagen_url'];
    $costo_produccion = $_POST['costo_produccion'];              


    $stmt = $conn->prepare("SELECT id_puesto FROM puestos WHERE id_vendedor = ?");     
    $stmt->bind_param("i", $_SESSION['seller_id']);     
    $stmt->execute();     
    $result = $stmt->get_result();     
    $puesto = $result->fetch_assoc();          


    $stmt = $conn->prepare("INSERT INTO productos (id_puesto, nombre, descripcion, cantidad, precio, imagen_url, costo_produccion) VALUES (?, ?, ?, ?, ?, ?, ?)");     
    $stmt->bind_param("issidsd", $puesto['id_puesto'], $nombre, $descripcion, $cantidad, $precio, $imagen_url, $costo_produccion);          

    if ($stmt->execute()) {         
        $success = "Producto agregado exitosamente!";
        header("Location: seller_dashboard.php");    
    } else {         
        $error = "Error al agregar el producto: " . $conn->error;     
    } 
} 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <style>
        :root {
            --Verde-planta: #3E5F4B;
            --Marrón-crema: #BFA27A;
            --Blanco-crema: #F9F6F0;
            --Dorado-suave: #C6A15B;
            --Azul-grisáceo: #8CAFB9;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .logo-section {
            background-color: var(--Marrón-crema);
            padding: 20px;
            text-align: center;
        }

        .logo img {
            height: 150px;
        }

        .main-content {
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
        .titulo-agg {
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
            background-color: var(--Marrón-crema);
            color: var(--Blanco-crema);
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <section class="logo-section">
            <div class="logo">
                <img src="logo2.png" alt="Logo de Marketplace">
            </div>
        </section>

        <main class="main-content">
            <div class="form-container">
            <h2 class="titulo-agg">Agregar Nuevo Producto</h2>

                <?php if (isset($success)): ?>
                    <div class="message success"><?php echo $success; ?></div>
                <?php elseif (isset($error)): ?>
                    <div class="message error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto</label>
                        <input type="text" id="nombre" name="nombre" required value="<?php echo $_SESSION['add_product_data']['producto'];?>">
                    </div>

                  <div class="form-group">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3"><?php echo $_SESSION['add_product_data']['descripcion']; ?></textarea>
</div>


                    <div class="form-group">
                        <label for="cantidad">Cantidad Disponible</label>
                        <input type="number" id="cantidad" name="cantidad" min="0" required value="<?php echo $_SESSION['add_product_data']['cantidad'];?>">
                    </div>

                    <div class="form-group">
                        <label for="precio">Precio Unitario</label>
                        <input type="number" id="precio" name="precio" min="0" step="0.01" required value="<?php echo $_SESSION['add_product_data']['precio'];?>">
                    </div>

                    <div class="form-group">
                    <label for="costo_produccion">Costo De Produccion por unidad:</label>
                    <input type="number" id="costo_produccion" name="costo_produccion" min="0" step="0.01" required value="<?php echo $_SESSION['add_product_data']['costo_produccion'];?>">
                    </div>

                    <div class="form-group">
                        <label for="imagen_url">URL de la Imagen</label>
                        <input type="url" id="imagen_url" name="imagen_url" placeholder="https://ejemplo.com/imagen.jpg">
                    </div>

                    <button type="submit" class="btn">Agregar Producto</button>
                </form>

                <p style="text-align: center; margin-top: 15px;">
                <button type="button" class="btnv" onclick="location.href='seller_dashboard.php'">Volver al Panel</button>
                </p>
            </div>
        </main>

        <footer>
            <p>Piesero con información de contacto del sitio</p>
        </footer>
    </div>
</body>
</html>
