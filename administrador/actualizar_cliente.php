<?php
// Conectar a la base de datos
include '../php/conexion.php';

// Verificar la conexión
if ($connection->connect_error) {
    die("Conexión fallida: " . $connection->connect_error);
}

// Verificar si se ha recibido el ID del cliente y si es válido
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener los datos actuales del cliente
    $sql = "SELECT * FROM clientes WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $cliente = $result->fetch_assoc();
    } else {
        echo "No se encontraron datos del cliente.";
        exit;
    }
} else {
    echo "ID de cliente no especificado.";
    exit;
}

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos actualizados del formulario
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $estado = $_POST['estado'];
    $codigo_postal = $_POST['codigo_postal'];
    $pais = $_POST['pais'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $genero = $_POST['genero'];
    $estado_civil = $_POST['estado_civil'];
    $numero_tarjeta = $_POST['numero_tarjeta'];
    $fecha_vencimiento_tarjeta = $_POST['fecha_vencimiento_tarjeta'];
    $codigo_seguridad_tarjeta = $_POST['codigo_seguridad_tarjeta'];
    $observaciones = $_POST['observaciones'];

    // Actualizar los datos del cliente en la base de datos
    $sql = "UPDATE clientes SET nombre=?, apellidos=?, email=?, telefono=?, direccion=?, ciudad=?, estado=?, codigo_postal=?, pais=?, fecha_nacimiento=?, genero=?, estado_civil=?, numero_tarjeta=?, fecha_vencimiento_tarjeta=?, codigo_seguridad_tarjeta=?, observaciones=? WHERE id=?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssssssssssssssssi", $nombre, $apellidos, $email, $telefono, $direccion, $ciudad, $estado, $codigo_postal, $pais, $fecha_nacimiento, $genero, $estado_civil, $numero_tarjeta, $fecha_vencimiento_tarjeta, $codigo_seguridad_tarjeta, $observaciones, $id);

    if ($stmt->execute()) {
        echo "Cliente actualizado exitosamente.",
        "<a href='clientes.php' class='btn btn-primary rounded m-2'>Editar</a> ";
    } else {
        echo "Error al actualizar el cliente: " . $connection->error;
    }
}
?>