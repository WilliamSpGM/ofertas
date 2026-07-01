
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>consulta db</title>
    <style type="text/css">
     
      table {
        border: solid 2px #7e7c7c;
        border-collapse: collapse;
                     
      }
     
      th, h1 {
        background-color: #edf797;
      }

      td,
      th {
        border: solid 1px #7e7c7c;
        padding: 2px;
        text-align: center;
      }


    </style>
</head>
<body>
    
</body>
</html>


<?php
include 'php/conexion.php';

// Obtenemos los datos del formulario
$foto = $_POST["foto"];
$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$codigo = $_POST["codigo"];
$cantidad = $_POST["cantidad"];
$precio = $_POST["precio"];
$fechaentrada = $_POST["fechaentrada"];
$fechavencimiento = $_POST["fechavencimiento"];


// Insertamos datos de registro a MySQL, usando consultas preparadas para evitar inyección SQL
$stmt = $connection->prepare("INSERT INTO producto (Foto, NombreProducto, Descripcion, Codigo, Cantidad, Precio, FechaEntrada,	
FechaVencimiento)  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssi", $foto, $nombre, $descripcion, $codigo, $cantidad, $precio, $fechaentrada, $fechavencimiento );

if ($stmt->execute()) {
    echo "<h3>Datos insertados correctamente</h3>";
} else {
    die("Error al insertar datos: " . $stmt->error);
}

// Consulta para seleccionar todos los registros de la tabla producto
//$consulta = "SELECT * FROM producto";
//$result = mysqli_query($connection, $consulta);
//
//if (!$result) {
//    die("Error en la consulta: " . mysqli_error($connection));
//}
//
//echo "<table border='1'>";
//echo "<tr>";
//echo "<th><h1>ID</h1></th>";
//echo "<th><h1>NombreProducto</h1></th>";
//echo "<th><h1>Descripcion</h1></th>";
//echo "<th><h1>Codigo</h1></th>";
//echo "<th><h1>Precio</h1></th>";
//echo "</tr>";
//
//// Mostramos los resultados de la consulta
//while ($colum = mysqli_fetch_assoc($result)) {
//    echo "<tr>";
//    echo "<td><h2>" . $colum['id'] . "</h2></td>";
//    echo "<td><h2>" . $colum['NombreProducto'] . "</h2></td>";
//    echo "<td><h2>" . $colum['Descripcion'] . "</h2></td>";
//    echo "<td><h2>" . $colum['Codigo'] . "</h2></td>";
//    echo "<td><h2>" . $colum['Precio'] . "</h2></td>";
//    echo "</tr>";
//}
//echo "</table>";
//
//// Cerramos la conexión
//mysqli_close($connection);
//
//echo '<a href="index.html">Volver Atrás</a>';
?>