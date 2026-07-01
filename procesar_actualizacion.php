<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar y asignar las variables
    $id = isset($_POST["id"]) ? $_POST["id"] : null;
    $cantidad_a_sumar = isset($_POST["cantidad"]) ? (int)$_POST["cantidad"] : null;
    $fechaentrada = isset($_POST["fechaentrada"]) ? $_POST["fechaentrada"] : null;
    $fechavencimiento = isset($_POST["fechavencimiento"]) ? $_POST["fechavencimiento"] : null;
    $precio = isset($_POST["precio"]) ? (int)$_POST["precio"] : null;

    // Verificar que las variables requeridas no estén vacías
    if ($id === null || $cantidad_a_sumar === null || $fechaentrada === null || $fechavencimiento === null || $precio === null) {
        die("Error: Todos los campos son obligatorios.");
    }

    include 'php/conexion.php';

    // Obtener la cantidad actual del producto
    $query = "SELECT Cantidad FROM producto WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($cantidad_actual);
    $stmt->fetch();
    $stmt->close();

    if ($cantidad_actual === null) {
        die("Error: Producto no encontrado.");
    }

    // Sumar la nueva cantidad a la cantidad actual
    $nueva_cantidad = $cantidad_actual + $cantidad_a_sumar;

    // Actualizar la cantidad en la base de datos
    $query = "UPDATE producto SET Cantidad = ?, FechaEntrada = ?, FechaVencimiento = ?, Precio = ? WHERE id = ?";
    $stmt = $connection->prepare($query);
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . mysqli_error($connection));
    }

    $stmt->bind_param("isssi", $nueva_cantidad, $fechaentrada, $fechavencimiento, $precio, $id);

    if ($stmt->execute()) {
        echo "<h3>Producto actualizado correctamente</h3>";
    } else {
        die("Error al actualizar el producto: " . $stmt->error);
    }

    $stmt->close();
    mysqli_close($connection);
    echo '<a href="VerBodega.php">Volver a seleccionar producto</a>';
} else {
    echo "Método de solicitud no permitido.";
}
?>