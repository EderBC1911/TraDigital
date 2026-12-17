<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['seller_id']) || !isset($_GET['id'])) {
    header("Location: seller_login.php");
    exit();
}


$stmt = $conn->prepare("
    SELECT p.id_producto 
    FROM productos p
    JOIN puestos pu ON p.id_puesto = pu.id_puesto
    WHERE p.id_producto = ? AND pu.id_vendedor = ?
");
$stmt->bind_param("ii", $_GET['id'], $_SESSION['seller_id']);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: seller_dashboard.php");
    exit();
}


$stmt = $conn->prepare("DELETE FROM productos WHERE id_producto = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();

header("Location: seller_dashboard.php?deleted=1");
exit();
?>