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
    <link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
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
            <div class="dashboard-influence">
                <div class="container-fluid dashboard-content">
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
                                            <li class="breadcrumb-item active" aria-current="page">Clientes</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- content  -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- influencer profile  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <?php

                        // Conexión a la base de datos
                        include '../php/conexion.php';

                        // Consulta SQL para obtener los datos
                        $sql = "SELECT id, nombre, apellidos, Correo, telefono, direccion, ciudad, estado, codigo_postal, pais, fecha_nacimiento, genero, estado_civil, numero_tarjeta, fecha_vencimiento_tarjeta, codigo_seguridad_tarjeta, observaciones FROM clientes";
                        $result = $connection->query($sql);


                        if (!$result) {
                            die("Error en la consulta SQL: " . $connection->error);
                        }

                        ?>

                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Datos Personales</h5>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Apellidos</th>
                                                    <th>Email</th>
                                                    <th>Teléfono</th>
                                                    <th>Dirección</th>
                                                    <th>Ciudad</th>
                                                    <th>Estado</th>
                                                    <th>Código Postal</th>
                                                    <th>Pais</th>
                                                    <th>Fecha de Nacimiento</th>
                                                    <th>Género</th>
                                                    <th>Estado Civil</th>
                                                    <th>Número de Tarjeta</th>
                                                    <th>Fecha Vencimiento Tarjeta</th>
                                                    <th>Código de Seguridad Tarjeta</th>
                                                    <th>Observaciones</th>
                                                    <th>Opciones</th>


                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Verificar si se han encontrado registros
                                                if ($result->num_rows > 0) {
                                                    // Mostrar cada fila de datos en la tabla
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo "<tr>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>" . $row["apellidos"] . "</td>";
                                                        echo "<td>" . $row["Correo"] . "</td>";
                                                        echo "<td>" . $row["telefono"] . "</td>";
                                                        echo "<td>" . $row["direccion"] . "</td>";
                                                        echo "<td>" . $row["ciudad"] . "</td>";
                                                        echo "<td>" . $row["estado"] . "</td>";
                                                        echo "<td>" . $row["codigo_postal"] . "</td>";
                                                        echo "<td>" . $row["pais"] . "</td>";
                                                        echo "<td>" . $row["fecha_nacimiento"] . "</td>";
                                                        echo "<td>" . $row["genero"] . "</td>";
                                                        echo "<td>" . $row["estado_civil"] . "</td>";
                                                        echo "<td>" . $row["numero_tarjeta"] . "</td>";
                                                        echo "<td>" . $row["fecha_vencimiento_tarjeta"] . "</td>";
                                                        echo "<td>" . $row["codigo_seguridad_tarjeta"] . "</td>";
                                                        echo "<td>" . $row["observaciones"] . "</td>";
                                                        echo "<td class='text-center'>" . 
                                                        "<a href='#' onclick='confirmDelete(" . $row["id"] . ")' class='btn btn-danger rounded m-2'>Eliminar</a>" . 
                                                        "<a href='editar_cliente.php?id=" . $row["id"] . "' class='btn btn-primary rounded m-2'>Editar</a>" . 
                                                        "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='16'>No se encontraron registros</td></tr>";
                                            }
                                            // Cerrar la conexión
                                            $connection->close();
                                            ?>
                                            
                                            <script>
                                            function confirmDelete(id) {
                                                if (confirm('¿Estás seguro de que deseas eliminar este cliente?')) {
                                                    window.location.href = 'eliminar_cliente.php?id=' + id;
                                                }
                                            }
                                            </script>



                                                <!-- ============================================================== -->
                                                <!-- recommended campaigns   -->
                                                <!-- ============================================================== -->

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
                                                <!-- morris-chart js -->
                                                <script src="assets/vendor/charts/morris-bundle/raphael.min.js"></script>
                                                <script src="assets/vendor/charts/morris-bundle/morris.js"></script>
                                                <script src="assets/vendor/charts/morris-bundle/morrisjs.html"></script>
                                                <!-- chart js -->
                                                <script src="assets/vendor/charts/charts-bundle/Chart.bundle.js"></script>
                                                <script src="assets/vendor/charts/charts-bundle/chartjs.js"></script>
                                                <!-- dashboard js -->
                                                <script src="assets/libs/js/dashboard-influencer.js"></script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
</body>

</html>