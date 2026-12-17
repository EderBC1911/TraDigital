<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}


$stmt = $conn->prepare("
    SELECT v.*, p.* 
    FROM vendedores v
    JOIN puestos p ON v.id_vendedor = p.id_vendedor
    WHERE v.id_vendedor = ?
");
$stmt->bind_param("i", $_SESSION['seller_id']);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: seller_dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $nombre_puesto = $_POST['nombre_puesto'];
    $ubicacion = $_POST['ubicacion'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $logo_url = $_POST['logo_url'];

    $stmt = $conn->prepare("UPDATE vendedores SET nombre = ?, apellido = ?, email = ?, telefono = ? WHERE id_vendedor = ?");
    $stmt->bind_param("ssssi", $nombre, $apellido, $email, $telefono, $_SESSION['seller_id']);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE puestos SET nombre_puesto = ?, ubicacion = ?, categoria = ?, descripcion = ?, logo_url = ? WHERE id_vendedor = ?");
    $stmt->bind_param("sssssi", $nombre_puesto, $ubicacion, $categoria, $descripcion, $logo_url, $_SESSION['seller_id']);

    if ($stmt->execute()) {
        $success = "Información actualizada exitosamente!";
        $data = array_merge($data, [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'email' => $email,
            'telefono' => $telefono,
            'nombre_puesto' => $nombre_puesto,
            'ubicacion' => $ubicacion,
            'categoria' => $categoria,
            'descripcion' => $descripcion,
            'logo_url' => $logo_url
        ]);
    } else {
        $error = "Error al actualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Información del Puesto</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .root {
            --Verde-planta: #3E5F4B;
            --Marrón-crema: #BFA27A;
            --Blanco-crema: #F9F6F0;
            --Dorado-suave: #C6A15B;
            --Azul-grisáceo: #8CAFB9;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background-color: #F9F6F0;
        }

        header {
            background-color: #BFA27A;
            text-align: center;
            padding: 20px;
        }

        header img {
            height: 150px;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        footer {
            background-color: #BFA27A;
            color: #F9F6F0;
            text-align: center;
            padding: 10px;
        }

        .edit-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
        }

        .edit-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #3E5F4B;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 8px;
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

        .btn {
            background-color: #C6A15B;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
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
            margin-top: 10px;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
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

        a {
            text-decoration: none;
            color: #4CAF50;
        }
    </style>
</head>
<body>
    <header>
        <img src="logo2.png" alt="Logo de Marketplace">
    </header>

    <main>
        <div class="edit-container">
            <h2>Editar Información del Puesto</h2>

            <?php if (isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php elseif (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <h3>Información del Vendedor</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($data['nombre']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($data['apellido']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($data['telefono']); ?>" required>
                    </div>
                </div>

                <h3>Información del Puesto</h3>
                <div class="form-group">
                    <label for="nombre_puesto">Nombre del Puesto</label>
                    <input type="text" id="nombre_puesto" name="nombre_puesto" value="<?php echo htmlspecialchars($data['nombre_puesto']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="ubicacion">Ubicación Física</label>
                    <input type="text" id="ubicacion" name="ubicacion" value="<?php echo htmlspecialchars($data['ubicacion']); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="categoria">Categoría</label>
                        <select id="categoria" name="categoria" required>
                            <option value="Alimentos" <?php if ($data['categoria'] == 'Alimentos') echo 'selected'; ?>>Alimentos</option>
                            <option value="Ropa" <?php if ($data['categoria'] == 'Ropa') echo 'selected'; ?>>Ropa</option>
                            <option value="Electrónicos" <?php if ($data['categoria'] == 'Electrónicos') echo 'selected'; ?>>Electrónicos</option>
                            <option value="Hogar" <?php if ($data['categoria'] == 'Hogar') echo 'selected'; ?>>Hogar</option>
                            <option value="Otros" <?php if ($data['categoria'] == 'Otros') echo 'selected'; ?>>Otros</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="logo_url">URL del Logo</label>
                        <input type="url" id="logo_url" name="logo_url" value="<?php echo htmlspecialchars($data['logo_url']); ?>" placeholder="https://ejemplo.com/logo.png">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción del Puesto</label>
                    <textarea id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($data['descripcion']); ?></textarea>
                </div>

                <button type="submit" class="btn">Guardar Cambios</button>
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
