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
                                            <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Inicio</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Agregar perfil</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="offset-xl-2 col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="mb-0">Crear Perfil</h4>
                                        </div>
                                        <div class="card-body">
                                            <form class="needs-validation" novalidate="" action="crear_perfil_nuevo.php" method="POST">
                                                <div class="mb-3">
                                                    <label for="perfilCargo">Cargo</label>
                                                    <select class="form-control" id="perfilCargo" name="Cargo" required>
                                                        <option value="">Seleccione un cargo</option>
                                                        <option value="administrador">Administrador</option>
                                                        <option value="bodega">Bodega</option>
                                                        <option value="vendedor">Vendedor</option>
                                                    </select>
                                                    <div class="invalid-feedback">
                                                        El cargo es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilNombre">Nombre</label>
                                                    <input type="text" class="form-control" id="perfilNombre" name="NombreUsuario" placeholder="Nombre del usuario" required>
                                                    <div class="invalid-feedback">
                                                        El nombre es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilIdentificacion">Identificación</label>
                                                    <input type="text" class="form-control" id="perfilIdentificacion" name="Identificacion" placeholder="Cédula de ciudadanía" required>
                                                    <div class="invalid-feedback">
                                                        La identificación es requerida.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilTelefono">Teléfono</label>
                                                    <input type="text" class="form-control" id="perfilTelefono" name="Telefono" placeholder="Teléfono" required>
                                                    <div class="invalid-feedback">
                                                        El teléfono es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilDireccion">Dirección</label>
                                                    <input type="text" class="form-control" id="perfilDireccion" name="Direccion" placeholder="Dirección" required>
                                                    <div class="invalid-feedback">
                                                        La dirección es requerida.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilCorreo">Correo</label>
                                                    <input type="email" class="form-control" id="perfilCorreo" name="Correo" placeholder="Correo" required>
                                                    <div class="invalid-feedback">
                                                        El correo es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilUsuario">Usuario</label>
                                                    <input type="text" class="form-control" id="perfilUsuario" name="Usuario" placeholder="Nombre de usuario" required>
                                                    <div class="invalid-feedback">
                                                        El nombre de usuario es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="perfilContrasena">Contraseña</label>
                                                    <input type="password" class="form-control" id="perfilContrasena" name="Contraseña" placeholder="Contraseña" required>
                                                    <div class="invalid-feedback">
                                                        La contraseña es requerida.
                                                    </div>
                                                </div>
                                                <hr class="mb-4">
                                                <button class="btn btn-primary btn-lg btn-block" type="submit">Guardar perfil</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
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



    <script>
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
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