<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="path_to_your_css_file.css">
</head>
<body>
 

    <h1>Carrito de Compras</h1>
    <?php if (count($cart) > 0) : ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre del Producto</th>
                    <th>Descripción</th>
                    <th>Fecha de Vencimiento</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $product) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['NombreProducto']); ?></td>
                        <td><?php echo htmlspecialchars($product['Descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($product['FechaVencimiento']); ?></td>
                        <td><?php echo number_format($product['Precio'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>Tu carrito está vacío.</p>
    <?php endif; ?>
</body>
</html>