se tuvo que cambiar algo en el archivo ia.php dentro de las carpetas analisis/api. En caso de no funcionar algo cambie esto en la linea 3 y 4:

function obtenerEstadisticasProducto($datos_producto) {
    $api_key = getenv('PERPLEXITY_API_KEY'); 
