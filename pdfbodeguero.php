<?php
require('fpdf/fpdf.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = $_POST['producto_id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    $precio_neto = $_POST['precio_neto'];
    $precio_de_venta = $_POST['precio_de_venta'];
    $cantidad = $_POST['cantidad'];

    // Generar el PDF con FPDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Títulos de las columnas
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Detalles del Producto', 0, 1, 'C');
    $pdf->Ln(10);

    // Datos del producto
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(40, 10, 'ID Producto:', 0, 0);
    $pdf->Cell(0, 10, $producto_id, 0, 1);

    $pdf->Cell(40, 10, 'Nombre:', 0, 0);
    $pdf->Cell(0, 10, $nombre, 0, 1);

    $pdf->Cell(40, 10, 'Descripcion:', 0, 0);
    $pdf->Cell(0, 10, $descripcion, 0, 1);

    $pdf->Cell(40, 10, 'Fecha Entrada:', 0, 0);
    $pdf->Cell(0, 10, $fecha_entrada, 0, 1);

    $pdf->Cell(40, 10, 'Fecha Vencimiento:', 0, 0);
    $pdf->Cell(0, 10, $fecha_vencimiento, 0, 1);

    $pdf->Cell(40, 10, 'Precio Neto:', 0, 0);
    $pdf->Cell(0, 10, '$' . number_format($precio_neto, 2), 0, 1);

    $pdf->Cell(40, 10, 'Precio de Venta:', 0, 0);
    $pdf->Cell(0, 10, '$' . number_format($precio_de_venta, 2), 0, 1);

    $pdf->Cell(40, 10, 'Cantidad:', 0, 0);
    $pdf->Cell(0, 10, $cantidad, 0, 1);

    $pdf->Output('D', 'Detalles_Producto.pdf');
    exit();
}
?>
