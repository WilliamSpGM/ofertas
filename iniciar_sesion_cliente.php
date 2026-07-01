<?php
// Configuración de la conexión a la base de datos
include 'php/conexion.php';

// Verificar que los datos fueron enviados por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['your_email'];
    $contrasena = $_POST['your_pass'];

    // Preparar la sentencia SQL para obtener el cliente
    $sql = "SELECT id, contrasena FROM clientes WHERE email = ?";
    if ($stmt = $connection->prepare($sql)) {
        $stmt->bind_param("s", $correo);

        // Ejecutar la consulta
        $stmt->execute();
        $stmt->store_result();

        // Verificar si el cliente existe
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashed_password);
            $stmt->fetch();

            // Verificar la contraseña
            if (password_verify($contrasena, $hashed_password)) {
                // Inicio de sesión exitoso
                session_start();
                $_SESSION['cliente_id'] = $id;

                // Redirigir a la página de inicio del cliente
                header("Location: index.php");
                exit();
            } else {
                // Contraseña incorrecta
                echo "Contraseña incorrecta.";
            }
        } else {
            // Cliente no encontrado
            echo "Correo no encontrado.";
        }

        // Cerrar la declaración
        $stmt->close();
    } else {
        echo "Error en la preparación de la declaración: " . $connection->error;
    }
}

// Cerrar la conexión
$connection->close();
?>

// Cerrar la conexión
$connection->close();
?>  