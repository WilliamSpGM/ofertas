<?php
session_start();
require('php/conexion.php'); // Asegúrate de que este archivo maneje la conexión a la base de datos

// Verificar si el cliente está autenticado
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit();
}

// Obtener los datos del carrito enviados desde el formulario
$cartDataJson = $_POST['cart'];
$cartData = json_decode($cartDataJson, true);

if (!$cartData) {
    die('Error al decodificar los datos del carrito.');
}

// Obtener datos del cliente
$cliente_id = $_SESSION['cliente_id'];
$query = "SELECT pais, estado, ciudad, direccion, codigo_postal, nombre, apellidos, Correo, telefono FROM clientes WHERE id = ?";
$stmt = $connection->prepare($query);

if (!$stmt) {
    die('Error en la preparación de la consulta: ' . $connection->error);
}

$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$result = $stmt->get_result();

if ($cliente_data = $result->fetch_assoc()) {
    $nombre = htmlspecialchars($cliente_data['nombre']);
    $apellidos = htmlspecialchars($cliente_data['apellidos']);
} else {
    die('Datos del cliente no encontrados.');
}
$stmt->close();

// Obtener la fecha y hora actual
$fechaCompra = date('Y-m-d H:i:s');

// Guardar los datos de la compra en la base de datos
$query = "INSERT INTO compras (cliente_id, fecha_compra, total) VALUES (?, ?, ?)";
$stmt = $connection->prepare($query);

if (!$stmt) {
    die('Error en la preparación de la consulta: ' . $connection->error);
}

$total = array_sum(array_column($cartData, 'subtotal'));
$stmt->bind_param("isd", $cliente_id, $fechaCompra, $total);
if (!$stmt->execute()) {
    die('Error al guardar los datos de la compra: ' . $stmt->error);
}
$compra_id = $stmt->insert_id; // Obtener el ID de la compra recién insertada
$stmt->close();

// Guardar los detalles de la compra y descontar del inventario
foreach ($cartData as $item) {
    $productId = $item['id'];
    $quantityToDeduct = $item['quantity'];
    $subtotal = $item['subtotal'];

    // Obtener las cantidades del inventario por fecha de vencimiento (FIFO)
    $inventoryQuery = "SELECT id, cantidad, fecha_vencimiento, precio_de_venta FROM producto_detalles WHERE producto_id = ? AND cantidad > 0 ORDER BY fecha_vencimiento ASC";
    $inventoryStmt = $connection->prepare($inventoryQuery);

    if (!$inventoryStmt) {
        die('Error en la preparación de la consulta: ' . $connection->error);
    }

    $inventoryStmt->bind_param("i", $productId);
    $inventoryStmt->execute();
    $inventoryResult = $inventoryStmt->get_result();

    while ($quantityToDeduct > 0 && $inventoryItem = $inventoryResult->fetch_assoc()) {
        $inventoryId = $inventoryItem['id'];
        $inventoryQuantity = $inventoryItem['cantidad'];
        $expirationDate = $inventoryItem['fecha_vencimiento'];
        $precioVenta = $inventoryItem['precio_de_venta']; // Obtener el precio de venta
    
        if ($inventoryQuantity > 0) {
            if ($inventoryQuantity >= $quantityToDeduct) {
                // Descontar la cantidad requerida y actualizar el inventario
                $newQuantity = $inventoryQuantity - $quantityToDeduct;
                $updateQuery = "UPDATE producto_detalles SET cantidad = ? WHERE id = ?";
                $updateStmt = $connection->prepare($updateQuery);
                $updateStmt->bind_param("ii", $newQuantity, $inventoryId);
                $updateStmt->execute();
                $updateStmt->close();
    
                // Guardar los detalles de la compra
                $subtotal = $quantityToDeduct * $precioVenta;
                $query = "INSERT INTO detalle_compras (compra_id, producto_id, cantidad, subtotal, fecha_vencimiento, precio_neto, fecha_compra) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $connection->prepare($query);
                if (!$stmt) {
                    die('Error en la preparación de la consulta: ' . $connection->error);
                }
                $stmt->bind_param("iiidsds", $compra_id, $productId, $quantityToDeduct, $subtotal, $expirationDate, $precioVenta, $fechaCompra);
                if (!$stmt->execute()) {
                    die('Error al guardar los detalles de la compra: ' . $stmt->error);
                }
                $stmt->close();
    
                $quantityToDeduct = 0; // Todo el quantityToDeduct ha sido deducido
            } else {
                // Descontar toda la cantidad disponible y continuar con el siguiente registro
                $updateQuery = "UPDATE producto_detalles SET cantidad = 0 WHERE id = ?";
                $updateStmt = $connection->prepare($updateQuery);
                $updateStmt->bind_param("i", $inventoryId);
                $updateStmt->execute();
                $updateStmt->close();
    
                // Guardar los detalles de la compra
                $subtotal = $inventoryQuantity * $precioVenta;
                $query = "INSERT INTO detalle_compras (compra_id, producto_id, cantidad, subtotal, fecha_vencimiento, precio_neto, fecha_compra) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $connection->prepare($query);
                if (!$stmt) {
                    die('Error en la preparación de la consulta: ' . $connection->error);
                }
                $stmt->bind_param("iiidsds", $compra_id, $productId, $inventoryQuantity, $subtotal, $expirationDate, $precioVenta, $fechaCompra);
                if (!$stmt->execute()) {
                    die('Error al guardar los detalles de la compra: ' . $stmt->error);
                }
                $stmt->close();
    
                $quantityToDeduct -= $inventoryQuantity; // Reducir la cantidad restante a deducir
            }
        }
    }
    $inventoryStmt->close();
}

// Limpiar el carrito
$_SESSION['cart'] = [];

// Mostrar HTML con la información de la compra
?>



















<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Registrada</title>
    <link rel="stylesheet" href="path/to/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 20px;
            max-width: 800px;
            width: 100%;
        }
        .table thead th {
            background-color: #007bff;
            color: #ffffff;
        }
        .table tbody tr:nth-child(odd) {
            background-color: #f1f1f1;
        }
        .table tfoot th {
            background-color: #e9ecef;
        }
        .btn {
            margin-right: 10px;
        }
    </style>
</head>

<?php
// Suponiendo que $cartData contiene los datos del carrito como un array asociativo
$cartDataJson = json_encode($cartData);
?>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Compra Registrada</h1>
        <p class="text-center"><strong>Cliente:</strong> <?php echo htmlspecialchars($nombre . ' ' . $apellidos); ?></p>
        <p class="text-center"><strong>Fecha de Compra:</strong> <?php echo htmlspecialchars($fechaCompra); ?></p>
        <h3 class="text-center mt-4 mb-3">Detalles de la Compra</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Producto</th>
                    <th>Nombre</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($cartData as $item) {
                    $productId = $item['id'];
                    $quantity = $item['quantity'];
                    $subtotal = $item['subtotal'];

                    // Obtener detalles del producto
                    $productQuery = "SELECT nombre FROM producto WHERE id = ?";
                    $productStmt = $connection->prepare($productQuery);

                    if (!$productStmt) {
                        die('Error en la preparación de la consulta: ' . $connection->error);
                    }

                    $productStmt->bind_param("i", $productId);
                    $productStmt->execute();
                    $productResult = $productStmt->get_result();

                    if ($product = $productResult->fetch_assoc()) {
                        $productName = htmlspecialchars($product['nombre']);
                    } else {
                        $productName = 'Nombre no disponible'; // O algún valor predeterminado
                    }

                    echo "<tr>
                            <td>{$productId}</td>
                            <td>{$productName}</td>
                            <td>{$quantity}</td>
                            <td>" . number_format($subtotal, 2) . "</td>
                          </tr>";

                    $productStmt->close();
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th><?php echo number_format($total, 2); ?></th>
                </tr>
            </tfoot>
        </table>
        <div class="text-center mt-4">
            <a href="cart.php" class="btn btn-primary" onclick="return confirm('Los productos fueron comprados. Volviendo al carrito y limpiando el carrito...');">Volver al carrito</a>
            <form action="generate_receipt.php" method="post">
                <input type="hidden" name="cart" value='<?php echo htmlspecialchars($cartDataJson); ?>' />
                <input type="submit" value="Generar recibo" />
            </form>
        </div>
    </div>
    <script src="path/to/bootstrap.bundle.min.js"></script>
    <script>
        function redirectToReceipt() {
            window.location.href = "generate_receipt.php";
        }
    </script>
</body>

</html>
