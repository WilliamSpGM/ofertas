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
    <title>Administador W soluciones</title>
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
       
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- left sidebar -->
        <!-- ============================================================== -->
        <?php include 'menu.php';  ?>
        <!-- ============================================================== -->
        <!-- end left sidebar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    <!-- ============================================================== -->
                    <!-- pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">W soluciones / mayorista</h2>

                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="bodega.php" class="breadcrumb-link">Bodega</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Agregar productos</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>








                    <?php
include '../php/conexion.php';

// Asegúrate de que el ID del producto está definido y es un número entero
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Consultar la información del producto y sus detalles
    $query = "
        SELECT p.id, p.foto, p.nombre, p.descripcion, pd.fecha_entrada, pd.fecha_vencimiento, pd.precio_neto, pd.cantidad
        FROM producto p
        JOIN producto_detalles pd ON p.id = pd.producto_id
        WHERE p.id = ?";

    // Preparar la consulta
    $stmt = $connection->prepare($query);
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . $connection->error);
    }

    // Vincular el parámetro
    $stmt->bind_param("i", $id);

    // Ejecutar la consulta
    $stmt->execute();
    $result = $stmt->get_result();

    // Verificar si se encontró el producto
    if ($result->num_rows === 0) {
        die("Producto no encontrado.");
    }

    // Obtener el resultado
    $producto = $result->fetch_assoc();

    // Escapar los datos para seguridad
    $foto = htmlspecialchars($producto['foto']);
    $nombre = htmlspecialchars($producto['nombre']);
    $descripcion = htmlspecialchars($producto['descripcion']);
    $precio = htmlspecialchars($producto['precio_neto']);
    $cantidad = htmlspecialchars($producto['cantidad']);
    $fechavencimiento = htmlspecialchars($producto['fecha_vencimiento']);

    // Cerrar la consulta y la conexión
    $stmt->close();
    $connection->close();
} else {
    die("ID de producto no válido.");
}
?>

<div class="row">
    <div class="offset-xl-2 col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Editar Producto</h4>
                    </div>
                    <div class="card-body">
                        <form class="needs-validation" method="post" action="actualizar.php">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <div class="mb-3">
                                <label for="productImage">Foto del Producto</label><br>
                                <img src="../<?php echo $foto; ?>" width="100" alt="Imagen del producto">
                            </div>
                            <div class="mb-3">
                                <label for="productName">Nombre del Producto</label>
                                <input type="text" class="form-control" required name="nombre" value="<?php echo $nombre; ?>">
                                <div class="invalid-feedback">
                                    El nombre del producto es requerido.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="productDescription">Descripción</label>
                                <input type="text" class="form-control" required name="descripcion" value="<?php echo $descripcion; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="productPrice">Precio del Producto</label>
                                <input type="text" class="form-control" required name="precio" value="<?php echo $precio; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="productQuantity">Cantidad</label>
                                <input type="number" class="form-control" required name="cantidad" value="<?php echo $cantidad; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="expiryDate">Fecha de Vencimiento</label>
                                <input type="date" class="form-control" required name="fechavencimiento" value="<?php echo $fechavencimiento; ?>">
                                <div class="invalid-feedback">
                                    La fecha de vencimiento es requerida.
                                </div>
                            </div>
                            <hr class="mb-4">
                            <button class="btn btn-primary btn-lg btn-block" type="submit">Actualizar Producto</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>









                            <!-- ============================================================== -->
                            <!-- end pageheader  -->
                            <!-- ============================================================== -->

                            <!-- ============================================================== -->
                            <!-- footer -->
                            <!-- ============================================================== -->
                            <div class="footer">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-2">
                                            Copyright © 2024 Todos los derechos reservados <a href="https://colorlib.com/wp/">W Soluciones</a>.
                                        </div>

                                    </div>
                                </div>
                            </div>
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
                <!-- jquery 3.3.1  -->
                <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
                <!-- bootstap bundle js-->
                <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
                <!-- slimscroll js-->
                <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
                <!-- main js-->
                <script src="assets/libs/js/main-js.js"></script>
</body>


</html>