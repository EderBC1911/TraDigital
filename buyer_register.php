<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $password = $_POST['password'];
    

    $stmt = $conn->prepare("SELECT id_comprador FROM compradores WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error = "Este correo ya está registrado.";
    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);


        $stmt = $conn->prepare("INSERT INTO compradores (nombre, apellido, email, telefono, direccion, password, fecha_registro) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssss", $nombre, $apellido, $email, $telefono, $direccion, $password_hash);
        
        if ($stmt->execute()) {
            $_SESSION['buyer_id'] = $conn->insert_id; 
            header("Location: buyer_login.php"); 
            exit();
        } else {
            $error = "Error al registrar el comprador.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Comprador</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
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
        .main-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
        .register-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 350px;
            margin: auto;
        }
        .register-container h2 {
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
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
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
    <div class="main-container">
        <section class="logo-section">
            <div class="logo">
                <img src="logo2.png" alt="Logo de TraDigital">
            </div>
        </section>

        <div class="register-container">
            <h2>Registro - Comprador</h2>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" required>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">Registrarse</button>
            </form>

            <div class="login-link">
                ¿Ya tienes cuenta? <br><br>
                <a href="buyer_login.php">Iniciar sesión</a>
            </div>
            <div class="login-link">
                <a href="index.php" class="back-to-home">Volver al Inicio</a>
            </div>
        </div>

        <footer>
            <p>© 2025 Marketplace</p>
        </footer>
    </div>
</body>
</html>
