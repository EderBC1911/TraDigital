<?php

function obtenerEstadisticasProducto($datos_producto) {
    $api_key = getenv('PERPLEXITY_API_KEY'); 
    

    $nombre = $datos_producto['nombre'] ?? '';
    $descripcion = $datos_producto['descripcion'] ?? '';
    
    try {

        $data = [
            'model' => 'sonar-pro', 
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Eres un asistente especializado en análisis de mercado para productos en Colombia. 
Proporciona datos precisos en formato JSON con la siguiente estructura:
{
    
    "precio_minimo": [precio mínimo encontrado en COP],
    "precio_maximo": [precio máximo encontrado en COP],
    "margen_promedio": [margen de ganancia porcentual promedio en el sector],
    "tendencia_precio": ["alza", "estable" o "baja"],
    "demanda_estimada": ["alta", "media" o "baja"],
    "competencia": ["alta", "media" o "baja"],
    "ciclo_vida": ["introducción", "crecimiento", "madurez" o "declive"],
    "fuentes": ["nombre de fuente 1", "nombre de fuente 2", ...],
    "precio_promedio": [precio estimado en COP]
}
Incluye en "fuentes" solo los nombres de los sitios, o tiendas que usaste para estimar el precio, sin enlaces.
Basa tu análisis en datos actuales del mercado colombiano, recuerda solo usar fuentes de origen colombiano.
Incluye también un arreglo "precios_por_tienda" con el nombre de cada tienda y el precio correspondiente, así:
"precios_por_tienda [{"tienda": "nombre", "precio": valor}, ...]. precio_promedio debe ser acorde con los datos de precios_por_tienda'

                ],
                [
                    'role' => 'user',
                    'content' => "Analiza el siguiente producto y proporciona estadísticas de mercado en Colombia, buscalo en supertiendas y en google shop hasta que tengas minimo 5 fuentes, si no, busca en algun lado para conseguirlas. precio_promedio debe ser el promedio de los precios de precios_por_tienda\n
                    Nombre: $nombre\n
                    Descripción: $descripcion"
                ]
            ],
            'max_tokens' => 500,
            'temperature' => 0.3
        ];
        
        $ch = curl_init('https://api.perplexity.ai/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $api_key,
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code !== 200) {
            return [];
        }
        
        $result = json_decode($response, true);
        
        if (isset($result['choices'][0]['message']['content'])) {

            $content = $result['choices'][0]['message']['content'];
            

            $json_start = strpos($content, '{');
            $json_end = strrpos($content, '}');
            
            if ($json_start !== false && $json_end !== false) {
                $json_string = substr($content, $json_start, $json_end - $json_start + 1);
                $estadisticas = json_decode($json_string, true);
                

                if (isset($estadisticas['precio_promedio'])) {
 
                    $estadisticas['precio_promedio'] = floatval(preg_replace('/[^0-9.]/', '', $estadisticas['precio_promedio']));
                    
                    if (isset($estadisticas['precio_minimo'])) {
                        $estadisticas['precio_minimo'] = floatval(preg_replace('/[^0-9.]/', '', $estadisticas['precio_minimo']));
                    }
                    
                    if (isset($estadisticas['precio_maximo'])) {
                        $estadisticas['precio_maximo'] = floatval(preg_replace('/[^0-9.]/', '', $estadisticas['precio_maximo']));
                    }
                    
                    if (isset($estadisticas['margen_promedio'])) {
                        $estadisticas['margen_promedio'] = floatval(preg_replace('/[^0-9.]/', '', $estadisticas['margen_promedio']));
                    }
                    
                    return $estadisticas;
                }
            }
            
 
            $precio = preg_replace('/[^0-9.]/', '', $content);
            if (!empty($precio)) {
                return [
                    'precio_promedio' => floatval($precio)
                ];
            }
        }
        

        return [];
        
    } catch (Exception $e) {
        
        return [];
    }
}


function obtenerPrecioIA($descripcion_producto) {
    $datos = [
        'nombre' => '',
        'descripcion' => $descripcion_producto
    ];
    
    $estadisticas = obtenerEstadisticasProducto($datos);
    

    return $estadisticas['precio_promedio'] ?? 0;
}
?>
