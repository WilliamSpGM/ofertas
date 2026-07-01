<?php
include 'php/conexion.php';

if (isset($_GET['id'])) {
    $productId = intval($_GET['id']);

    // Consulta para obtener los detalles del producto
    $consulta = "SELECT p.*, pd.precio_de_venta, pd.fecha_vencimiento
                 FROM producto p
                 JOIN producto_detalles pd ON p.id = pd.producto_id
                 WHERE p.id = $productId";
    $result = mysqli_query($connection, $consulta);

    if ($result) {
        $producto = mysqli_fetch_assoc($result);
        echo json_encode($producto);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Producto no encontrado']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID de producto no proporcionado']);
}

mysqli_close($connection);
?>

