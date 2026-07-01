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
    <link rel="stylesheet" href="assets/vendor/vector-map/jqvmap.css">
    <link rel="stylesheet" href="assets/vendor/jvectormap/jquery-jvectormap-2.0.2.css">
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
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
            <div class="container-fluid  dashboard-content">
                <!-- ============================================================== -->
                <!-- pagehader  -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">W soluciones / mayorista</h2>
                        
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Inicio</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Perfiles</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- pagehader  -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="row justify-content-center align-items-center min-vh-100">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="mb-0">Registrar Cliente</h4>
                                    </div>
                                    <div class="card-body">
                                        <form class="needs-validation" novalidate="" method="POST" action="registrar_cliente.php" enctype="multipart/form-data">
                                            
                                            <div class="mb-3">
                                                <label for="clienteNombre">Nombre</label>
                                                <input type="text" class="form-control" id="clienteNombre" name="nombre" placeholder="Nombre del cliente" required="">
                                                <div class="invalid-feedback">
                                                    El nombre del cliente es requerido.
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteApellido">Apellido</label>
                                                <input type="text" class="form-control" id="clienteApellido" name="apellidos" placeholder="Apellido del cliente" required="">
                                                <div class="invalid-feedback">
                                                    El apellido del cliente es requerido.
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteEmail">Correo</label>
                                                <input type="email" class="form-control" id="clienteEmail" name="email" placeholder="Correo electrónico" required="">
                                                <div class="invalid-feedback">
                                                    El correo es requerido.
                                                </div>
                                            </div>
                                            <br>
                                            <div class="mb-3" style="border-top: 1px solid rgba(95, 95, 95, 0.664); padding-top: 2rem;">
                                                <label for="clienteTelefono">Teléfono</label>
                                                <input type="text" class="form-control" id="clienteTelefono" name="telefono" placeholder="Teléfono">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteDireccion">Dirección</label>
                                                <input type="text" class="form-control" id="clienteDireccion" name="direccion" placeholder="Dirección">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteCiudad">Ciudad</label>
                                                <input type="text" class="form-control" id="clienteCiudad" name="ciudad" placeholder="Ciudad">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteEstado">departamento</label>
                                                <input type="text" class="form-control" id="clienteEstado" name="estado" placeholder="Estado">
                                            </div>
                                            <br>
                                            <div class="mb-3" style="border-top: 1px solid rgba(95, 95, 95, 0.664); padding-top: 2rem;">>
                                                <label for="clienteCodigoPostal">Código Postal</label>
                                                <input type="text" class="form-control" id="clienteCodigoPostal" name="codigo_postal" placeholder="Código Postal">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clientePais">País</label>
                                                <input type="text" class="form-control" id="clientePais" name="pais" placeholder="País">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteContrasena">Contraseña</label>
                                                <input type="password" class="form-control" id="clienteContrasena" name="contrasena" placeholder="Contraseña" required="">
                                                <div class="invalid-feedback">
                                                    La contraseña es requerida.
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteFechaNacimiento">Fecha de Nacimiento</label>
                                                <input type="date" class="form-control" id="clienteFechaNacimiento" name="fecha_nacimiento">
                                            </div>
                                            <br>
                                            <div class="mb-3" style="border-top: 1px solid rgba(95, 95, 95, 0.664); padding-top: 2rem;">
                                                <label for="clienteGenero">Género</label>
                                                <select class="form-control" id="clienteGenero" name="genero">
                                                    <option value="">Seleccionar</option>
                                                    <option value="Masculino">Masculino</option>
                                                    <option value="Femenino">Femenino</option>
                                                    <option value="Otro">Otro</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteEstadoCivil">Estado Civil</label>
                                                <select class="form-control" id="clienteEstadoCivil" name="estado_civil">
                                                    <option value="">Seleccionar</option>
                                                    <option value="Soltero">Soltero</option>
                                                    <option value="Casado">Casado</option>
                                                    <option value="Divorciado">Divorciado</option>
                                                    <option value="Viudo">Viudo</option>
                                                    <option value="Otro">Otro</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteTarjeta">Número de Tarjeta</label>
                                                <input type="text" class="form-control" id="clienteTarjeta" name="numero_tarjeta" placeholder="Número de Tarjeta">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteFechaVencimientoTarjeta">Fecha de Vencimiento de la Tarjeta</label>
                                                <input type="date" class="form-control" id="clienteFechaVencimientoTarjeta" name="fecha_vencimiento_tarjeta">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteCodigoSeguridadTarjeta">Código de Seguridad de la Tarjeta</label>
                                                <input type="text" class="form-control" id="clienteCodigoSeguridadTarjeta" name="codigo_seguridad_tarjeta" placeholder="Código de Seguridad">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteObservaciones">Observaciones</label>
                                                <textarea class="form-control" id="clienteObservaciones" name="observaciones" placeholder="Observaciones"></textarea>
                                            </div>
                                            <hr class="mb-4">
                                            <button class="btn btn-primary btn-lg btn-block" type="submit">Guardar Cliente</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- revenue  -->
                <!-- ============================================================== -->
                
                <div class="row">
                    
                
                    <!-- ============================================================== -->
                    <!-- end revenue locations  -->
                    <!-- ============================================================== -->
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
    <!-- jquery 3.3.1 js-->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <!-- bootstrap bundle js-->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- slimscroll js-->
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <!-- chartjs js-->
    <script src="assets/vendor/charts/charts-bundle/Chart.bundle.js"></script>
    <script src="assets/vendor/charts/charts-bundle/chartjs.js"></script>
   
    <!-- main js-->
    <script src="assets/libs/js/main-js.js"></script>
    <!-- jvactormap js-->
    <script src="assets/vendor/jvectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="assets/vendor/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <!-- sparkline js-->
    <script src="assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
    <script src="assets/vendor/charts/sparkline/spark-js.js"></script>
     <!-- dashboard sales js-->
    <script src="assets/libs/js/dashboard-sales.js"></script>



    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>
 
</html>