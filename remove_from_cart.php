<?php
// remove_from_cart.php
session_start();

// Recibir el ID del producto a eliminar
$data = json_decode(file_get_contents('php://input'), true);
$productId = $data['id'];

if (isset($_SESSION['cart'])) {
    // Filtrar el carrito y eliminar el producto con el ID especificado
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($product) use ($productId) {
        return $product['id'] != $productId;
    });

    // Reindexar el array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// Responder con éxito
echo json_encode(['status' => 'success']);
?>