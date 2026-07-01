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
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="index.html">W Soluciones</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">

                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="assets/images/avatar-1.jpg" alt="" class="user-avatar-md rounded-circle"></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name">John Abraham </h5>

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
        <?php include 'menu.php';  ?>
        <!-- ============================================================== -->
        <!-- end left sidebar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->

        <?php
        include '../php/conexion.php';

        // Obtener la fecha actual
        $fecha_actual = date('Y-m-d');

        // Consulta para seleccionar los productos que están a 7 días o menos de vencer
        $consulta = "
    SELECT p.id, p.Foto, p.nombre, p.Descripcion, p.Oferta, p.DescuentoAplicado, p.porcentaje_ganancia,
           MIN(pd.fecha_entrada) as fecha_entrada,
           MIN(pd.fecha_vencimiento) as fecha_vencimiento,
           MIN(pd.precio_neto) as precio_neto,  -- Seleccionando el valor mínimo de precio_neto
           MIN(pd.precio_de_venta) as precio_de_venta, -- Seleccionando el valor mínimo de precio_de_venta
           SUM(pd.cantidad) AS total_cantidad
    FROM producto p
    LEFT JOIN producto_detalles pd ON p.id = pd.producto_id
    WHERE pd.fecha_vencimiento <= DATE_ADD('$fecha_actual', INTERVAL 7 DAY)
    GROUP BY p.id, p.Foto, p.nombre, p.Descripcion, p.Oferta, p.DescuentoAplicado, p.porcentaje_ganancia
    HAVING MIN(pd.fecha_vencimiento) >= '$fecha_actual'
";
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
                                            <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Inicio</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Bodega de productos</li>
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
                    // Supongamos que ya tienes una consulta para obtener los datos de los productos
                    // y los resultados están almacenados en un array $productos

                    $neto = 0;  // Para almacenar el total de precios netos mostrados en la tabla
                    $venta = 0; // Para almacenar el total de precios de venta mostrados en la tabla
                    ?>



                    <div class="row g-4">
                        <?php foreach ($productos as $producto) : ?>
                            <div class="col-3">
                                <div class="product-thumbnail">
                                    <div class="product-img-head">
                                        <div class="product-img">
                                            <img src="<?php echo substr($producto['Foto'], 0); ?>" width="300" alt="<?php echo htmlspecialchars($producto['Foto'], ENT_QUOTES); ?>">
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <div class="product-content-head">
                                            <h3 class="product-title"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                                            <div class="product-price"> precio neto : $<?php echo htmlspecialchars($producto['precio_neto']); ?></div>
                                            <p class="m-0">Precio de venta: <?php echo htmlspecialchars($producto['precio_de_venta']); ?></p>
                                            <p class="m-0"><?php echo htmlspecialchars($producto['Descripcion']); ?></p>
                                            <p class="m-0">Procentaje de ganancia: <?php echo htmlspecialchars($producto['porcentaje_ganancia']); ?></p>
                                            <p class="m-0">Cantidad: <?php echo htmlspecialchars($producto['total_cantidad']); ?></p>
                                            <?php
                                            // Sumar los precios netos y de venta de los productos mostrados
                                            $neto += $producto['precio_neto'];
                                            $venta += $producto['precio_de_venta'];
                                            ?>

                                        </div>
                                        <div class="product-btn center">
                                            <!-- Formulario para editar el producto -->
                                            <form class="col mb-2  " method="get" action="FIFOProducto.php">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
                                                <input type="submit" value="FIFO De Producto" class="btn btn-primary">
                                            </form>

                                            <!-- Formulario para eliminar el producto -->
                                            <form class="col mt-1" method="post" action="eliminar.php" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
                                                <input type="submit" value="Eliminar producto" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                    <!-- Contenedor con fondo blanco y padding usando clases de Bootstrap -->
                    <div class="bg-white p-4">
                        <?php
                        // Calcula la diferencia entre los precios netos y de venta de los productos mostrados
                        $diferencia = $venta - $neto;
                        ?>

                        <!-- Tabla estilizada con Bootstrap -->
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th colspan="6"><strong>Datos:</strong></th>
                                    <th><strong>Total de neto</strong></th>
                                    <th><strong>Total de venta</strong></th>
                                    <th><strong>Margen de ganancias</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6"><strong>Las pérdidas estimadas son:</strong></td>
                                    <td><?php echo number_format($neto, 2); ?></td>
                                    <td><?php echo number_format($venta, 2); ?></td>
                                    <td><?php echo number_format($diferencia, 2); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                </div>
                <!-- ============================================================== -->
                <!-- footer -->
                <!-- ============================================================== -->
                <div class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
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
    <!-- jquery 3.3.1 -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <!-- bootstap bundle js -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- slimscroll js -->
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <!-- main js -->
    <script src="assets/libs/js/main-js.js"></script>
</body>

</html>