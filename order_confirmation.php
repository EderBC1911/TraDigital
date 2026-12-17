<?php
session_start();


if (!isset($_SESSION['buyer_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Pedido - Marketplace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F9F6F0;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .confirmation-box {
            background-color: white;
            border-radius: 5px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 50px;
        }
        .confirmation-icon {
            font-size: 80px;
            color: #3E5F4B;
            margin-bottom: 20px;
        }
        .confirmation-title {
            font-size: 28px;
            color: #3E5F4B;
            margin-bottom: 20px;
        }
        .confirmation-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #C6A15B;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #a88a4c;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-box">
            <div class="confirmation-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="confirmation-title">¡Pedido Confirmado!</h1>
            <p class="confirmation-message">
                Tu pedido ha sido recibido y está siendo procesado.<br>
                Gracias por comprar en nuestro Marketplace.
            </p>
            <a href="marketplace.php" class="btn">Volver a la Tienda</a>
        </div>
    </div>
</body>
</html>
