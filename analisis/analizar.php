<?php

session_start();

require_once 'helpers/rentabilidad.php';
require_once 'api/ia.php';

unset($_SESSION['add_product_data']);



$actualizando_precio = isset($_POST['actualizar_analisis']) && isset($_POST['precio_nuevo']);

$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
$costo_produccion = filter_input(INPUT_POST, 'costo_produccion', FILTER_VALIDATE_FLOAT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if (!$nombre || !$descripcion || !$costo_produccion || !$cantidad) {
    die('Por favor complete todos los campos correctamente.');
}

if ($actualizando_precio) {
    $precio_mercado = filter_input(INPUT_POST, 'precio_nuevo', FILTER_VALIDATE_FLOAT);
    if (!$precio_mercado || $precio_mercado <= 0) {
        die('Por favor ingrese un precio válido mayor que cero.');
    }
} else {
    $descripcion_completa = "Producto: $nombre. Descripción: $descripcion";
    
        $precio_mercado = obtenerPrecioIA($descripcion_completa);

    if ($precio_mercado <= 0) {
        $precio_mercado = $costo_produccion * 1.5;
    }
}

$resultado = analisisCompletoProducto($precio_mercado, $costo_produccion, $cantidad);

if (isset($resultado['error'])) {
    die($resultado['error']);
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del Análisis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    body {
        background-color: #f9f6f0;
        color: #3e5f4b;
        padding: 20px;
        font-family: "Montserrat", sans-serif;
    }
    .result-container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 25px;
        border: 2px solid #c6a15b;
        box-shadow: 0 6px 24px rgba(62, 95, 75, 0.08);
    }
    .card {
        background: #f9f6f0;
        border: 2px solid #c6a15b;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 4px 18px rgba(62, 95, 75, 0.07);
    }
    .card-header {
        background: #3e5f4b !important;
        color: white !important;
        border-radius: 12px 12px 0 0 !important;
        padding: 15px 20px;
        font-weight: bold;
    }
    .metric-value {
        color: #8cafb9;
        font-size: 1.3rem;
    }
    th {
        background: #8cafb9 !important;
        color: white !important;
    }
    td {
        background: #fff !important;
    }
    .btn-success, .btn-primary{
        background-color: #3e5f4b;
        border: none;
        padding: 12px 25px;
        border-radius: 15px;
    }
    .btn-primary:hover, .btn-success:hover {
        background-color: #2d4535;
    }
    .form-control {
        border: 2px solid #c6a15b;
        border-radius: 10px;
    }
    .chart-container {
        background: white;
        padding: 15px;
        border-radius: 15px;
        border: 2px solid #c6a15b;
        margin: 20px 0;
    }
    </style>
</head>
<body>
    
    <div class="container result-container">
        <h1 class="text-center mb-4">Resultado del Análisis</h1>

<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h2 class="h5 mb-0">Análisis de Precios en el Mercado</h2>
    </div>
    <div class="card-body">
<?php

$clave_estadisticas = md5($nombre . $descripcion);


if (isset($_SESSION['estadisticas'][$clave_estadisticas])) {
    $estadisticas = $_SESSION['estadisticas'][$clave_estadisticas];
} else {
    $estadisticas = obtenerEstadisticasProducto([
        'nombre' => $nombre,
        'descripcion' => $descripcion
    ]);
    $_SESSION['estadisticas'][$clave_estadisticas] = $estadisticas;
}

if (!empty($estadisticas)):

    $labels = [];
    $data = [];
    if (!empty($estadisticas['precios_por_tienda'])) {
        foreach ($estadisticas['precios_por_tienda'] as $tienda) {
            $labels[] = $tienda['tienda'];
            $data[] = $tienda['precio'];
        }
    }
?>
            <div class="row">
                <div class="col-md-4">
                    <div class="alert alert-success">
                        <h5 class="mb-1">Precio Mínimo</h5>
                        <div class="h4">$<?= number_format($estadisticas['precio_minimo'], 2) ?> COP</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-primary">
                        <h5 class="mb-1">Precio Promedio</h5>
                        <div class="h4">$<?= number_format($estadisticas['precio_promedio'], 2); ?> COP</div>
                        
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-danger">
                        <h5 class="mb-1">Precio Máximo</h5>
                        <div class="h4">$<?= number_format($estadisticas['precio_maximo'], 2) ?> COP</div>
                    </div>
                </div>
            </div>


            <div class="chart-container mt-4" style="height: 300px;">
                <canvas id="graficaPreciosTiendas"></canvas>
            </div>

            <?php if (!empty($estadisticas['fuentes'])): ?>
                <div class="mt-3 alert alert-secondary">
                    <strong>Fuentes consultadas para precios:</strong><br>
                    <?= implode(', ', $estadisticas['fuentes']) ?>
                </div>
            <?php endif; ?>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('graficaPreciosTiendas');
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?= json_encode($labels) ?>,
                        datasets: [{
                            label: 'Precio por tienda',
                            data: <?= json_encode($data) ?>,
                            borderColor: 'rgba(255, 159, 64, 0.8)',
                            backgroundColor: 'rgba(255, 159, 64, 0.2)',
                            tension: 0.3,
                            pointRadius: 5,
                            pointBackgroundColor: 'rgba(255, 99, 132, 0.8)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return ` $${context.raw.toLocaleString()} COP`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return `$${value.toLocaleString()} COP`;
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Precio en COP'
                                }
                            },
                            x: {
                                ticks: {
                                    autoSkip: false,
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        }
                    }
                });
            });
            </script>
            
        <?php else: ?>
            <div class="alert alert-warning">
                No se encontraron datos de precios de mercado para este producto.
            </div>
        <?php endif; ?>
    </div>
</div>


        <?php if ($actualizando_precio): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>¡Análisis actualizado!</strong> Se calculó de nuevo con el precio: $<?= number_format($precio_mercado, 2) ?> COP.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">Datos del Producto</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Producto:</strong> <?= htmlspecialchars($nombre) ?></p>
                        <p><strong>Descripción:</strong> <?= htmlspecialchars($descripcion) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Costo por unidad:</strong> $<?= number_format($costo_produccion, 2) ?> COP</p>
                        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" id="formActualizarPrecio">
                            <div class="input-group mb-3">
                                <span class="input-group-text"><strong>Precio de venta:</strong></span>
                                <input type="number" step="0.01" class="form-control" name="precio_nuevo" id="precio_nuevo" value="<?= $precio_mercado ?>">
                                <span class="input-group-text">COP</span>
                            </div>
                            <button type="submit" class="btn btn-success" name="actualizar_analisis">Actualizar</button>
                            <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
                            <input type="hidden" name="descripcion" value="<?= htmlspecialchars($descripcion) ?>">
                            <input type="hidden" name="costo_produccion" value="<?= $costo_produccion ?>">
                            <input type="hidden" name="cantidad" value="<?= $cantidad ?>">
                            <?php
                            $_SESSION['add_product_data'] = [
                            'producto' => $nombre,
                            'descripcion' => $descripcion,
                            'cantidad' => $cantidad,
                            'precio' => $precio_mercado,
                            'costo_produccion' => $costo_produccion
                            ];
                          ?>

                        </form>
                        <p><strong>Cantidad a producir:</strong> <?= number_format($cantidad) ?> unidades</p>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h2 class="h5 mb-0">Ganancias</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="metric-label">Por cada unidad</div>
                                <div class="metric-value text-success">$<?= number_format($resultado['ganancia_unitaria'], 2) ?> COP</div>
                            </div>
                            <div class="col-6">
                                <div class="metric-label">En total</div>
                                <div class="metric-value text-success">$<?= number_format($resultado['ganancia_total'], 2) ?> COP</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="metric-label">Porcentaje de ganancia</div>
                                <div class="metric-value text-success"><?= $resultado['rentabilidad_porcentual'] ?>%</div>
                            </div>
                            <div class="col-6">
                                <div class="metric-label">Margen bruto</div>
                                <div class="metric-value text-success"><?= $resultado['margen_beneficio_bruto'] ?>%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h2 class="h5 mb-0">¿Cuánto debes vender para no perder?</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="metric-label">Unidades mínimas a vender</div>
                                <div class="metric-value"><?= number_format($resultado['punto_equilibrio']) ?></div>
                            </div>
                            <div class="col-6">
                                <div class="metric-label">Retorno de la inversión</div>
                                <div class="metric-value"><?= $resultado['roi'] ?>%</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="metric-label">Tipo de precio</div>
                                <div class="metric-value">
                                    <?php 
                                    $posicionamiento = $resultado['posicionamiento'];
                                    $badge_class = '';
                                    switch ($posicionamiento) {
                                        case 'económico':
                                            $badge_class = 'badge bg-success';
                                            break;
                                        case 'competitivo':
                                            $badge_class = 'badge bg-warning text-dark';
                                            break;
                                        case 'premium':
                                            $badge_class = 'badge bg-primary';
                                            break;
                                    }
                                    ?>
                                    <span class="<?= $badge_class ?>"><?= ucfirst($posicionamiento) ?></span>
                                </div>
                            </div>
                        </div>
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
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Escenario</th>
                        <th>Unidades a producir</th>
                        <th>Precio por unidad</th>
                        <th>Inversión Total</th>
                        <th>Dinero Total a Obtener</th>
                        <th>Ganancia Neta</th>
                        <th>Retorno (ROI)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (['pesimista', 'realista', 'optimista'] as $escenario): ?>
                    <tr class="<?= $escenario == 'realista' ? 'table-success' : '' ?>">
                        <td><?= ucfirst($escenario) ?></td>
                        <td><?= number_format($resultado['escenarios'][$escenario]['cantidad']) ?></td>
                        <td>$<?= number_format($resultado['escenarios'][$escenario]['precio'], 2) ?></td>
                        <td>$<?= number_format($resultado['escenarios'][$escenario]['inversion_total'], 2) ?></td>
                        <td>$<?= number_format($resultado['escenarios'][$escenario]['valor_ventas'], 2) ?></td>
                        <td class="fw-bold <?= $resultado['escenarios'][$escenario]['ganancia_total'] >= 0 ? 'text-success' : 'text-danger' ?>">
                            $<?= number_format($resultado['escenarios'][$escenario]['ganancia_total'], 2) ?>
                        </td>
                        <td><?= $resultado['escenarios'][$escenario]['roi'] ?>%</td>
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


<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('escenariosChart');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pesimista', 'Realista', 'Optimista'],
            datasets: [{
                label: 'Ganancia Neta en cada Escenario',
                data: [
                    <?= $resultado['escenarios']['pesimista']['ganancia_total'] ?>,
                    <?= $resultado['escenarios']['realista']['ganancia_total'] ?>,
                    <?= $resultado['escenarios']['optimista']['ganancia_total'] ?>
                ],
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
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Ganancia: $${context.raw.toLocaleString()}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Pesos Colombianos (COP)'
                    }
                }
            }
        }
    });
});
</script>


        
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h2 class="h5 mb-0">Recomendaciones</h2>
            </div>
            <div class="card-body">
                <ul>
                    <?php if ($resultado['rentabilidad_porcentual'] < 20): ?>
                        <li>La ganancia es baja, revisa tus costos o sube el precio si puedes.</li>
                    <?php else: ?>
                        <li>La ganancia es buena, sigue así.</li>
                    <?php endif; ?>
                    
                    <?php if ($resultado['punto_equilibrio'] > $cantidad * 0.7): ?>
                        <li>Necesitas vender casi todo para no perder. Busca vender más o bajar costos.</li>
                    <?php else: ?>
                        <li>Con lo que vendes, puedes cubrir tus gastos sin problema.</li>
                    <?php endif; ?>
                    
                    <?php if ($resultado['posicionamiento'] == 'premium'): ?>
                        <li>Tu precio es alto, muestra la calidad de tu producto.</li>
                    <?php elseif ($resultado['posicionamiento'] == 'económico'): ?>
                        <li>Tu precio es bajo, puedes vender más fácil o subirlo si es posible.</li>
                    <?php endif; ?>
                    
                    <?php if ($resultado['roi'] < 30): ?>
                        <li>El retorno es bajo, busca gastar menos o vender a mejor precio.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        
        <div class="text-center mb-4">
            <a href="../seller_dashboard.php" class="btn btn-primary">Nuevo análisis</a>
            <a href="../add_product.php" class="btn btn-primary">Registrar Producto</a>
        </div>
    </div>
    
    <script>
        document.getElementById('precio_nuevo').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9.]/g, '');
            if ((this.value.match(/\./g) || []).length > 1) {
                this.value = this.value.substr(0, this.value.lastIndexOf('.'));
            }
        });

        const ctx = document.getElementById('escenariosChart').getContext('2d');
        const escenariosChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pesimista', 'Realista', 'Optimista'],
                datasets: [{
                    label: 'Ganancia Total (COP)',
                    data: [
                        <?= $resultado['escenarios']['pesimista']['ganancia_total'] ?>,
                        <?= $resultado['escenarios']['realista']['ganancia_total'] ?>,
                        <?= $resultado['escenarios']['optimista']['ganancia_total'] ?>
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(75, 192, 192, 0.5)',
                        'rgba(54, 162, 235, 0.5)'
                    ],
                    borderColor: [
                        'rgb(255, 99, 132)',
                        'rgb(75, 192, 192)',
                        'rgb(54, 162, 235)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Ganancia Total (COP)'
                        }
                    }
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
