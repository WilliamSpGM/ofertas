<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar y asignar las variables
    $nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : null;
    $descripcion = isset($_POST["descripcion"]) ? $_POST["descripcion"] : null;
    $cantidad = isset($_POST["cantidad"]) ? (int)$_POST["cantidad"] : null;
    $fechaentrada = isset($_POST["fechaentrada"]) ? $_POST["fechaentrada"] : null;
    $fechavencimiento = isset($_POST["fechavencimiento"]) ? $_POST["fechavencimiento"] : null;
    $precio_neto = isset($_POST["precio"]) ? (float)$_POST["precio"] : null;
    $porcentaje_ganancia = isset($_POST["porcentanjeventa"]) ? (float)$_POST["porcentanjeventa"] : null;
    $foto = null;

    // Manejo del archivo de foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = './img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Crear el directorio si no existe
        }
        $foto = $uploadDir . basename($_FILES['foto']['name']);
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $foto)) {
            die("Error al mover el archivo de imagen.");
        }
    }

    // Verificar que las variables requeridas no estén vacías
    if ($nombre === null || $descripcion === null || $cantidad === null || $fechaentrada === null || $fechavencimiento === null || $precio_neto === null || $porcentaje_ganancia === null || $foto === null) {
        die("Error: Todos los campos son obligatorios.");
    }

    include '../php/conexion.php';

    // Iniciar una transacción
    $connection->begin_transaction();

    try {
        // Insertar los datos en la tabla 'producto'
        $query_productos = "INSERT INTO producto (nombre, descripcion, foto, porcentaje_ganancia) VALUES (?, ?, ?, ?)";
        $stmt_productos = $connection->prepare($query_productos);
        if ($stmt_productos === false) {
            throw new Exception("Error en la preparación de la consulta de productos: " . $connection->error);
        }

        $stmt_productos->bind_param("sssd", $nombre, $descripcion, $foto, $porcentaje_ganancia);

        if (!$stmt_productos->execute()) {
            throw new Exception("Error al registrar el producto: " . $stmt_productos->error);
        }

        // Obtener el ID del producto insertado
        $producto_id = $stmt_productos->insert_id;

        // Convertir el porcentaje de ganancia a decimal
        $porcentaje_ganancia_decimal = $porcentaje_ganancia / 100;

        // Calcular el precio de venta
        $precio_de_venta = $precio_neto + ($precio_neto * $porcentaje_ganancia_decimal);

        // Insertar los datos en la tabla 'producto_detalles'
        $query_detalles = "INSERT INTO producto_detalles (producto_id, fecha_entrada, fecha_vencimiento, precio_neto, precio_de_venta, cantidad) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_detalles = $connection->prepare($query_detalles);
        if ($stmt_detalles === false) {
            throw new Exception("Error en la preparación de la consulta de detalles del producto: " . $connection->error);
        }

        $stmt_detalles->bind_param("issddi", $producto_id, $fechaentrada, $fechavencimiento, $precio_neto, $precio_de_venta, $cantidad);

        if (!$stmt_detalles->execute()) {
            throw new Exception("Error al registrar los detalles del producto: " . $stmt_detalles->error);
        }

        // Insertar los datos en la tabla 'producto_historial_detalle'
        $query_historial = "INSERT INTO producto_historial_detalle (producto_id, fecha_entrada, fecha_vencimiento, precio_neto, precio_de_venta, cantidad) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_historial = $connection->prepare($query_historial);
        if ($stmt_historial === false) {
            throw new Exception("Error en la preparación de la consulta de historial del producto: " . $connection->error);
        }

        $stmt_historial->bind_param("issddi", $producto_id, $fechaentrada, $fechavencimiento, $precio_neto, $precio_de_venta, $cantidad);

        if (!$stmt_historial->execute()) {
            throw new Exception("Error al registrar el historial del producto: " . $stmt_historial->error);
        }

        // Confirmar la transacción
        $connection->commit();

        echo "<h3>Producto registrado correctamente</h3>";
        echo '<a href="bodega.php">Ver productos</a>';

    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $connection->rollback();
        die($e->getMessage());
    } finally {
        if (isset($stmt_productos)) {
            $stmt_productos->close();
        }
        if (isset($stmt_detalles)) {
            $stmt_detalles->close();
        }
        if (isset($stmt_historial)) {
            $stmt_historial->close();
        }
        $connection->close();
    }
} else {
    echo "Método de solicitud no permitido.";
}
?>
