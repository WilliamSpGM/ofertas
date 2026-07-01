<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar que se han enviado los datos necesarios
    if (isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['descripcion']) && isset($_POST['precio']) && isset($_POST['cantidad']) && isset($_POST['fechavencimiento'])) {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];
        $fechavencimiento = $_POST['fechavencimiento'];

        // Conectar a la base de datos
        include '../php/conexion.php';

        // Verificar la conexión
        if ($connection->connect_error) {
            die("Error de conexión: " . $connection->connect_error);
        }

        // Preparar la consulta para actualizar la tabla producto
        $query_producto = "UPDATE producto SET nombre = ?, descripcion = ? WHERE id = ?";
        $stmt_producto = $connection->prepare($query_producto);

        // Verificar si la preparación fue exitosa
        if ($stmt_producto === false) {
            die("Error en la preparación de la consulta (producto): " . $connection->error);
        }

        // Enlazar los parámetros
        $stmt_producto->bind_param("ssi", $nombre, $descripcion, $id);

        // Ejecutar la consulta
        if (!$stmt_producto->execute()) {
            die("Error al actualizar el producto: " . $stmt_producto->error);
        }

        // Preparar la consulta para actualizar la tabla producto_detalles
        $query_detalles = "UPDATE producto_detalles SET precio_neto = ?, cantidad = ?, fecha_vencimiento = ? WHERE producto_id = ?";
        $stmt_detalles = $connection->prepare($query_detalles);

        // Verificar si la preparación fue exitosa
        if ($stmt_detalles === false) {
            die("Error en la preparación de la consulta (producto_detalles): " . $connection->error);
        }

        // Enlazar los parámetros
        $stmt_detalles->bind_param("dssi", $precio, $cantidad, $fechavencimiento, $id);

        // Ejecutar la consulta
        if (!$stmt_detalles->execute()) {
            die("Error al actualizar los detalles del producto: " . $stmt_detalles->error);
        }

        // Cerrar las declaraciones y la conexión
        $stmt_producto->close();
        $stmt_detalles->close();
        $connection->close();

        echo "Producto actualizado correctamente.";
    } else {
        echo "Datos incompletos.";
    }
} else {
    echo "Método de solicitud no permitido.";
}
?>

