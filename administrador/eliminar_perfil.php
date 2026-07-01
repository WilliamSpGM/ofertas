<?php
// Configuración de la conexión a la base de datos


// Crear conexión
include '../php/conexion.php';

// Verificar conexión
if ($connection->connect_error) {
    die("Conexión fallida: " . $connection->connect_error);
}

// Verificar que se ha recibido el ID del usuario
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Preparar la sentencia SQL para eliminar el usuario
    $sql = "DELETE FROM usuarios WHERE id = ?";
    if ($stmt = $connection->prepare($sql)) {
        $stmt->bind_param("i", $id);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Redirigir a la página anterior o mostrar un mensaje de éxito
            header("Location: influencer-profile.php?mensaje=usuario_eliminado");
            exit();
        } else {
            echo "Error al eliminar el usuario: " . $stmt->error;
        }

        // Cerrar la declaración
        $stmt->close();
    } else {
        echo "Error en la preparación de la declaración: " . $connection->error;
    }
} else {
    echo "ID de usuario no especificado.";
}

// Cerrar la conexión
$connection->close();
?>