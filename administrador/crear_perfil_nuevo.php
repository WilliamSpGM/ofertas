<?php


// Crear conexión
include '../php/conexion.php';

// Verificar conexión
if ($connection->connect_error) {
    die("Conexión fallida: " . $connection->connect_error);
}

// Verificar que los datos fueron enviados por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cargo = $_POST['Cargo'];
    $nombre = $_POST['NombreUsuario'];
    $identificacion = $_POST['Identificacion'];
    $telefono = $_POST['Telefono'];
    $direccion = $_POST['Direccion'];
    $correo = $_POST['Correo'];
    $usuario = $_POST['Usuario'];
    $contrasena = password_hash($_POST['Contraseña'], PASSWORD_DEFAULT); // Encriptar contraseña

    // Preparar la sentencia SQL para insertar los datos
    $sql = "INSERT INTO usuarios (Cargo, NombreUsuario, Identificacion, Telefono, Direccion, Correo, Usuario, Contraseña)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    // Preparar y vincular
    if ($stmt = $connection->prepare($sql)) {
        $stmt->bind_param("ssssssss", $cargo, $nombre, $identificacion, $telefono, $direccion, $correo, $usuario, $contrasena);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo "Nuevo perfil creado exitosamente",
            "<a href='influencer-profile.php' class='btn btn-primary rounded m-2'>Editar</a> ";;
        } else {
            echo "Error: " . $stmt->error;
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