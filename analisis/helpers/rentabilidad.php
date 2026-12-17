<?php
function calcularRentabilidad($precio_venta, $costo, $cantidad) {
    if ($costo <= 0 || $cantidad <= 0) {
        return [
            'ganancia_total' => 0,
            'ganancia_unidad' => 0,
            'rentabilidad_porcentual' => 0
        ];
    }

    $ganancia_unitaria = $precio_venta - $costo;
    $ganancia_total = $ganancia_unitaria * $cantidad;
    $rentabilidad = ($ganancia_unitaria / $costo) * 100;

    return [
        'ganancia_total' => round($ganancia_total, 2),
        'ganancia_unidad' => round($ganancia_unitaria, 2),
        'rentabilidad_porcentual' => round($rentabilidad, 2)
    ];
}

function analisisCompletoProducto($precio_venta, $costo, $cantidad) {
    if ($costo <= 0 || $cantidad <= 0) {
        return ['error' => 'Los valores deben ser positivos'];
    }

    $rentabilidad_basica = calcularRentabilidad($precio_venta, $costo, $cantidad);


    $costo_total_produccion = $costo * $cantidad;
    $punto_equilibrio = ($precio_venta > 0) ? ceil($costo_total_produccion / $precio_venta) : 0;


    $escenarios = [
        'pesimista' => ['cantidad' => $cantidad * 0.7, 'precio' => $precio_venta * 0.95],
        'realista' => ['cantidad' => $cantidad, 'precio' => $precio_venta],
        'optimista' => ['cantidad' => $cantidad * 1.3, 'precio' => $precio_venta * 1.05]
    ];

    $resultados_escenarios = [];
    foreach ($escenarios as $tipo => $escenario) {
        $unidades = round($escenario['cantidad']);
        $precio = round($escenario['precio'], 2);
        $inversion_total = $costo * $unidades;
        $valor_ventas = $precio * $unidades;
        $ganancia_total = $valor_ventas - $inversion_total;
        $roi = ($inversion_total > 0) ? ($ganancia_total / $inversion_total) * 100 : 0;

        $resultados_escenarios[$tipo] = [
            'cantidad' => $unidades,
            'precio' => $precio,
            'inversion_total' => round($inversion_total, 2),
            'valor_ventas' => round($valor_ventas, 2),
            'ganancia_total' => round($ganancia_total, 2),
            'roi' => round($roi, 2)
        ];
    }


    if ($precio_venta > $costo * 2) {
        $posicionamiento = 'premium';
    } elseif ($precio_venta > $costo * 1.5) {
        $posicionamiento = 'competitivo';
    } else {
        $posicionamiento = 'económico';
    }

    $inversion_total = $costo * $cantidad;
    $valor_vender_total = $precio_venta * $cantidad;
    $margen_beneficio_bruto = ($rentabilidad_basica['ganancia_unidad'] / $precio_venta) * 100;
    $roi = ($inversion_total > 0) ? ($rentabilidad_basica['ganancia_total'] / $inversion_total) * 100 : 0;

    return [
        'precio_venta' => $precio_venta,
        'costo' => $costo,
        'cantidad_estimada' => $cantidad,

        'inversion_total' => round($inversion_total, 2),
        'valor_vender_total' => round($valor_vender_total, 2),
        'ganancia_unitaria' => $rentabilidad_basica['ganancia_unidad'],
        'ganancia_total' => $rentabilidad_basica['ganancia_total'],
        'rentabilidad_porcentual' => $rentabilidad_basica['rentabilidad_porcentual'],
        'margen_beneficio_bruto' => round($margen_beneficio_bruto, 2),

        'punto_equilibrio' => $punto_equilibrio,

        'escenarios' => $resultados_escenarios,

        'posicionamiento' => $posicionamiento,
        'roi' => round($roi, 2)
    ];
}
?>
