<?php
// Iniciar la sesión
session_start();
include 'php/conexion.php'; // Asegúrate de que este archivo maneje la conexión a la base de datos

// Verificar si el cliente está autenticado
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit();
}

$cliente_id = $_SESSION['cliente_id'];

// Consultar la base de datos para obtener el nombre y apellidos del cliente
$query = "SELECT nombre, apellidos FROM clientes WHERE id = ?";
$stmt = $connection->prepare($query); // Usamos consultas preparadas para evitar SQL injection

// Verificar si la consulta se preparó correctamente
if (!$stmt) {
    die('Error en la preparación de la consulta: ' . $connection->error);
}

$stmt->bind_param("i", $cliente_id); // "i" indica que el parámetro es un entero
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $nombre = htmlspecialchars($row['nombre']);
    $apellidos = htmlspecialchars($row['apellidos']);
} else {
    $nombre = 'Nombre no disponible';
    $apellidos = 'Apellidos no disponibles';
}

$stmt->close();
$connection->close();

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Ofertas Quibdó Mayorista</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'nanvar.php'; ?>
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="table-responsive">
                <h1>Carrito de Compras</h1>
                <p class="mb-0 mt-4">Cliente: <?php echo $nombre . ' ' . $apellidos; ?></p>

                <?php if (count($cart) > 0) : ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Productos</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Descripción</th>
                                    <th scope="col">Fecha de Vencimiento</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Subtotal</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $product) : ?>
                                    <tr data-id="<?php echo $product['id']; ?>">
                                        <th scope="row">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars($product['Foto']); ?>" class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;" alt="">
                                            </div>
                                        </th>
                                        <td><p class="mb-0 mt-4"><?php echo htmlspecialchars($product['nombre']); ?></p></td>
                                        <td><p class="mb-0 mt-4"><?php echo htmlspecialchars($product['Descripcion']); ?></p></td>
                                        <td><p class="mb-0 mt-4"><?php echo htmlspecialchars($product['fecha_vencimiento']); ?></p></td>
                                        <td class="price" data-price="<?php echo htmlspecialchars($product['precio_de_venta']); ?>">
                                            <p class="mb-0 mt-4"><?php echo number_format($product['precio_de_venta'], 2); ?></p>
                                        </td>
                                        <td>
                                            <div class="input-group quantity mt-4" style="width: 100px;">
                                                <div class="input-group-btn">
                                                    <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </div>
                                                <input type="text" class="form-control form-control-sm text-center border-0 quantity-input" value="1">
                                                <div class="input-group-btn">
                                                    <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="subtotal">
                                            <p class="mb-0 mt-4"><?php echo number_format($product['precio_de_venta'], 2); ?></p>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger btn-remove mt-4">Eliminar</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?> 
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <p>Tu carrito está vacío.</p>
                <?php endif; ?>
            </div>

            <div class="row g-4 justify-content-end">
                <div class="col-8"></div>
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                    <div class="bg-light rounded">
                        <div class="p-4">
                            <h1 class="display-6 mb-4">Carrito <span class="fw-normal">Total</span></h1>
                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="mb-0 me-4">Subtotal:</h5>
                                <p class="mb-0 cart-total">$0.00</p>
                            </div>
                            <form action="registro_de_venta.php" method="post">
                                <input type="hidden" name="cart" id="cart-data">
                                <button class="btn border-secondary rounded-pill px-4 py-3 text-brack text-uppercase mb-4 ms-4" type="submit">Realizar pago</button>
                            </form>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).ready(function() {
        // Función para actualizar el subtotal de un producto en una fila específica
        function updateSubtotal(productRow) {
            var price = parseFloat(productRow.find('.price').data('price'));
            var quantity = parseInt(productRow.find('.quantity-input').val());
            var subtotal = price * quantity;
            productRow.find('.subtotal p').text(subtotal.toFixed(2));
            return subtotal;
        }

        // Función para actualizar el total del carrito sumando los subtotales de todos los productos
        function updateTotal() {
            var total = 0;
            $('tbody tr').each(function() {
                total += updateSubtotal($(this));
            });
            $('.cart-total').text('$' + total.toFixed(2));
        }

        $('.btn-plus').click(function() {
            var $input = $(this).closest('.quantity').find('.quantity-input');
            var value = parseInt($input.val());
            $input.val(value + 1);
            updateTotal();
        });

        $('.btn-minus').click(function() {
            var $input = $(this).closest('.quantity').find('.quantity-input');
            var value = parseInt($input.val());
            if (value > 1) {
                $input.val(value - 1);
                updateTotal();
            }
        });

        $('.btn-remove').click(function() {
            var $row = $(this).closest('tr');
            var productId = $row.data('id');
            $.ajax({
                url: 'remove_from_cart.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ id: productId }),
                success: function(response) {
                    console.log('Response:', response);
                    try {
                        var jsonResponse = JSON.parse(response);
                        if (jsonResponse.status === 'success') {
                            $row.remove();
                            updateTotal();
                        } else {
                            alert('Error al eliminar el producto del carrito.');
                        }
                    } catch (e) {
                        console.error('Parsing error:', e);
                        alert('Error al eliminar el producto del carrito.');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX error:', textStatus, errorThrown);
                    alert('Error al eliminar el producto del carrito.');
                }
            });
        });

        // Al hacer clic en "Realizar pago", se recopila la información del carrito y se envía al servidor
        $('form').submit(function(event) {
            var cartData = [];
            $('tbody tr').each(function() {
                var $row = $(this);
                var productId = $row.data('id');
                var quantity = parseInt($row.find('.quantity-input').val());
                var subtotal = parseFloat($row.find('.subtotal p').text());
                cartData.push({
                    id: productId,
                    quantity: quantity,
                    subtotal: subtotal
                });
            });
            $('#cart-data').val(JSON.stringify(cartData));
        });

        // Inicializar el total del carrito
        updateTotal();
    });
    </script>
</body>

</html>
