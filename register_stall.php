<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    

    $nombre_puesto = $_POST['nombre_puesto'];
    $ubicacion = $_POST['ubicacion'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $logo_url = $_POST['logo_url'];
    

    $conn->begin_transaction();
    
    try {
 
        $stmt = $conn->prepare("INSERT INTO vendedores (nombre, apellido, email, telefono, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $apellido, $email, $telefono, $password);
        $stmt->execute();
        $seller_id = $stmt->insert_id;
        

        $stmt = $conn->prepare("INSERT INTO puestos (id_vendedor, nombre_puesto, ubicacion, categoria, descripcion, logo_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $seller_id, $nombre_puesto, $ubicacion, $categoria, $descripcion, $logo_url);
        $stmt->execute();
        
        $conn->commit();
        

        $success = "¡Registro exitoso! Ahora puedes iniciar sesión con tu correo y contraseña.";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error al registrar: " . $e->getMessage();
    }
header("Location: seller_login.php"); 
exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Puesto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
    background-color: #F9F6F0;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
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
            width: 100%;
    background-color: #BFA27A;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
        }
        .logo {
            display: inline-block;
            
        }
        .logo img {
            height: 150px;
    vertical-align: middle;
        }
        .register-container {
            margin: 20px;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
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
        .Rbtn {
            background-color: #3E5F4B;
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
        footer {
            background-color: #BFA27A;
            color: #F9F6F0;
            text-align: center;
            padding: 10px;
            width: 100%;
        }
    
    </style>
</head>
<body>
<section class="logo-section">
    <div class="logo">
        <img src="logo2.png" alt="Logo de Marketplace">
    </div>
    
</section>
    <div class="register-container">
        <h2>Registro de Puesto</h2>
        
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
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirmar Contraseña</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
            </div>
            
            <h3>Información del Puesto</h3>
            <div class="form-group">
                <label for="nombre_puesto">Nombre del Puesto</label>
                <input type="text" id="nombre_puesto" name="nombre_puesto" required>
            </div>
            
            <div class="form-group">
                <label for="ubicacion">Ubicación Física</label>
                <input type="text" id="ubicacion" name="ubicacion" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" required>
                        <option value="">Seleccione una categoría</option>
                        <option value="Alimentos">Alimentos</option>
                        <option value="Ropa">Ropa</option>
                        <option value="Electrónicos">Electrónicos</option>
                        <option value="Hogar">Hogar</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="logo_url">URL del Logo</label>
                    <input type="url" id="logo_url" name="logo_url" placeholder="https://ejemplo.com/logo.png">
                </div>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción del Puesto</label>
                <textarea id="descripcion" name="descripcion" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn">Registrar Puesto</button>
            <button  class="Rbtn" onclick="location.href='seller_login.php'">Regresar</button>

        </form>
    </div>

    <script>

        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                alert('Las contraseñas no coinciden');
                e.preventDefault();
            }
        });
    </script>

<footer>
        <p>Piesero con información de contacto del sitio</p>
    </footer>
</body>
</html>