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
    <link rel="stylesheet" href="assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
    <title>Administador W soluciones</title>
</head>



<?php
include '../php/conexion.php';

// Consulta para seleccionar todos los registros de la tabla producto
$consulta = "SELECT p.*, pd.precio_de_venta, pd.precio_neto, pd.fecha_vencimiento, pd.fecha_entrada, pd.cantidad 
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
                                            <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Inicio</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Ventas</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ecommerce-widget">
                        <div class="row">
                            <!-- recent orders  -->
                            <!-- ============================================================== -->
                            <div class="col-12">
                                <div class="card">
                                    <h5 class="card-header">PRODUCTOS</h5>
                                    <div class="card-body p-0">
                                        <div class="col-12">
                                            <div class="card">
                                                <h5 class="card-header">LISTA DE PRODUCTOS</h5>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive">
                                                        <table class="table">
                                                            <thead class="bg-light">
                                                                <tr class="border-0">
                                                                    <th class="border-0">ID</th>
                                                                    <th class="border-0">Foto</th>
                                                                    <th class="border-0">Nombre Producto</th>
                                                                    <th class="border-0">F. Entrada</th>
                                                                    <th class="border-0">F. Vencimiento</th>
                                                                    <th class="border-0">Cantidad</th>
                                                                    <th class="border-0">P. Neto</th>
                                                                    <th class="border-0">P. Venta</th>
                                                                    <th class="border-0">% De Ganacia</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $contador = 0;
                                                                foreach ($productos as $producto) :
                                                                    // Calcular la fecha de vencimiento y la fecha de hoy
                                                                    $fecha_vencimiento = new DateTime($producto['fecha_vencimiento']);
                                                                    $hoy = new DateTime();

                                                                    // Verificar si el producto está vencido
                                                                    if ($fecha_vencimiento < $hoy) {
                                                                        continue; // Saltar a la siguiente iteración si el producto está vencido
                                                                    }

                                                                    // Calcular la diferencia en días entre hoy y la fecha de vencimiento
                                                                    $diferencia_dias = $fecha_vencimiento->diff($hoy)->days;
                                                                    $esta_vencido = $fecha_vencimiento < $hoy;

                                                                    // Verificar si el producto está por vencer (7 días o menos)
                                                                    $venciendo = !$esta_vencido && $diferencia_dias <= 7;

                                                                    // Limitar la visualización a un máximo de 6 productos
                                                                    if ($contador >= 6) {
                                                                        break;
                                                                    }
                                                                ?>
                                                                    <tr>
                                                                        <td style="<?php echo $venciendo ? 'background-color: #f8d7da;' : ''; ?>">
                                                                            <?php echo htmlspecialchars($producto['id']); ?>
                                                                        </td>
                                                                        <td><img src="<?php echo substr($producto['Foto'], 0); ?>" width="50" alt="<?php echo htmlspecialchars($producto['Foto'], ENT_QUOTES); ?>"></td>
                                                                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                                                        <?php
                                                                        $fecha_entrada = new DateTime($producto['fecha_entrada']);
                                                                        $fecha_entrada_formateada = $fecha_entrada->format('d m Y');
                                                                        ?>
                                                                        <td><?php echo htmlspecialchars($fecha_entrada_formateada); ?> </td>
                                                                        <?php
                                                                        $fecha_vencimiento_formateada = $fecha_vencimiento->format('d m Y');
                                                                        ?>
                                                                        <td><?php echo htmlspecialchars($fecha_vencimiento_formateada) ?></td>
                                                                        <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                                                        <td>$ <?php echo htmlspecialchars($producto['precio_neto']); ?></td>
                                                                        <td>$ <?php echo htmlspecialchars($producto['precio_de_venta']); ?></td>
                                                                        <td><?php echo htmlspecialchars($producto['porcentaje_ganancia']); ?> %</td>
                                                                    </tr>
                                                                <?php
                                                                    $contador++;
                                                                endforeach;
                                                                ?>

                                                                <tr>
                                                                    <td  colspan="9"><a href="bodega.php" class="btn btn-primary  float-right">Ver más</a></td>
                                                                </tr>
                                                            </tbody>

                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ============================================================== -->
                                        <!-- end recent orders  -->


                                        <!-- ============================================================== -->
                                        <!-- end customer acquistion  -->
                                        <!-- ============================================================== -->
                                        <?php
                                        // Supongamos que ya tienes una consulta para obtener los datos de los productos
                                        // y los resultados están almacenados en un array $productos

                                        $neto = 0;  // Para almacenar el total de precios netos mostrados en la tabla
                                        $venta = 0; // Para almacenar el total de precios de venta mostrados en la tabla
                                        ?>
                                    </div>
                                    <div class="row"></div>
                                    <div class="col-12">
                                        <div class="card">
                                            <h5 class="card-header">PRODUCTOS A CADUCAR (7 DÍAS O MENOS)</h5>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead class="bg-light">
                                                            <tr class="border-0">
                                                                <th class="border-0">ID</th>
                                                                <th class="border-0">Foto</th>
                                                                <th class="border-0">Nombre Producto</th>
                                                                <th class="border-0">F. Entrada</th>
                                                                <th class="border-0">F. Vencimiento</th>
                                                                <th class="border-0">Cantidad</th>
                                                                <th class="border-0">P. Neto</th>
                                                                <th class="border-0">P. Venta</th>
                                                                <th class="border-0">% De Ganancia</th>
                                                            </tr>
                                                        </thead>
                                                        <?php
                                                        $contador = 0;
                                                        $fecha_actual = new DateTime();
                                                        foreach ($productos as $producto) {
                                                            $fecha_vencimiento = new DateTime($producto['fecha_vencimiento']);

                                                            // Verificar si el producto ya está vencido
                                                            if ($fecha_vencimiento < $fecha_actual) {
                                                                continue; // Saltar a la siguiente iteración si el producto está vencido
                                                            }

                                                            // Verificar si el producto tiene todos los datos necesarios
                                                            if (empty($producto['id']) || empty($producto['nombre']) || empty($producto['fecha_entrada']) || empty($producto['fecha_vencimiento']) || empty($producto['cantidad']) || empty($producto['precio_neto']) || empty($producto['precio_de_venta'])) {
                                                                continue; // Saltar a la siguiente iteración si falta algún dato
                                                            }
                                                            $intervalo = $fecha_actual->diff($fecha_vencimiento)->days;
                                                            // Mostrar solo los productos que están por vencer en 7 días o menos
                                                            if ($intervalo <= 7) {
                                                        ?>
                                                                <tr>
                                                                    <td style="<?php echo $venciendo ? 'background-color: #f8d7da;' : ''; ?>"><?php echo htmlspecialchars($producto['id']); ?></td>
                                                                    <td><img src="<?php echo substr($producto['Foto'], 0); ?>" width="50" alt="<?php echo htmlspecialchars($producto['Foto'], ENT_QUOTES); ?>"></td>
                                                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                                                    <?php
                                                                    $fecha_entrada = new DateTime($producto['fecha_entrada']);
                                                                    $fecha_entrada_formateada = $fecha_entrada->format('d m Y');
                                                                    ?>
                                                                    <td><?php echo htmlspecialchars($fecha_entrada_formateada); ?> </td>
                                                                    <?php
                                                                    $fecha_vencimiento_formateada = $fecha_vencimiento->format('d m Y');
                                                                    ?>
                                                                    <td><?php echo htmlspecialchars($fecha_vencimiento_formateada) ?></td>
                                                                    <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                                                    <td>$ <?php echo htmlspecialchars($producto['precio_neto']); ?></td>
                                                                    <td>$ <?php echo htmlspecialchars($producto['precio_de_venta']); ?></td>
                                                                    <td><?php echo htmlspecialchars($producto['porcentaje_ganancia']); ?> %</td>
                                                                </tr>
                                                        <?php
                                                                // Sumar los precios netos y de venta de los productos mostrados
                                                                $neto += $producto['precio_neto'];
                                                                $venta += $producto['precio_de_venta'];

                                                                $contador++;
                                                            }
                                                        }
                                                        ?>
                                                        <?php
                                                        // resta los precios netos y de venta de los productos mostrado
                                                        $diferencia = $venta - $neto;
                                                        ?>
                                                        <tr>
                                                            <td colspan="6"><strong>Datos:</strong></td>
                                                            <td colspan="1"><strong>Total de neto</strong></td>
                                                            <td colspan="1"><strong>Total de venta</strong></td>
                                                            <td colspan="1"><strong>Margen de ganacias</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6"><strong>Las pérdidas estimadas son:</strong></td>
                                                            <td colspan="1"><strong><?php echo number_format($neto, 2); ?></strong></td>
                                                            <td colspan="1"><strong><?php echo number_format($venta, 2); ?></strong></td>
                                                            <td colspan="1"><strong><?php echo number_format($diferencia, 2); ?></strong></td>
                                                        </tr>
                                                        <td colspan="9"><a href="bodega_vencimiento.php" class="btn btn-primary float-right">Ver más</a></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-12">
                                        <div class="card">
                                            <h5 class="card-header">PRODUCTOS VENCIDOS</h5>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead class="bg-light">
                                                            <tr class="border-0">
                                                                <th class="border-0">ID</th>
                                                                <th class="border-0">Foto</th>
                                                                <th class="border-0">Nombre Producto</th>
                                                                <th class="border-0">F. Entrada</th>
                                                                <th class="border-0">F. Vencimiento</th>
                                                                <th class="border-0">Cantidad</th>
                                                                <th class="border-0">P. Neto</th>
                                                                <th class="border-0">P. Venta</th>
                                                                <th class="border-0">% De Ganancia</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $contador = 0;
                                                            $fecha_actual = new DateTime();
                                                            $neto = 0;
                                                            $venta = 0;

                                                            foreach ($productos as $producto) {
                                                                $fecha_vencimiento = new DateTime($producto['fecha_vencimiento']);

                                                                // Verificar si el producto ya está vencido
                                                                if ($fecha_vencimiento >= $fecha_actual) {
                                                                    continue; // Saltar a la siguiente iteración si el producto no está vencido
                                                                }

                                                                // Verificar si el producto tiene todos los datos necesarios
                                                                if (empty($producto['id']) || empty($producto['nombre']) || empty($producto['fecha_entrada']) || empty($producto['fecha_vencimiento']) || empty($producto['cantidad']) || empty($producto['precio_neto']) || empty($producto['precio_de_venta'])) {
                                                                    continue; // Saltar a la siguiente iteración si falta algún dato
                                                                }
                                                            ?>
                                                                <tr>
                                                                    <td style="background-color: #f91e00;"><?php echo htmlspecialchars($producto['id']); ?></td>
                                                                    <td><img src="<?php echo substr($producto['Foto'], 0); ?>" width="50" alt="<?php echo htmlspecialchars($producto['Foto'], ENT_QUOTES); ?>"></td>
                                                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                                                    <?php
                                                                    $fecha_entrada = new DateTime($producto['fecha_entrada']);
                                                                    $fecha_entrada_formateada = $fecha_entrada->format('d m Y');
                                                                    ?>
                                                                    <td><?php echo htmlspecialchars($fecha_entrada_formateada); ?> </td>
                                                                    <?php
                                                                    $fecha_vencimiento_formateada = $fecha_vencimiento->format('d m Y');
                                                                    ?>
                                                                    <td><?php echo htmlspecialchars($fecha_vencimiento_formateada) ?></td>
                                                                    <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                                                    <td>$ <?php echo htmlspecialchars($producto['precio_neto']); ?></td>
                                                                    <td>$ <?php echo htmlspecialchars($producto['precio_de_venta']); ?></td>
                                                                    <td><?php echo htmlspecialchars($producto['porcentaje_ganancia']); ?> %</td>
                                                                </tr>
                                                            <?php
                                                                // Sumar los precios netos y de venta de los productos mostrados
                                                                $neto += $producto['precio_neto'];
                                                                $venta += $producto['precio_de_venta'];

                                                                $contador++;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="6"><strong>Datos:</strong></td>
                                                                <td colspan="1"><strong>Total de neto</strong></td>
                                                                <td colspan="1"><strong>Total de venta</strong></td>
                                                                <td colspan="1"><strong>Margen de ganancia</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="6"><strong>Las pérdidas estimadas son:</strong></td>
                                                                <td colspan="1"><strong><?php echo number_format($neto, 2); ?></strong></td>
                                                                <td colspan="1"><strong><?php echo number_format($venta, 2); ?></strong></td>
                                                                <td colspan="1"><strong><?php echo number_format($venta - $neto, 2); ?></strong></td>
                                                            </tr>
                                                            <!--<tr>-->
                                                            <!--    <td colspan="9"><a href="bodega_vencimiento.php" class="btn btn-outline-light float-right">Ver más</a></td>
                                                            </tr>-->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="row">

                                        <!-- ============================================================== -->
                                        <!-- end product category  -->
                                        <!-- product sales  -->
                                        <!-- ============================================================== -->
                                        <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <!-- <div class="float-right">
                                                <select class="custom-select">
                                                    <option selected>Today</option>
                                                    <option value="1">Weekly</option>
                                                    <option value="2">Monthly</option>
                                                    <option value="3">Yearly</option>
                                                </select>
                                            </div> -->
                                                    <h5 class="mb-0"> Estimaciones</h5>
                                                </div>
                                                <div class="card-body">
                                                    <?php
                                                    include '../php/conexion.php';

                                                    // Consulta para obtener la cantidad total vendida por producto
                                                    $consulta = "SELECT p.nombre, SUM(dc.cantidad) AS total_vendido
                                                                                                                                                                                                                                                                                                                                                                            FROM detalle_compras dc
                                                    JOIN producto p ON dc.producto_id = p.id
                                                    GROUP BY p.nombre";

                                                    $result = mysqli_query($connection, $consulta);

                                                    if (!$result) {
                                                        die("Error en la consulta: " . mysqli_error($connection));
                                                    }

                                                    // Almacenar los resultados en arrays
                                                    $productos = [];
                                                    $cantidades = [];
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        $productos[] = $row['nombre'];
                                                        $cantidades[] = (int)$row['total_vendido'];
                                                    }

                                                    // Cerrar la conexión
                                                    mysqli_close($connection);
                                                    ?>

                                                    <!-- Incluir Chart.js -->
                                                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                                                    <!-- Crear el gráfico -->
                                                    <canvas id="barChart" width="400" height="200"></canvas>
                                                    <script>
                                                        var ctx = document.getElementById('barChart').getContext('2d');
                                                        var barChart = new Chart(ctx, {
                                                            type: 'bar',
                                                            data: {
                                                                labels: <?php echo json_encode($productos); ?>,
                                                                datasets: [{
                                                                    label: 'Cantidad Vendida',
                                                                    data: <?php echo json_encode($cantidades); ?>,
                                                                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                                                    borderColor: 'rgba(54, 162, 235, 1)',
                                                                    borderWidth: 1
                                                                }]
                                                            },
                                                            options: {
                                                                scales: {
                                                                    y: {
                                                                        beginAtZero: true,
                                                                        title: {
                                                                            display: true,
                                                                            text: 'Cantidad'
                                                                        }
                                                                    },
                                                                    x: {
                                                                        title: {
                                                                            display: true,
                                                                            text: 'Nombre del Producto'
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        });
                                                    </script>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- ============================================================== -->
                                        <!-- end product sales  -->
                                        <!-- ============================================================== -->


                                    </div>

                                </div>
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
                <!-- chart chartist js -->
                <script src="assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
                <!-- sparkline js -->
                <script src="assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
                <!-- morris js -->
                <script src="assets/vendor/charts/morris-bundle/raphael.min.js"></script>
                <script src="assets/vendor/charts/morris-bundle/morris.js"></script>
                <!-- chart c3 js -->
                <script src="assets/vendor/charts/c3charts/c3.min.js"></script>
                <script src="assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
                <script src="assets/vendor/charts/c3charts/C3chartjs.js"></script>
                <script src="assets/libs/js/dashboard-ecommerce.js"></script>
</body>

</html>