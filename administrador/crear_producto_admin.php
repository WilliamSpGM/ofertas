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
                                            <li class="breadcrumb-item"><a href="bodega.php" class="breadcrumb-link">bodega</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Agregar productos</li>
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
                                            <h4 class="mb-0">Agregar Producto</h4>
                                        </div>
                                        <div class="card-body">
                                            <form class="needs-validation" method="post" enctype="multipart/form-data" action="insertar_producto.php">
                                                <div class="mb-3">
                                                    <label for="productImage">Foto del Producto</label>
                                                    <input type="file" class="form-control" id="foto" name="foto">
                                                    <div class="invalid-feedback">
                                                        La foto del producto es requerida.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="productName">Nombre del Producto</label>
                                                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del Producto" required="">
                                                    <div class="invalid-feedback">
                                                        El nombre del producto es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="productDescription">Descripción</label>
                                                    <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Descripción del Producto" required=""></textarea>
                                                    <div class="invalid-feedback">
                                                        La descripción del producto es requerida.
                                                    </div>
                                                </div>
                                               
                                                <div class="mb-3">
                                                    <label for="productQuantity">Cantidad</label>
                                                    <input type="number" class="form-control" id="cantidad" name="cantidad" placeholder="Cantidad" required="">
                                                    <div class="invalid-feedback">
                                                        La cantidad del producto es requerida.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="deliveryDate">Fecha de Entrada</label>
                                                    <input type="date" class="form-control" id="fechaentrada" name="fechaentrada" required="">
                                                    <div class="invalid-feedback">
                                                        La fecha de entrada es requerida.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="expiryDate">Fecha de Vencimiento</label>
                                                    <input type="date" class="form-control" id="fechavencimiento" name="fechavencimiento" required="">
                                                    <div class="invalid-feedback">
                                                        La fecha de vencimiento es requerida.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="productPrice">Precio Neto</label>
                                                    <input type="number" class="form-control" id="precio" name="precio" placeholder="Precio" required="">
                                                    <div class="invalid-feedback">
                                                        El precio del producto es requerido.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="porcentanjeventa">Porcentaje de ganancia</label>
                                                    <input type="number" class="form-control" id="porcentanjeventa" name="porcentanjeventa" placeholder="Porcentaje de venta" required="">
                                                    <div class="invalid-feedback">
                                                        El precio del producto es requerido.
                                                    </div>
                                                </div>
                                                <hr class="mb-4">
                                                <button class="btn btn-primary btn-lg btn-block" type="submit">Guardar Producto</button>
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
</body>

 
</html>