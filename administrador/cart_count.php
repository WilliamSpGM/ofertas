<?php
include 'php/conexion.php';

// Consulta para obtener la cantidad total de productos en el carrito
$consulta = "SELECT SUM(cantidad) AS count FROM carrito";
$result = mysqli_query($connection, $consulta);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode(['count' => $row['count']]);
} else {
    echo json_encode(['count' => 0]);
}

mysqli_close($connection);
?>
