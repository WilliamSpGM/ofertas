<!doctype html>
<html lang="en">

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
        echo "Usuario actualizado exitosamente.";
    } else {
        echo "Error al actualizar el usuario: " . $connection->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Editar Perfil</h2>
        <form method="POST" action="actualizar_perfil.php?id=<?php echo $id; ?>">
            <div class="form-group">
                <label for="Cargo">Cargo</label>
                <select class="form-control" id="Cargo" name="Cargo" required>
                    <option value="administrador" <?php echo $usuario['Cargo'] == 'administrador' ? 'selected' : ''; ?>>Administrador</option>
                    <option value="bodega" <?php echo $usuario['Cargo'] == 'bodega' ? 'selected' : ''; ?>>Bodega</option>
                    <option value="vendedor" <?php echo $usuario['Cargo'] == 'vendedor' ? 'selected' : ''; ?>>Vendedor</option>
                </select>
            </div>
            <div class="form-group">
                <label for="NombreUsuario">Nombre de Usuario</label>
                <input type="text" class="form-control" id="NombreUsuario" name="NombreUsuario" value="<?php echo $usuario['NombreUsuario']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Identificacion">Identificación</label>
                <input type="text" class="form-control" id="Identificacion" name="Identificacion" value="<?php echo $usuario['Identificacion']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Telefono">Teléfono</label>
                <input type="text" class="form-control" id="Telefono" name="Telefono" value="<?php echo $usuario['Telefono']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Direccion">Dirección</label>
                <input type="text" class="form-control" id="Direccion" name="Direccion" value="<?php echo $usuario['Direccion']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Correo">Correo</label>
                <input type="email" class="form-control" id="Correo" name="Correo" value="<?php echo $usuario['Correo']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Usuario">Usuario</label>
                <input type="text" class="form-control" id="Usuario" name="Usuario" value="<?php echo $usuario['Usuario']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Contraseña">Contraseña</label>
                <input type="password" class="form-control" id="Contraseña" name="Contraseña" value="<?php echo $usuario['Contraseña']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>