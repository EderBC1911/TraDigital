<?php
require '../db_config.php';

if (!isset($_GET['id_producto'])) {
    die("ID de producto no especificado");
}

$id_producto = filter_var($_GET['id_producto'], FILTER_SANITIZE_NUMBER_INT);

$producto_query = $conn->prepare("
    SELECT p.*, pu.nombre_puesto 
    FROM productos p
    JOIN puestos pu ON p.id_puesto = pu.id_puesto
    WHERE p.id_producto = ?
");
$producto_query->bind_param("i", $id_producto);
$producto_query->execute();
$producto = $producto_query->get_result()->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado");
}

$ventas_query = $conn->prepare("
    SELECT 
        SUM(dp.cantidad) AS unidades_vendidas,
        SUM(dp.cantidad * dp.precio_unitario) AS total_ganado
    FROM detalle_pedido dp
    JOIN pedidos pe ON dp.id_pedido = pe.id_pedido
    WHERE dp.id_producto = ?
    AND pe.id_puesto = ?
");
$ventas_query->bind_param("ii", $id_producto, $producto['id_puesto']);
$ventas_query->execute();
$ventas = $ventas_query->get_result()->fetch_assoc();

$costo = $producto['costo_produccion'] ?? 0;
$precio = $producto['precio'];
$cantidad = $producto['cantidad'];

$ganancia_unitaria = $precio - $costo;
$ganancia_total = $ganancia_unitaria * $cantidad;
$rentabilidad_porcentual = $costo > 0 ? round(($ganancia_unitaria / $costo) * 100, 2) : 0;
$inversion_total = $costo * $cantidad;


$escenarios = [
    'Pesimista' => [
        'cantidad' => round($cantidad * 0.7),
        'precio' => round($precio * 0.95, 2)
    ],
    'Realista' => [
        'cantidad' => $cantidad,
        'precio' => $precio
    ],
    'Optimista' => [
        'cantidad' => round($cantidad * 1.3),
        'precio' => round($precio * 1.05, 2)
    ]
];

foreach ($escenarios as $tipo => &$esc) {
    $esc['inversion_total'] = $costo * $esc['cantidad'];
    $esc['valor_ventas'] = $esc['precio'] * $esc['cantidad'];
    $esc['ganancia_total'] = $esc['valor_ventas'] - $esc['inversion_total'];
    $esc['roi'] = $esc['inversion_total'] > 0 ? round(($esc['ganancia_total'] / $esc['inversion_total']) * 100, 2) : 0;
}
unset($esc);

$unidades_vendidas = $ventas['unidades_vendidas'] ?? 0;
$punto_equilibrio = ($precio > 0) ? ceil($inversion_total / $precio) : 0;
$punto_equilibrio_monetario = $punto_equilibrio * $precio;
$unidades_faltantes = max($punto_equilibrio - $unidades_vendidas, 0);


$labels = array_keys($escenarios);
$ganancias = array_column($escenarios, 'ganancia_total');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Análisis de Producto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f9f6f0; color: #3e5f4b; font-family: "Montserrat", sans-serif; }
        .result-container { max-width: 1000px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 25px; border: 2px solid #c6a15b; box-shadow: 0 6px 24px rgba(62, 95, 75, 0.08);}
        .card { background: #f9f6f0; border: 2px solid #c6a15b; border-radius: 15px; margin-bottom: 25px; box-shadow: 0 4px 18px rgba(62, 95, 75, 0.07);}
        .card-header { background: #3e5f4b !important; color: white !important; border-radius: 12px 12px 0 0 !important; padding: 15px 20px; font-weight: bold;}
        .metric-value { color: #8cafb9; font-size: 1.3rem;}
        th { background: #8cafb9 !important; color: white !important;}
        td { background: #fff !important;}
        .chart-container { background: white; padding: 15px; border-radius: 15px; border: 2px solid #c6a15b; margin: 20px 0;}
    </style>
</head>
<body>
<div class="container result-container">
    <h1 class="text-center mb-4">Análisis de Rentabilidad</h1>

    <div class="card mb-4">
        <div class="card-header">
            <h2 class="h5 mb-0">Datos del Producto</h2>
        </div>
        <div class="card-body row">
            <div class="col-md-6">
                <p><strong>Producto:</strong> <?= htmlspecialchars($producto['nombre']) ?></p>
                <p><strong>Descripción:</strong> <?= htmlspecialchars($producto['descripcion']) ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Costo por unidad:</strong> $<?= number_format($costo, 2) ?> COP</p>
                <p><strong>Precio de venta:</strong> $<?= number_format($precio, 2) ?> COP</p>
                <p><strong>Stock actual:</strong> <?= number_format($cantidad) ?> unidades</p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">Ventas Históricas</div>
                <div class="card-body">
                    <p>Unidades vendidas: <span class="metric-value"><?= number_format($unidades_vendidas) ?></span></p>
                    <p>Total ganado: <span class="metric-value">$<?= number_format($ventas['total_ganado'] ?? 0, 2) ?> COP</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-info text-white">Rentabilidad Actual</div>
                <div class="card-body">
                    <p>Ganancia por unidad: <span class="metric-value">$<?= number_format($ganancia_unitaria, 2) ?> COP</span></p>
                    <p>Rentabilidad: <span class="metric-value"><?= $rentabilidad_porcentual ?>%</span></p>
                    <p>Margen bruto: <span class="metric-value"><?= number_format(($precio > 0 ? ($ganancia_unitaria / $precio) * 100 : 0), 2) ?>%</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark">Recuperación de Inversión</div>
                <div class="card-body">
                    <p><strong>Inversión total:</strong> <span class="metric-value">$<?= number_format($inversion_total, 2) ?> COP</span></p>
                    <p><strong>Unidades mínimas a vender para recuperar la inversión:</strong> <span class="metric-value"><?= number_format($punto_equilibrio) ?> unidades</span></p>
<p><strong>Equivalente a:</strong> <span class="metric-value">$<?= number_format($punto_equilibrio_monetario, 2) ?> COP</span></p>
<p><strong>Unidades faltantes:</strong> <span class="metric-value"><?= number_format($unidades_faltantes) ?></span></p>

                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h2 class="h5 mb-0">Escenarios de Producción y Venta</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Escenario</th>
                            <th>Unidades a producir</th>
                            <th>Precio por unidad</th>
                            <th>Inversión Total</th>
                            <th>Dinero Total a Obtener</th>
                            <th>Ganancia Neta</th>
                            <th>Retorno de la inversión</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($escenarios as $tipo => $esc): ?>
                        <tr class="<?= $tipo == 'Realista' ? 'table-success' : '' ?>">
                            <td><?= $tipo ?></td>
                            <td><?= number_format($esc['cantidad']) ?></td>
                            <td>$<?= number_format($esc['precio'], 2) ?></td>
                            <td>$<?= number_format($esc['inversion_total'], 2) ?></td>
                            <td>$<?= number_format($esc['valor_ventas'], 2) ?></td>
                            <td class="fw-bold <?= $esc['ganancia_total'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                $<?= number_format($esc['ganancia_total'], 2) ?>
                            </td>
                            <td><?= $esc['roi'] ?>%</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="chart-container mt-4" style="height: 300px;">
                <canvas id="escenariosChart"></canvas>
            </div>
            <div class="mt-3 alert alert-info">
                <strong>¿Cómo leer esta tabla?</strong>
                <ul class="mb-0">
                    <li><strong>Inversión Total:</strong> Lo que gastas en producir todas las unidades (Costo por unidad × Unidades)</li>
                    <li><strong>Dinero Total a Obtener:</strong> Lo que recibirías si vendes todas las unidades (Precio × Unidades)</li>
                    <li><strong>Ganancia Neta:</strong> Lo que realmente ganas después de recuperar tu inversión (Dinero Total - Inversión)</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <a href="../seller_dashboard.php" class="btn btn-primary">Volver al Panel</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('escenariosChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Ganancia Neta',
                data: <?= json_encode($ganancias) ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(54, 162, 235, 0.8)'
                ],
                borderColor: [
                    'rgb(255, 99, 132)',
                    'rgb(75, 192, 192)',
                    'rgb(54, 162, 235)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Ganancia: $${context.raw.toLocaleString()} COP`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Pesos Colombianos (COP)' }
                }
            }
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
