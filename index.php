<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Ofertas Quibdó Mayorista</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar start -->
    <?php include 'nanvar.php'; ?>
    <!-- Navbar End -->

    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6 p-3">Comprar</h1>
    </div>

    <!-- Fruits Shop Start-->





















    <?php 
include 'php/conexion.php';

// Obtener los parámetros de búsqueda y filtro
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'todo';

// Consulta base con subconsulta para obtener el registro con la fecha de vencimiento más próxima y la fecha de entrada más antigua
$consulta = "SELECT p.*, pd.precio_de_venta, pd.fecha_vencimiento, pd.cantidad 
             FROM producto p
             LEFT JOIN producto_detalles pd ON p.id = pd.producto_id
             WHERE pd.fecha_vencimiento = (
                 SELECT MIN(pd2.fecha_vencimiento)
                 FROM producto_detalles pd2
                 WHERE pd2.producto_id = p.id
                 AND pd2.fecha_vencimiento >= CURDATE()  -- Solo considerar fechas futuras
             )
             AND pd.fecha_entrada = (
                 SELECT MIN(pd3.fecha_entrada)
                 FROM producto_detalles pd3
                 WHERE pd3.producto_id = p.id
                 AND pd3.fecha_vencimiento = pd.fecha_vencimiento
             )";

// Agregar condiciones de búsqueda y filtro
$conditions = [];
if ($search != '') {
    $conditions[] = "p.nombre LIKE '%" . mysqli_real_escape_string($connection, $search) . "%'";
}

if ($filter == 'ofertas') {
    $conditions[] = "p.Oferta = 1";
} elseif ($filter == 'no_ofertas') {
    $conditions[] = "p.Oferta = 0";
}

// Aplicar las condiciones si existen
if (!empty($conditions)) {
    $consulta .= " AND " . implode(' AND ', $conditions);
}

// Ordenar por nombre de producto y fecha de vencimiento ascendente
$consulta .= " ORDER BY p.id, pd.fecha_vencimiento ASC";

$result = mysqli_query($connection, $consulta);

if (!$result) {
    die("Error en la consulta: " . mysqli_error($connection));
}

// Almacenamos los resultados en un array
$productos = [];
while ($colum = mysqli_fetch_assoc($result)) {
    $colum['precio_de_venta'] = floatval($colum['precio_de_venta']);
    $colum['Oferta'] = isset($colum['Oferta']) ? boolval($colum['Oferta']) : false;
    $colum['DescuentoAplicado'] = isset($colum['DescuentoAplicado']) ? boolval($colum['DescuentoAplicado']) : false;

    // Calcular la diferencia en días entre la fecha de vencimiento y la fecha actual
    $fecha_vencimiento = new DateTime($colum['fecha_vencimiento']);
    $fecha_actual_dt = new DateTime(); // Utilizar la fecha actual
    $diferencia_dias = $fecha_actual_dt->diff($fecha_vencimiento)->days;
    $producto_vencido = $fecha_vencimiento < $fecha_actual_dt;

    if ($producto_vencido) {
        // Si el producto está vencido, continuar al siguiente lote
        continue;
    }

    // Verificar si hay cantidad disponible
    if ($colum['cantidad'] > 0) {
        if ($diferencia_dias <= 5 && !$colum['DescuentoAplicado']) {
            // Aplicar el descuento solo si no se ha aplicado antes
            $colum['precio_de_venta'] *= 0.9; // Aplicar 10% de descuento
            $colum['Oferta'] = true; // Marcar la oferta como verdadera

            // Escapar valores para la consulta SQL
            $precio_de_venta = mysqli_real_escape_string($connection, $colum['precio_de_venta']);
            $producto_id = mysqli_real_escape_string($connection, $colum['id']);
            $fecha_vencimiento_escaped = mysqli_real_escape_string($connection, $colum['fecha_vencimiento']);

            // Actualizar el precio de venta en la tabla producto_detalles
            $update_precio_query = "UPDATE producto_detalles 
                                    SET precio_de_venta = $precio_de_venta
                                    WHERE producto_id = $producto_id 
                                    AND fecha_vencimiento = '$fecha_vencimiento_escaped'";
            if (!mysqli_query($connection, $update_precio_query)) {
                die("Error al actualizar precio de venta: " . mysqli_error($connection));
            }

            // Actualizar Oferta y DescuentoAplicado en la tabla producto
            $update_producto_query = "UPDATE producto 
                                      SET Oferta = 1, DescuentoAplicado = 1 
                                      WHERE id = $producto_id";
            if (!mysqli_query($connection, $update_producto_query)) {
                die("Error al actualizar oferta y descuento aplicado: " . mysqli_error($connection));
            }
        } elseif ($diferencia_dias > 5 && $colum['DescuentoAplicado']) {
            // Si el producto no está a 5 días o menos de vencerse y el descuento se aplicó antes, cancelar el descuento
            $producto_id = mysqli_real_escape_string($connection, $colum['id']);
            $update_producto_query = "UPDATE producto 
                                      SET Oferta = 0, DescuentoAplicado = 0 
                                      WHERE id = $producto_id";
            if (!mysqli_query($connection, $update_producto_query)) {
                die("Error al cancelar oferta y descuento aplicado: " . mysqli_error($connection));
            }
        }
    } else {
        // Si la cantidad es 0, cancelar la oferta y el descuento aplicado
        $producto_id = mysqli_real_escape_string($connection, $colum['id']);
        $update_producto_query = "UPDATE producto 
                                  SET Oferta = 0, DescuentoAplicado = 0 
                                  WHERE id = $producto_id";
        if (!mysqli_query($connection, $update_producto_query)) {
            die("Error al cancelar oferta y descuento aplicado: " . mysqli_error($connection));
        }
    }

    $productos[] = $colum;
}

// Cerrar la conexión a la base de datos
mysqli_close($connection);
?>




























    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <h1 class="mb-4">Productos En Ofertas</h1>
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div id="tab-1" class="tab-pane fade show p-0 active">
                                <div class="row g-4">
                                    <?php foreach ($productos as $producto) : ?>
                                        <?php if ($producto['Oferta']) : ?>
                                            <div class="col-md-3">
                                                <div class="rounded position-relative fruite-item">
                                                    <span class="badge bg-warning position-absolute top-0 end-0 m-2">Oferta</span>
                                                    <div class="fruite-img">
                                                        <img src="./<?php echo substr($producto['Foto'], 0); ?>" class="img-fluid w-100 rounded-top" alt="">
                                                    </div>
                                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                        <h4><?php echo $producto['nombre']; ?></h4>
                                                        <p><?php echo $producto['Descripcion']; ?></p>

                                                        <?php
                                                        // Convertir la fecha de vencimiento a DateTime y formatearla
                                                        $fecha_vencimiento_dt = new DateTime($producto['fecha_vencimiento']);
                                                        $fecha_vencimiento_formateada = $fecha_vencimiento_dt->format('d m Y');
                                                        ?>
                                                        <p>Caduca: <?php echo $fecha_vencimiento_formateada; ?></p>

                                                        <p class="text-dark fs-5 fw-bold mb-0">
                                                            <span class="text-decoration-line-through"><?php echo number_format($producto['precio_de_venta'] / 0.9, 2); ?></span>
                                                            <span class="text-danger"><?php echo number_format($producto['precio_de_venta'], 2); ?></span>
                                                        </p>

                                                        <div class="d-flex justify-content-center flex-lg-wrap">
                                                            <a href="#" class="btn border border-secondary rounded-pill px-3 text-primary" onclick="addToCart(<?php echo $producto['id']; ?>)"><i class="fa fa-shopping-bag me-2 text-primary"></i> Añadir al carrito</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <h1 class="mb-4">Productos Sin Ofertas</h1>
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div id="tab-1" class="tab-pane fade show p-0 active">
                                <div class="row g-4">
                                    <?php foreach ($productos as $producto) : ?>
                                        <!-- Mostrar solo los productos que NO están en oferta -->
                                        <?php if (isset($producto['Oferta']) && !$producto['Oferta']) : ?>
                                            <div class="col-md-3">
                                                <div class="rounded position-relative fruite-item">
                                                    <!-- Sin badge de oferta ya que no está en oferta -->
                                                    <div class="fruite-img">
                                                        <img src="./<?php echo htmlspecialchars(substr($producto['Foto'], 0)); ?>" class="img-fluid w-100 rounded-top" alt="">
                                                    </div>
                                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                        <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                                                        <p><?php echo htmlspecialchars($producto['Descripcion']); ?></p>
                                                        <?php
                                                        // Convertir la fecha de vencimiento a DateTime y formatearla
                                                        $fecha_vencimiento_dt = new DateTime($producto['fecha_vencimiento']);
                                                        $fecha_vencimiento_formateada = $fecha_vencimiento_dt->format('d m Y');
                                                        ?>
                                                        <p>Caduca: <?php echo $fecha_vencimiento_formateada; ?></p>

                                                        <p class="text-dark fs-5 fw-bold mb-0">
                                                            <span class="text-danger"><?php echo number_format($producto['precio_de_venta'], 2); ?></span>
                                                        </p>

                                                        <div class="d-flex justify-content-center flex-lg-wrap">
                                                            <a href="#" class="btn border border-secondary rounded-pill px-3 text-primary" onclick="addToCart(<?php echo intval($producto['id']); ?>)"><i class="fa fa-shopping-bag me-2 text-primary"></i> Añadir al carrito</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>







    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>



    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5);">
                <div class="row g-4">
                    <div class="col-lg-3">
                        <a href="#">
                            <h1 class="text-primary mb-0">Ofertas Quibdó Mayorista</h1>
                            <p class="text-secondary mb-0">Los mejores productos, al mejor precio</p>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <div class="d-flex justify-content-end pt-3">
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-secondary btn-md-square rounded-circle" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Cuenta</h4>
                        <a class="btn-link" href="">Mi Cuenta</a>
                        <a class="btn-link" href="">Detalles de compra</a>
                        <a class="btn-link" href="">Carrito</a>
                        <a class="btn-link" href="">Lista de deseos</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Contactanos</h4>
                        <p>Quibdó - Chocó / Colombia</p>
                        <p>wsoluciones@gmail.com</p>
                        <p>+57 320 2216022</p>
                        <p>Aceptamos pagos</p>
                        <img src="img/payment.png" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>W Soluciones</a>, Todos los derechos reservados.</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>