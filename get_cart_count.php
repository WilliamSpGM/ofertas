<?php
session_start();

header('Content-Type: application/json');

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['cliente_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Debes iniciar sesión.']);
    exit();
}

// Obtener el número de productos en el carrito
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Responder con el conteo del carrito
echo json_encode(['status' => 'success', 'count' => $cart_count]);
?>
