<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

if (isset($_SESSION['estadisticas'])) {
    unset($_SESSION['estadisticas']);
}


$seller_id = $_SESSION['seller_id'];


$seller_query = $conn->prepare("
    SELECT v.*, p.* 
    FROM vendedores v 
    JOIN puestos p ON v.id_vendedor = p.id_vendedor 
    WHERE v.id_vendedor = ?
");
$seller_query->bind_param("i", $seller_id);
$seller_query->execute();
$seller_result = $seller_query->get_result();
$seller_data = $seller_result->fetch_assoc();


$products_query = $conn->prepare("SELECT * FROM productos WHERE id_puesto = ?");
$products_query->bind_param("i", $seller_data['id_puesto']);
$products_query->execute();
$products = $products_query->get_result();


$orders_query = $conn->prepare("
    SELECT 
        pe.id_pedido, 
        pe.fecha_pedido, 
        c.nombre, 
        c.apellido,
        c.email,
        c.telefono,
        c.direccion,
        GROUP_CONCAT(CONCAT(pr.nombre, ' (', dp.cantidad, ' x $', dp.precio_unitario, ')') SEPARATOR '<br>') as productos,
        SUM(dp.cantidad * dp.precio_unitario) as total_pedido,
        pe.estado
    FROM pedidos pe
    JOIN detalle_pedido dp ON pe.id_pedido = dp.id_pedido
    JOIN productos pr ON dp.id_producto = pr.id_producto
    JOIN compradores c ON pe.id_comprador = c.id_comprador
    WHERE pe.id_puesto = ?
    GROUP BY pe.id_pedido
    ORDER BY pe.fecha_pedido DESC
");
$orders_query->bind_param("i", $seller_data['id_puesto']);
$orders_query->execute();
$orders = $orders_query->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Vendedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F9F6F0; }
        .card-header { background-color: #3E5F4B; color: white; }
        .table-hover tbody tr:hover { background-color: rgba(0, 123, 255, 0.05); }
        .status-select { padding: 3px 8px; border-radius: 4px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #3E5F4B;">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="logo2.png" alt="Logo" height="40">
            </a>
            <button class="btn btn-light" onclick="location.href='logout.php'">Cerrar Sesión</button>
        </div>
    </nav>

    <div class="container mt-4">
   
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Información del Puesto</h5>
                <button class="btn btn-sm btn-outline-light" onclick="location.href='edit_stall.php'">Editar</button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <?php if (!empty($seller_data['logo_url'])): ?>
                            <img src="<?= htmlspecialchars($seller_data['logo_url']) ?>" class="img-fluid rounded" alt="Logo del Puesto">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <h3><?= htmlspecialchars($seller_data['nombre_puesto']) ?></h3>
                        <p class="mb-1"><strong>Categoría:</strong> <?= htmlspecialchars($seller_data['categoria']) ?></p>
                        <p class="mb-1"><strong>Ubicación:</strong> <?= htmlspecialchars($seller_data['ubicacion']) ?></p>
                        <p class="mb-0"><strong>Descripción:</strong> <?= htmlspecialchars($seller_data['descripcion']) ?></p>
                    </div>
                </div>
            </div>
        </div>

 
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Productos</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
                    <button class="btn btn-primary" onclick="location.href='analisis/formulario_analisis.php'">Agregar Producto</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Stock</th>
                                <th>Precio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = $products->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['nombre']) ?></td>
                                <td><?= htmlspecialchars($product['descripcion']) ?></td>
                                <td><?= htmlspecialchars($product['cantidad']) ?></td>
                                <td>$<?= number_format($product['precio'], 2) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="edit_product.php?id=<?= $product['id_producto'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                        <a href="analisis/analizar_again.php?id_producto=<?= $product['id_producto'] ?>" class="btn btn-sm btn-info">Análisis</a>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $product['id_producto'] ?>)">Eliminar</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

  
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Pedidos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Comprador</th>
                                <th>Productos</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($order['fecha_pedido'])) ?></td>
                                <td><?= htmlspecialchars($order['nombre'].' '.$order['apellido']) ?></td>
                                <td><?= $order['productos'] ?></td>
                                <td>$<?= number_format($order['total_pedido'], 2) ?></td>
                                <td>
                                    <select class="form-select status-select" 
                                            data-order-id="<?= $order['id_pedido'] ?>" 
                                            style="background-color: <?= 
                                                $order['estado'] == 'entregado' ? '#d4edda' : 
                                                ($order['estado'] == 'enviado' ? '#fff3cd' : '#f8d7da') 
                                            ?>">
                                        <option value="pendiente" <?= $order['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                        <option value="enviado" <?= $order['estado'] == 'enviado' ? 'selected' : '' ?>>Enviado</option>
                                        <option value="entregado" <?= $order['estado'] == 'entregado' ? 'selected' : '' ?>>Entregado</option>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info view-buyer-btn"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#buyerModal"
                                            data-nombre="<?= htmlspecialchars($order['nombre']) ?>"
                                            data-apellido="<?= htmlspecialchars($order['apellido']) ?>"
                                            data-email="<?= htmlspecialchars($order['email']) ?>"
                                            data-telefono="<?= htmlspecialchars($order['telefono']) ?>"
                                            data-direccion="<?= htmlspecialchars($order['direccion']) ?>">
                                        Ver Comprador
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

 
    <div class="modal fade" id="buyerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Información del Comprador</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <dl class="row">
                        <dt class="col-sm-4">Nombre:</dt>
                        <dd class="col-sm-8" id="modalNombre"></dd>
                        
                        <dt class="col-sm-4">Email:</dt>
                        <dd class="col-sm-8" id="modalEmail"></dd>
                        
                        <dt class="col-sm-4">Teléfono:</dt>
                        <dd class="col-sm-8" id="modalTelefono"></dd>
                        
                        <dt class="col-sm-4">Dirección:</dt>
                        <dd class="col-sm-8" id="modalDireccion"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const orderId = this.dataset.orderId;
                const newStatus = this.value;
                
                fetch('update_order_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id_pedido=${orderId}&estado=${newStatus}`
                })
                .then(response => {
                    if (response.ok) {
                        this.style.backgroundColor = 
                            newStatus === 'entregado' ? '#d4edda' :
                            newStatus === 'enviado' ? '#fff3cd' : '#f8d7da';
                    }
                });
            });
        });

   
        const buyerModal = document.getElementById('buyerModal');
        buyerModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('modalNombre').textContent = 
                `${button.dataset.nombre} ${button.dataset.apellido}`;
            document.getElementById('modalEmail').textContent = button.dataset.email;
            document.getElementById('modalTelefono').textContent = button.dataset.telefono;
            document.getElementById('modalDireccion').textContent = button.dataset.direccion;
        });

        function confirmDelete(productId) {
            if (confirm('¿Estás seguro de eliminar este producto?')) {
                window.location.href = 'delete_product.php?id=' + productId;
            }
        }
    </script>
</body>
</html>
