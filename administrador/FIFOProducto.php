<?php
include '../php/conexion.php';

// Verificar si se ha pasado el parámetro id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de producto no especificado.");
}

$producto_id = intval($_GET['id']);

// Consulta para obtener las ventas relacionadas
$consulta_compra = "
    SELECT fecha_compra AS fecha_entrada, cantidad, precio_neto, fecha_vencimiento, 'venta' AS concepto
    FROM detalle_compras
    WHERE producto_id = $producto_id
    ORDER BY fecha_compra DESC
";
// Consulta para obtener las fechas de entrada del producto
$consulta_entrada = "
    SELECT fecha_entrada, fecha_vencimiento, precio_neto, cantidad, 'compra' AS concepto
    FROM producto_historial_detalle
    WHERE producto_id = $producto_id
    ORDER BY fecha_entrada DESC
";





// Ejecutar las consultas
$result_compra = mysqli_query($connection, $consulta_compra);
$result_entrada = mysqli_query($connection, $consulta_entrada);


if (!$result_entrada || !$result_compra) {
    die("Error en la consulta: " . mysqli_error($connection));
}

// Obtener la información del producto
$producto_query = "SELECT nombre FROM producto WHERE id = $producto_id";
$producto_result = mysqli_query($connection, $producto_query);
$producto = mysqli_fetch_assoc($producto_result);

// Almacenar resultados en un array
$detalles = [];
while ($colum = mysqli_fetch_assoc($result_entrada)) {
    $detalles[] = $colum;
}

while ($colum = mysqli_fetch_assoc($result_compra)) {
    $detalles[] = $colum;
}

// Ordenar las fechas en orden descendente
usort($detalles, function ($a, $b) {
    return strtotime($b['fecha_entrada']) - strtotime($a['fecha_entrada']);
});
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tabla FIFO de Producto</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .fifo-table thead th {
            background-color: #f8f9fa;
            text-align: center;
            padding: 10px;
        }

        .fifo-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .fifo-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .fifo-table th,
        .fifo-table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="dashboard-main-wrapper">
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="index.html">W Soluciones</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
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

        <?php include 'menu.php'; ?>

        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="Bodega.php" class="breadcrumb-link">Bodega</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Tabla FIFO</li>
                            </ol>
                        </nav>
                    </div>
                    <h1>TABLA FIFO DEL PRODUCTO: <?php echo htmlspecialchars($producto['nombre']); ?> <br> ID: <?php echo htmlspecialchars($producto_id); ?></h1>

                    <table class="fifo-table">
                        <thead>
                            <tr>
                                <th rowspan="2">FECHA</th>
                                <th rowspan="2">CONCEPTO</th>
                                <th colspan="3">ENTRADA</th>
                                <th colspan="3">SALIDA</th>
                                <th colspan="4">ALMACÉN</th>
                            </tr>
                            <tr>
                                <th>CANTIDAD</th>
                                <th>PRECIO NETO</th>
                                <th>VALOR ALMACENADO</th>
                                <th>CANTIDAD</th>
                                <th>PRECIO NETO</th>
                                <th>VALOR</th>
                                <th>CANTIDAD</th>
                                <th>PRECIO</th>
                                <th>F. VENCIMIENTO</th>
                                <th>VALOR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $almacen_cantidad = 0;
                            $almacen_precio_neto = 0;

                            

?>

<?php
// Inicializar variables
$almacen_cantidad = 0;
$acumulado_inicial = 0;

// Empezar desde el último registro y calcular el almacén inicial
for ($i = count($detalles) - 1; $i >= 0; $i--) {
    $detalle = $detalles[$i];
    
    if ($detalle['concepto'] === 'compra') {
        $acumulado_inicial += $detalle['cantidad'];
    } elseif ($detalle['concepto'] === 'venta') {
        $acumulado_inicial -= $detalle['cantidad'];
    }

    // La cantidad de almacén inicial será la cantidad final después de procesar todos los registros.
    $almacen_cantidad = $acumulado_inicial;
}
?>

<!-- Ahora, recorremos la tabla en el orden original, calculando y mostrando el almacén -->
<?php foreach ($detalles as $detalle) : ?>
    <tr>
        <!-- Formatear la fecha en formato 'día mes año' -->
        <?php
        $fecha = new DateTime($detalle['fecha_entrada']);
        $fecha_formateada = $fecha->format('d m Y'); // 'd' = día, 'F' = mes completo, 'Y' = año
        ?>
        <td><?php echo htmlspecialchars($fecha_formateada); ?></td>
        <td><?php echo htmlspecialchars($detalle['concepto']); ?></td>
        <!-- Columna de ENTRADA -->
        <td><?php echo $detalle['concepto'] === 'compra' ? htmlspecialchars($detalle['cantidad']) : 0; ?></td>
        <td><?php echo $detalle['concepto'] === 'compra' ? htmlspecialchars($detalle['precio_neto']) : 0; ?></td>
        <td><?php echo $detalle['concepto'] === 'compra' ? htmlspecialchars($detalle['cantidad'] * $detalle['precio_neto']) : 0; ?></td>
        <!-- Columna de SALIDA -->
        <td><?php echo $detalle['concepto'] === 'venta' ? htmlspecialchars($detalle['cantidad']) : 0; ?></td>
        <td><?php echo $detalle['concepto'] === 'venta' ? htmlspecialchars($detalle['precio_neto']) : 0; ?></td>
        <td><?php echo $detalle['concepto'] === 'venta' ? htmlspecialchars($detalle['cantidad'] * $detalle['precio_neto']) : 0; ?></td>
        <!-- Columna de ALMACÉN -->
        <td>
            <?php
            // Mostrar la cantidad de almacén actual.
            echo htmlspecialchars($almacen_cantidad);

            // Ajustar la cantidad de almacén según el concepto de este registro.
            if ($detalle['concepto'] === 'compra') {
                $almacen_cantidad -= $detalle['cantidad'];
            } elseif ($detalle['concepto'] === 'venta') {
                $almacen_cantidad += $detalle['cantidad'];
            }
             // Mostrar la cantidad de almacén actual.
             
            ?>
        </td>
        <?php
        $fecha_vencimiento = isset($detalle['fecha_vencimiento']) ? new DateTime($detalle['fecha_vencimiento']) : null;
        $fecha_vencimiento_formateada = $fecha_vencimiento ? $fecha_vencimiento->format('d m Y') : '';
        ?>
          
        <td><?php echo htmlspecialchars($detalle['precio_neto']); ?></td>
        <td><?php echo htmlspecialchars($fecha_vencimiento_formateada) ?></td>
        <td><?php echo htmlspecialchars($almacen_cantidad * $detalle['precio_neto']); ?></td>
    </tr>
<?php endforeach; ?>




                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
</body>
</html>
