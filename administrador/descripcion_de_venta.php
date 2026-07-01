<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <title>Detalles de la Compra</title>
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="index.html">W Soluciones</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="assets/images/avatar-1.jpg" alt="" class="user-avatar-md rounded-circle">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name">John Abraham</h5>
                                </div>
                                <a class="dropdown-item" href="#"><i class="fas fa-user mr-2"></i>Cuenta</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-cog mr-2"></i>Ajustes</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-power-off mr-2"></i>Cerrar sesión</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- left sidebar -->
        <!-- ============================================================== -->
        <?php include 'menu.php'; ?>
        <!-- ============================================================== -->
        <!-- end left sidebar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content">
                    <!-- ============================================================== -->
                    <!-- pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">Detalles de la Compra</h2>
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="lista_de_ventas.php" class="breadcrumb-link">Lista de ventas</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Detalles de la Compra</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->

                    <?php
// Incluir la conexión a la base de datos
include '../php/conexion.php';

// Obtener el ID de la venta desde la URL
$venta_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consultar los detalles de la venta
$consulta_venta = "
    SELECT 
        c.id AS cliente_id, 
        CONCAT(c.nombre, ' ', c.apellidos) AS nombre_cliente, 
        v.fecha_compra, 
        v.total
    FROM compras v
    LEFT JOIN clientes c ON v.cliente_id = c.id
    WHERE v.id = $venta_id";
        
$result_venta = mysqli_query($connection, $consulta_venta);

if (!$result_venta) {
    die("Error en la consulta: " . mysqli_error($connection));
}

$venta = mysqli_fetch_assoc($result_venta);

// Consultar los productos de la venta
$consulta_detalles = "
    SELECT 
        p.id,
        p.nombre, 
        d.cantidad, 
        d.subtotal, 
        d.precio_neto
    FROM detalle_compras d
    LEFT JOIN producto p ON d.producto_id = p.id
    WHERE d.compra_id = $venta_id";

$result_detalles = mysqli_query($connection, $consulta_detalles);

if (!$result_detalles) {
    die("Error en la consulta: " . mysqli_error($connection));
}
?>


                    <div class="container-custom mt-5 bg-white">
                        <h1 class="text-center mb-4">Compra Registrada</h1>
                        <p class="text-center"><strong>Cliente:</strong> <?php echo htmlspecialchars($venta['nombre_cliente']); ?></p>
                        <p class="text-center"><strong>Fecha de Compra:</strong> <?php echo htmlspecialchars(date('d-m-Y', strtotime($venta['fecha_compra']))); ?></p>
                        <h3 class="text-center mt-4 mb-3">Detalles de la Compra</h3>
                        <table class="table table-striped table-custom">
                            <thead>
                                <tr>
                                    <th>ID Producto</th>
                                    <th>Nombre</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($detalle = mysqli_fetch_assoc($result_detalles)) :
                                    // Calcular el subtotal
                                    $subtotal = $detalle['cantidad'] * $detalle['precio_neto'];
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($detalle['id']); ?></td>
                                        <td><?php echo htmlspecialchars($detalle['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($detalle['cantidad']); ?></td>
                                        <td>$ <?php echo htmlspecialchars(number_format($detalle['precio_neto'], 2)); ?></td>
                                        <td>$ <?php echo htmlspecialchars(number_format($subtotal, 2)); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php mysqli_free_result($result_detalles); // Liberar el resultado 
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
                    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
                    <!-- ============================================================== -->
                    <!-- end footer -->
                    <!-- ============================================================== -->
                </div>
                <!-- ============================================================== -->
                <!-- end wrapper  -->
                <!-- ============================================================== -->
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- end main wrapper  -->
        <!-- ============================================================== -->
        <!-- Optional JavaScript -->
        <!-- jquery 3.3.1 -->
        <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
        <!-- bootstrap bundle js -->
        <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
        <!-- slimscroll js -->
        <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
        <!-- main js -->
        <script src="assets/libs/js/main-js.js"></script>
</body>

</html>