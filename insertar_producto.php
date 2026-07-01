<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar y asignar las variables
    $nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : null;
    $descripcion = isset($_POST["descripcion"]) ? $_POST["descripcion"] : null;
    $codigo = isset($_POST["codigo"]) ? $_POST["codigo"] : null;
    $cantidad = isset($_POST["cantidad"]) ? (int)$_POST["cantidad"] : null;
    $fechaentrada = isset($_POST["fechaentrada"]) ? $_POST["fechaentrada"] : null;
    $fechavencimiento = isset($_POST["fechavencimiento"]) ? $_POST["fechavencimiento"] : null;
    $precio = isset($_POST["precio"]) ? (int)$_POST["precio"] : null;
    $foto = null;

    // Manejo del archivo de foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $foto =  'img/' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }

    // Verificar que las variables requeridas no estén vacías
    if ($nombre === null || $descripcion === null || $codigo === null || $cantidad === null || $fechaentrada === null || $fechavencimiento === null || $precio === null || $foto === null) {
        die("Error: Todos los campos son obligatorios.");
    }

    include 'php/conexion.php';

    // Insertar los datos en la base de datos
    $query = "INSERT INTO producto (Foto, NombreProducto, Descripcion, Codigo, Cantidad, FechaEntrada, FechaVencimiento, Precio) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $connection->prepare($query);
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . mysqli_error($connection));
    }

    $stmt->bind_param("sssisssi", $foto, $nombre, $descripcion, $codigo, $cantidad, $fechaentrada, $fechavencimiento, $precio);

    if ($stmt->execute()) {
        echo "<h3>Producto registrado correctamente</h3>",
        "<a href='bodega.php'></a>";
    } else {
        die("Error al registrar el producto: " . $stmt->error);
    }

    $stmt->close();
    mysqli_close($connection);
    echo '<a href="VerBodega.php">Ver productos</a>';
} else {
    echo "Método de solicitud no permitido.";
}
?>
