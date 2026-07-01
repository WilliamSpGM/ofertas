<?php
session_start();
require('php/conexion.php');
require('fpdf/fpdf.php'); // Asegúrate de que el archivo FPDF esté disponible

// Verificar si el cliente está autenticado
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit();
}

// Obtener los datos del carrito enviados desde el formulario
$cartDataJson = $_POST['cart'];
$cartData = json_decode($cartDataJson, true);

if (!$cartData) {
    die('Error al decodificar los datos del carrito.');
}

// Obtener datos del cliente
$cliente_id = $_SESSION['cliente_id'];
$query = "SELECT pais, estado, ciudad, direccion, codigo_postal, nombre, apellidos, Correo, telefono FROM clientes WHERE id = ?";
$stmt = $connection->prepare($query);

if (!$stmt) {
    die('Error en la preparación de la consulta: ' . $connection->error);
}

$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$result = $stmt->get_result();

if ($cliente_data = $result->fetch_assoc()) {
    $nombre = htmlspecialchars($cliente_data['nombre']);
    $apellidos = htmlspecialchars($cliente_data['apellidos']);
    $correo = htmlspecialchars($cliente_data['Correo']);
    $pais = htmlspecialchars($cliente_data['pais']);
    $estado = htmlspecialchars($cliente_data['estado']);
    $ciudad = htmlspecialchars($cliente_data['ciudad']);
    $direccion = htmlspecialchars($cliente_data['direccion']);
    $codigo_postal = htmlspecialchars($cliente_data['codigo_postal']);
    $telefono = htmlspecialchars($cliente_data['telefono']);
} else {
    die('Datos del cliente no encontrados.');
}
$stmt->close();

// Obtener la fecha actual
$fechaCompra = date('Y-m-d');

// Cálculo del total
$total = array_sum(array_column($cartData, 'subtotal'));

// Generar el PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Título
$pdf->Cell(0, 10, 'Recibo de Compra', 0, 1, 'C');

// Datos del Cliente
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, "Nombre: $nombre $apellidos", 0, 1);
$pdf->Cell(0, 10, "Correo: $correo", 0, 1);
$pdf->Cell(0, 10, "Teléfono: $telefono", 0, 1);
$pdf->Cell(0, 10, "Dirección: $direccion, $ciudad, $estado, $pais, $codigo_postal", 0, 1);
$pdf->Cell(0, 10, "Fecha: $fechaCompra", 0, 1);
// El ID de la compra no se mostrará ya que no se está generando en la base de datos
$pdf->Ln(10);

// Detalles de la Compra
$pdf->Cell(0, 10, 'Detalles de la Compra', 0, 1, 'L');
$pdf->Cell(30, 10, 'ID Producto', 1);
$pdf->Cell(80, 10, 'Nombre', 1);
$pdf->Cell(30, 10, 'Cantidad', 1);
$pdf->Cell(30, 10, 'Subtotal', 1);
$pdf->Ln();

foreach ($cartData as $item) {
    $productId = $item['id'];
    $quantity = $item['quantity'];
    $subtotal = $item['subtotal'];

    // Obtener el nombre del producto
    $productQuery = "SELECT nombre FROM producto WHERE id = ?";
    $productStmt = $connection->prepare($productQuery);

    if (!$productStmt) {
        die('Error en la preparación de la consulta: ' . $connection->error);
    }

    $productStmt->bind_param("i", $productId);
    $productStmt->execute();
    $productResult = $productStmt->get_result();

    if ($product = $productResult->fetch_assoc()) {
        $productName = htmlspecialchars($product['nombre']);
    } else {
        $productName = 'Nombre no disponible';
    }

    $pdf->Cell(30, 10, $productId, 1);
    $pdf->Cell(80, 10, $productName, 1);
    $pdf->Cell(30, 10, $quantity, 1);
    $pdf->Cell(30, 10, number_format($subtotal, 2), 1);
    $pdf->Ln();
}

// Total
$pdf->Cell(140, 10, 'Total', 1);
$pdf->Cell(30, 10, number_format($total, 2), 1);

// Salida del PDF
$pdf->Output('D', 'recibo_compra.pdf'); // 'I' para mostrar en el navegador, 'D' para descargar
?>
