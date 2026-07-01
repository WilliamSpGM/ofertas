<?php
session_start();

header('Content-Type: application/json');

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['cliente_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Debes iniciar sesión para agregar productos al carrito.']);
    exit();
}

// Recibir los datos del producto
$product = json_decode(file_get_contents('php://input'), true);

// Verificar si los datos del producto fueron recibidos correctamente
if (!$product) {
    echo json_encode(['status' => 'error', 'message' => 'No se recibieron datos del producto.']);
    exit();
}


// Inicializar el carrito si no está ya en la sesión
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Añadir el producto al carrito en la sesión
// Verificar si el producto ya está en el carrito para actualizar la cantidad
$productFound = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['cantidad'] += $product['cantidad'];
        $productFound = true;
        break;
    }
}

// Si el producto no se encontró en el carrito, agregarlo
if (!$productFound) {
    $_SESSION['cart'][] = $product;
}

// Responder con éxito
echo json_encode(['status' => 'success', 'message' => 'Producto añadido al carrito.']);
?>
