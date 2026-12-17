<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pedido = isset($_POST['id_pedido']) ? intval($_POST['id_pedido']) : 0;
    $estado = isset($_POST['estado']) ? $_POST['estado'] : '';

    $estados_permitidos = ['pendiente', 'enviado', 'entregado'];
    if (!in_array($estado, $estados_permitidos)) {
        http_response_code(400);
        echo "Estado no permitido.";
        exit();
    }


    $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
    $stmt->bind_param("si", $estado, $id_pedido);
    if ($stmt->execute()) {
        http_response_code(200);
        echo "Estado actualizado correctamente.";
    } else {
        http_response_code(500);
        echo "Error al actualizar el estado.";
    }

    $stmt->close();
    $conn->close();
}
?>
