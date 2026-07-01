<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar que se ha enviado el ID
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        // Conectar a la base de datos
        include '../php/conexion.php';

        // Verificar la conexión
        if ($connection->connect_error) {
            die("Error de conexión: " . $connection->connect_error);
        }

        // Iniciar una transacción
        $connection->begin_transaction();

        try {
            // Preparar la consulta para eliminar detalles del producto
            $queryDetalles = "DELETE FROM producto_detalles WHERE producto_id = ?";
            $stmtDetalles = $connection->prepare($queryDetalles);
            if ($stmtDetalles === false) {
                throw new Exception("Error en la preparación de la consulta para eliminar detalles: " . $connection->error);
            }
            $stmtDetalles->bind_param("i", $id);
            if (!$stmtDetalles->execute()) {
                throw new Exception("Error al eliminar los detalles del producto: " . $stmtDetalles->error);
            }
            $stmtDetalles->close();

            // Preparar la consulta para eliminar el producto
            $queryProducto = "DELETE FROM producto WHERE id = ?";
            $stmtProducto = $connection->prepare($queryProducto);
            if ($stmtProducto === false) {
                throw new Exception("Error en la preparación de la consulta para eliminar el producto: " . $connection->error);
            }
            $stmtProducto->bind_param("i", $id);
            if (!$stmtProducto->execute()) {
                throw new Exception("Error al eliminar el producto: " . $stmtProducto->error);
            }
            $stmtProducto->close();

            // Confirmar la transacción
            $connection->commit();

            // Redirigir a bodega.php después de eliminar
            header("Location: bodega.php");
            exit();
        } catch (Exception $e) {
            // Deshacer la transacción en caso de error
            $connection->rollback();
            echo $e->getMessage();
        }

        // Cerrar la conexión
        $connection->close();
    } else {
        echo "ID del producto no especificado.";
    }
} else {
    echo "Método de solicitud no permitido.";
}
?>
