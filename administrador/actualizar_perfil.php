<?php
// Conectar a la base de datos
include '../php/conexion.php';

// Verificar la conexión
if ($connection->connect_error) {
    die("Conexión fallida: " . $connection->connect_error);
}

// Verificar si se ha recibido el ID del usuario y si es válido
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener los datos actuales del usuario
    $sql = "SELECT * FROM usuarios WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
    } else {
        echo "No se encontraron datos del usuario.";
        exit;
    }
} else {
    echo "ID de usuario no especificado.";
    exit;
}

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos actualizados del formulario
    $Cargo = $_POST['Cargo'];
    $NombreUsuario = $_POST['NombreUsuario'];
    $Identificacion = $_POST['Identificacion'];
    $Telefono = $_POST['Telefono'];
    $Direccion = $_POST['Direccion'];
    $Correo = $_POST['Correo'];
    $Usuario = $_POST['Usuario'];
    $Contraseña = $_POST['Contraseña'];

    // Actualizar los datos del usuario en la base de datos
    $sql = "UPDATE usuarios SET Cargo=?, NombreUsuario=?, Identificacion=?, Telefono=?, Direccion=?, Correo=?, Usuario=?, Contraseña=? WHERE id=?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssssssssi", $Cargo, $NombreUsuario, $Identificacion, $Telefono, $Direccion, $Correo, $Usuario, $Contraseña, $id);

    if ($stmt->execute()) {
        echo "Usuario actualizado exitosamente.",
        "<a href='influencer-profile.php' class='btn btn-primary rounded m-2'>Editar</a> ";
    } else {
        echo "Error al actualizar el usuario: " . $connection->error;
    }
}
?>