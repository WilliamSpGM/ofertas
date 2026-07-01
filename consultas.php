<?php
include 'php/conexion.php';

// Consulta para seleccionar todos los registros de la tabla producto
  // Consulta base
  $consulta = "SELECT p.*, pd.precio_de_venta, pd.fecha_vencimiento, pd.cantidad 
  FROM producto p
  LEFT JOIN producto_detalles pd ON p.id = pd.producto_id";
$result = mysqli_query($connection, $consulta);

if (!$result) {
    die("Error en la consulta: " . mysqli_error($connection));
}

// Almacenamos los resultados en un array
$productos = [];
while ($colum = mysqli_fetch_assoc($result)) {
    $productos[] = $colum;
}

// Cerramos la conexión
mysqli_close($connection);
?>

<!-- Generamos la tabla HTML con los datos obtenidos -->
<table class="table">
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Foto</th>
        <th scope="col">NombreProducto</th>
        <th scope="col">Descripcion</th>
        <th scope="col">cantidad</th>
        <th scope="col">Precio</th>
        
    </tr>
    <?php foreach ($productos as $producto): ?>
        <tr>
            <td><?php echo htmlspecialchars($producto['id']); ?></td>
            <td><img src="<?php echo substr($producto['Foto'],0); ?>" width="50" alt="<?php echo htmlspecialchars($producto['Foto'],3); ?>"></td>
            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
            <td><?php echo htmlspecialchars($producto['Descripcion']); ?></td>
            <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
            <td>$ <?php echo htmlspecialchars($producto['precio_de_venta']); ?></td>
            
        </tr>
    <?php endforeach; ?>
</table>


