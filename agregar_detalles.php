<?php
require('fpdf/fpdf.php');
include 'php/conexion.php';

ob_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = $_POST['producto_id'];
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    $precio_neto = $_POST['precio_neto'];
    $cantidad = $_POST['cantidad'];

    // Obtener la fecha y hora actual
    $fecha_entrada = date('Y-m-d H:i:s');

    // Obtener el porcentaje de ganancia del producto desde la base de datos
    $query = "SELECT nombre, Descripcion, porcentaje_ganancia FROM producto WHERE id = ?";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "i", $producto_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $nombre, $descripcion, $porcentaje_ganancia);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($porcentaje_ganancia !== null) {
        // Convertir el porcentaje de ganancia a decimal
        $porcentaje_ganancia_decimal = $porcentaje_ganancia / 100;

        // Calcular el precio de venta
        $precio_de_venta = $precio_neto + ($precio_neto * $porcentaje_ganancia_decimal);

        // Insertar los detalles en la tabla producto_detalles
        $sql_detalles = "INSERT INTO producto_detalles (producto_id, fecha_entrada, fecha_vencimiento, precio_neto, precio_de_venta, cantidad)
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_detalles = mysqli_prepare($connection, $sql_detalles);
        mysqli_stmt_bind_param($stmt_detalles, "issdii", $producto_id, $fecha_entrada, $fecha_vencimiento, $precio_neto, $precio_de_venta, $cantidad);

        // Insertar los mismos detalles en la tabla producto_historial_detalle
        $sql_historial = "INSERT INTO producto_historial_detalle (producto_id, fecha_entrada, fecha_vencimiento, precio_neto, precio_de_venta, cantidad)
                          VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_historial = mysqli_prepare($connection, $sql_historial);
        mysqli_stmt_bind_param($stmt_historial, "issdii", $producto_id, $fecha_entrada, $fecha_vencimiento, $precio_neto, $precio_de_venta, $cantidad);

        if (mysqli_stmt_execute($stmt_detalles) && mysqli_stmt_execute($stmt_historial)) {
            echo "<script>alert('Detalles agregados exitosamente.');</script>";
            echo "<form id='pdf_form' action='pdfbodeguero.php' method='post' style='display: none;'>
                    <input type='hidden' name='producto_id' value='$producto_id'>
                    <input type='hidden' name='nombre' value='$nombre'>
                    <input type='hidden' name='descripcion' value='$descripcion'>
                    <input type='hidden' name='fecha_entrada' value='$fecha_entrada'>
                    <input type='hidden' name='fecha_vencimiento' value='$fecha_vencimiento'>
                    <input type='hidden' name='precio_neto' value='$precio_neto'>
                    <input type='hidden' name='precio_de_venta' value='$precio_de_venta'>
                    <input type='hidden' name='cantidad' value='$cantidad'>
                    <button type='submit'>Volver a la Bodega</button>
                  </form>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($connection) . "');</script>";
        }

        // Cerrar las declaraciones preparadas
        mysqli_stmt_close($stmt_detalles);
        mysqli_stmt_close($stmt_historial);
    } else {
        echo "<script>alert('Error: Producto no encontrado.');</script>";
    }

    // Cerrar la conexión
    mysqli_close($connection);
    ob_end_flush();
}
?>

<!-- Formulario con el botón para redirigir a VerBodega.php -->
<form action="VerBodega.php" method="get">
    <button type="submit">Volver a la Bodega</button>
</form>
<script>
    document.getElementById('pdf_form').submit();
</script>
