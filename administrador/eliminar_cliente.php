<?php 

echo "hola mundo";




if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Conectar a la base de datos
    include '../php/conexion.php';

    // Verificar la conexión
    if ($connection->connect_error) {
        die("Conexión fallida: " . $connection->connect_error);
    }

    // Preparar y ejecutar la consulta para eliminar el cliente
    $sql = "DELETE FROM clientes WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Cliente eliminado exitosamente.";
    } else {
        echo "Error al eliminar el cliente: " . $connection->error;
    }

    // Cerrar la conexión
    $stmt->close();
    $connection->close();
} else {
    echo "ID de cliente no especificado.";
}







?>