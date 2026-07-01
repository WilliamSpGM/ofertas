<?php
// Conexión a la base de datos
include '../php/conexion.php';


// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $Correo = $_POST['Correo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $estado = $_POST['estado'];
    $codigo_postal = $_POST['codigo_postal'];
    $pais = $_POST['pais'];
    $Contrasena = password_hash($_POST['Contrasena'], PASSWORD_BCRYPT);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $genero = $_POST['genero'];
    $estado_civil = $_POST['estado_civil'];
    $numero_tarjeta = $_POST['numero_tarjeta'];
    $fecha_vencimiento_tarjeta = $_POST['fecha_vencimiento_tarjeta'];
    $codigo_seguridad_tarjeta = $_POST['codigo_seguridad_tarjeta'];
    $observaciones = $_POST['observaciones'];

    // Preparar la consulta
    $stmt = $connection->prepare("INSERT INTO clientes (nombre, apellidos, Correo, telefono, direccion, ciudad, estado, codigo_postal, pais, Contrasena, fecha_nacimiento, genero, estado_civil, numero_tarjeta, fecha_vencimiento_tarjeta, codigo_seguridad_tarjeta, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Verificar si la consulta fue preparada correctamente
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . htmlspecialchars($connection->error));
    }

    // Vincular parámetros
    $stmt->bind_param("sssssssssssssssss", $nombre, $apellidos, $Correo, $telefono, $direccion, $ciudad, $estado, $codigo_postal, $pais, $Contrasena, $fecha_nacimiento, $genero, $estado_civil, $numero_tarjeta, $fecha_vencimiento_tarjeta, $codigo_seguridad_tarjeta, $observaciones);

    // Ejecutar la consulta
    if ($stmt->execute()) {
        echo "Nuevo cliente agregado correctamente.";
    } else {
        echo "Error en la ejecución de la consulta: " . htmlspecialchars($stmt->error);
    }

    // Cerrar la declaración y la conexión
    $stmt->close();
    $connection->close();
}
?>