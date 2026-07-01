<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bodega</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="administrador/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="administrador/assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="administrador/assets/libs/css/style.css">
    <link rel="stylesheet" href="administrador/assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="administrador/assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="administrador/assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="administrador/assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="administrador/assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="administrador/assets/vendor/fonts/flag-icon-css/flag-icon.min.css">

</head>

<body>

    <div class="dashboard-header">
        <nav class="navbar navbar-expand-lg bg-white fixed-top">
            <a class="navbar-brand" href="VerBodega.php">W Soluciones</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto navbar-right-top">

                    <li class="nav-item dropdown nav-user">
                        <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="administrador/assets/images/avatar-1.jpg" alt="" class="user-avatar-md rounded-circle"></a>
                        <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                            <div class="nav-user-info">


                            </div>
                            <a class="dropdown-item" href="#"><i class="fas fa-user mr-2"></i>Cuenta</a>
                            <a class="dropdown-item" href="#"><i class="fas fa-cog mr-2"></i>Ajustes</a>
                            <a class="dropdown-item" href="login.php"><i class="fas fa-power-off mr-2"></i>Cerrar sesión</a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>





    <div class="nav-left-sidebar sidebar-dark">
        <div class="menu-list">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="d-xl-none d-lg-none" href="#"></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav flex-column">
                        <li class="nav-divider">
                            Menu
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link active" href="VerBgodega.php" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1" aria-controls="submenu-1"><i class="fa fa-fw fa-user-circle"></i>Inicio <span class="badge badge-success">6</span></a>

                        </li>





                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content ">
                <br>
                <br>
                <br>

                <h1>Lista de Productos</h1>

                <?php
                include 'php/conexion.php';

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








                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-9">
                            <!-- Generamos la tabla HTML con los datos obtenidos -->
                            <table class="table table-striped bg-white">
                                <thead>
                                    <tr class="fs-5 border border-dark">
                                        <th scope="col" class="border border-dark">ID</th>
                                        <th scope="col" class="border border-dark">Foto</th>
                                        <th scope="col" class="border border-dark">Nombre Producto</th>
                                        <th scope="col" class="border border-dark">F. Entrada</th>
                                        <th scope="col" class="border border-dark">F. Vencimiento</th>
                                        <th scope="col" class="border border-dark">Cantidad</th>
                                        <th scope="col" class="border border-dark">P. Neto</th>
                                        <th scope="col" class="border border-dark">P. venta</th>
                                        <th scope="col" class="border border-dark">Acciones</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <?php foreach ($productos as $producto) : ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($producto['id']); ?></td>
                                            <td><img src="<?php echo htmlspecialchars($producto['Foto'], ENT_QUOTES); ?>" width="50" alt="<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES); ?>"></td>
                                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                            <?php
                                            // Convertir la fecha de vencimiento a DateTime y formatearla
                                            $fecha_entrada_dt = new DateTime($producto['fecha_entrada']);
                                            $fecha_entrda_formateada = $fecha_entrada_dt->format('d m Y');
                                            ?>
                                            <td><?php echo $fecha_entrda_formateada; ?></td>

                                            <?php
                                            // Convertir la fecha de vencimiento a DateTime y formatearla
                                            $fecha_vencimiento_dt = new DateTime($producto['fecha_vencimiento']);
                                            $fecha_vencimiento_formateada = $fecha_vencimiento_dt->format('d m Y');
                                            ?>
                                            <td><?php echo $fecha_vencimiento_formateada; ?></td>
                                            <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                            <td><?php echo htmlspecialchars($producto['precio_neto']); ?></td>
                                            <td>$ <?php echo htmlspecialchars($producto['precio_de_venta']); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm" onclick="seleccionarProducto('<?php echo $producto['id']; ?>', '<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES); ?>');">
                                                    Agregar Detalles
                                                </button>
                                            </td>


                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-3">
                            <!-- Formulario para agregar detalles a un producto -->
                            <form id="form_agregar_detalles" action="agregar_detalles.php" method="post">
                                <input type="hidden" name="producto_id" id="producto_id" value="">
                                <p>Producto seleccionado: <br> <span id="nombre_producto" class="product-name" style="font-size: 20px; "></span></p>
                                <div class="form-group">
                                    <label for="fecha_entrada">Fecha de Entrada:</label>
                                    <input type="datetime-local" name="fecha_entrada" id="fecha_entrada" class="form-control" required readonly>
                                </div>

                                <script>
                                    function updateDateTime() {
                                        const now = new Date();
                                        const year = now.getFullYear();
                                        const month = String(now.getMonth() + 1).padStart(2, '0');
                                        const day = String(now.getDate()).padStart(2, '0');
                                        const hours = String(now.getHours()).padStart(2, '0');
                                        const minutes = String(now.getMinutes()).padStart(2, '0');
                                        const seconds = String(now.getSeconds()).padStart(2, '0');

                                        const formattedDateTime = `${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;

                                        document.getElementById('fecha_entrada').value = formattedDateTime;
                                    }

                                    // Actualizar la fecha y hora cada segundo
                                    setInterval(updateDateTime, 1000);

                                    // Inicializar el valor al cargar la página
                                    updateDateTime();
                                </script>

                                <div class="form-group">
                                    <label for="fecha_vencimiento">Fecha de Vencimiento:</label>
                                    <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="precio_neto">Precio Neto:</label>
                                    <input type="number" name="precio_neto" id="precio_neto" class="form-control" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label for="cantidad">Cantidad:</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Agregar Detalles</button>
                            </form>
                        </div>
                    </div>
                </div>
                <script>
                    function seleccionarProducto(id, nombre) {
                        document.getElementById('producto_id').value = id;
                        document.getElementById('nombre_producto').innerText = nombre;
                        document.getElementById('form_agregar_detalles').scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                </script>

            </div>
        </div>
    </div>








    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>


    <!-- jquery 3.3.1 -->
    <script src="administrador/assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <!-- bootstap bundle js -->
    <script src="administrador/assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- slimscroll js -->
    <script src="administrador/assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <!-- main js -->
    <script src="administrador/assets/libs/js/main-js.js"></script>
    <!-- chart chartist js -->
    <script src="administrador/assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
    <!-- sparkline js -->
    <script src="administrador/assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
    <!-- morris js -->
    <script src="administrador/assets/vendor/charts/morris-bundle/raphael.min.js"></script>
    <script src="administrador/assets/vendor/charts/morris-bundle/morris.js"></script>
    <!-- chart c3 js -->
    <script src="administrador/assets/vendor/charts/c3charts/c3.min.js"></script>
    <script src="administrador/assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
    <script src="administrador/assets/vendor/charts/c3charts/C3chartjs.js"></script>
    <script src="administrador/assets/libs/js/dashboard-ecommerce.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

</body>

</html>