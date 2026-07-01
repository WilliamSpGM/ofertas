<?php
// Configuración de la conexión a la base de datos
include 'php/conexion.php';

// Verificar que los datos fueron enviados por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['your_name'];
    $contrasena = $_POST['your_pass'];

    // Iniciar la sesión
    session_start();

    // Preparar la sentencia SQL para obtener el usuario
    $sql_usuario = "SELECT id, Contraseña, Cargo FROM usuarios WHERE Correo = ?";
    if ($stmt_usuario = $connection->prepare($sql_usuario)) {
        $stmt_usuario->bind_param("s", $correo);
        $stmt_usuario->execute();
        $stmt_usuario->store_result();

        // Verificar si el usuario existe
        if ($stmt_usuario->num_rows > 0) {
            $stmt_usuario->bind_result($id_usuario, $hashed_password_usuario, $cargo_usuario);
            $stmt_usuario->fetch();

            // Verificar la contraseña
            if (password_verify($contrasena, $hashed_password_usuario)) {
                // Inicio de sesión exitoso
                $_SESSION['user_id'] = $id_usuario;
                $_SESSION['cargo'] = $cargo_usuario;

                // Redirigir según el cargo
                if ($cargo_usuario === 'administrador') {
                    header("Location: administrador/index.php");
                } elseif ($cargo_usuario === 'bodega') {
                    header("Location: VerBodega.php");
                } elseif ($cargo_usuario === 'vendedor') {
                    header("Location: vendedor.html");
                } else {
                    header("Location: login.php?error=cargo_no_reconocido");
                }
                exit();
            } else {
                echo "Contraseña incorrecta.";
            }
        }
        $stmt_usuario->close();
    }

    // Preparar la sentencia SQL para obtener el cliente
    $sql_cliente = "SELECT id, Contrasena FROM clientes WHERE Correo = ?";
    if ($stmt_cliente = $connection->prepare($sql_cliente)) {
        $stmt_cliente->bind_param("s", $correo);
        $stmt_cliente->execute();
        $stmt_cliente->store_result();

        // Verificar si el cliente existe
        if ($stmt_cliente->num_rows > 0) {
            $stmt_cliente->bind_result($id_cliente, $hashed_password_cliente);
            $stmt_cliente->fetch();

            // Verificar la contraseña
            if (password_verify($contrasena, $hashed_password_cliente)) {
                // Inicio de sesión exitoso
                $_SESSION['cliente_id'] = $id_cliente;

                // Redirigir a index.php
                header("Location: index.php");
                exit();
            } else {
                echo "Contraseña incorrecta.";
            }
        } else {
            echo "Correo o contraseña incorrectos.";
        }
        $stmt_cliente->close();
    }
}

// Cerrar la conexión
$connection->close();
?>