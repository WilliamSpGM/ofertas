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

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Editar Cliente</h2>
    <form method="POST" action="actualizar_cliente.php?id=<?php echo $id; ?>">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $cliente['nombre']; ?>" required>
        </div>
        <div class="form-group">
            <label for="apellidos">Apellidos</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $cliente['apellidos']; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo $cliente['email']; ?>" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $cliente['telefono']; ?>" required>
        </div>
        <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $cliente['direccion']; ?>" required>
        </div>
        <div class="form-group">
            <label for="ciudad">Ciudad</label>
            <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo $cliente['ciudad']; ?>" required>
        </div>
        <div class="form-group">
            <label for="estado">Estado</label>
            <input type="text" class="form-control" id="estado" name="estado" value="<?php echo $cliente['estado']; ?>" required>
        </div>
        <div class="form-group">
            <label for="codigo_postal">Código Postal</label>
            <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" value="<?php echo $cliente['codigo_postal']; ?>" required>
        </div>
        <div class="form-group">
            <label for="pais">País</label>
            <input type="text" class="form-control" id="pais" name="pais" value="<?php echo $cliente['pais']; ?>" required>
        </div>
        <div class="form-group">
            <label for="fecha_nacimiento">Fecha de Nacimiento</label>
            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo $cliente['fecha_nacimiento']; ?>" required>
        </div>
        <div class="form-group">
            <label for="genero">Género</label>
            <input type="text" class="form-control" id="genero" name="genero" value="<?php echo $cliente['genero']; ?>" required>
        </div>
        <div class="form-group">
            <label for="estado_civil">Estado Civil</label>
            <input type="text" class="form-control" id="estado_civil" name="estado_civil" value="<?php echo $cliente['estado_civil']; ?>" required>
        </div>
        <div class="form-group">
            <label for="numero_tarjeta">Número de Tarjeta</label>
            <input type="text" class="form-control" id="numero_tarjeta" name="numero_tarjeta" value="<?php echo $cliente['numero_tarjeta']; ?>" required>
        </div>
        <div class="form-group">
            <label for="fecha_vencimiento_tarjeta">Fecha de Vencimiento de la Tarjeta</label>
            <input type="month" class="form-control" id="fecha_vencimiento_tarjeta" name="fecha_vencimiento_tarjeta" value="<?php echo $cliente['fecha_vencimiento_tarjeta']; ?>" required>
        </div>
        <div class="form-group">
            <label for="codigo_seguridad_tarjeta">Código de Seguridad de la Tarjeta</label>
            <input type="text" class="form-control" id="codigo_seguridad_tarjeta" name="codigo_seguridad_tarjeta" value="<?php echo $cliente['codigo_seguridad_tarjeta']; ?>" required>
        </div>
        <div class="form-group">
            <label for="observaciones">Observaciones</label>
            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" required><?php echo $cliente['observaciones']; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>