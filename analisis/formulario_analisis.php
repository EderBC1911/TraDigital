<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis de Rentabilidad - Tienda en Línea</title>
    <style>
        body {
            font-family: "Montserrat", sans-serif;
            min-height: 100vh;
            background-color: #f9f6f0;
            color: #3e5f4b;
            padding: 20px;
        }
        .form-container {
            max-width: 480px;
            margin: 40px auto 0 auto;
            background: #fff;
            border-radius: 25px;
            border: 2px solid #c6a15b;
            box-shadow: 0 6px 24px rgba(62, 95, 75, 0.08);
            padding: 36px 28px 28px 28px;
        }
        h1 {
            color: #3e5f4b;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 32px;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
            color: #3e5f4b;
            font-weight: bold;
        }
        .form-control, textarea {
            width: 100%;
            padding: 13px 12px;
            font-size: 16px;
            border: 2px solid #c6a15b;
            border-radius: 12px;
            background: #f9f6f0;
            color: #3e5f4b;
            margin-bottom: 8px;
            transition: border-color 0.2s;
            box-sizing: border-box;
            resize: none;
        }
        .form-control:focus, textarea:focus {
            outline: none;
            border-color: #8cafb9;
            background: #fff;
        }
        .form-text {
            color: #8cafb9;
            font-size: 14px;
            margin-bottom: 10px;
            margin-left: 2px;
        }
        .btn-primary {
            background-color: #3e5f4b;
            color: #fff;
            border: none;
            border-radius: 15px;
            font-weight: bold;
            font-size: 16px;
            padding: 13px 32px;
            margin-top: 10px;
            margin-bottom: 8px;
            transition: background 0.3s, color 0.3s;
            box-shadow: 0 4px 10px rgba(62,95,75,0.07);
            cursor: pointer;
            display: block;
            width: 100%;
        }
        .btn-primary:hover {
            background-color: #8cafb9;
            color: #3e5f4b;
        }
        @media (max-width: 600px) {
            .form-container {
                max-width: 98vw;
                padding: 16px 5vw;
            }
            h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Análisis de Rentabilidad</h1>
        <form action="analizar.php" method="post">
            <div class="mb-3">
                <label for="nombre">Nombre del producto:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="descripcion">Descripción del producto:</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                <div class="form-text">Proporcione una descripción detallada para obtener un precio de mercado más preciso.</div>
            </div>
            <div class="mb-3">
                <label for="costo_produccion">Costo de producción (COP):</label>
                <input type="number" class="form-control" id="costo_produccion" name="costo_produccion" required min="1" step="1">
                <div class="form-text">Ingrese el costo de producción por unidad en pesos colombianos.</div>
            </div>
            <div class="mb-3">
                <label for="cantidad">Cantidad estimada de venta:</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" required min="1" step="1">
                <div class="form-text">Ingrese la cantidad estimada de unidades a vender.</div>
            </div>
            <button type="submit" class="btn-primary">Analizar Rentabilidad</button>
        </form>
    </div>
</body>
</html>
