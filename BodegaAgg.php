<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="estilo.css" />
</head>

<body>

    <header>
        <h1><a href="Bodega.html">WSoluciones</a></h1>
        <nav>
            <a href="Ventas.html">Pedidos</a>
            <a href="VerBodega.php">Bodega</a>
        </nav>
        <div>
            <a class="bnt1" href="#">Cerrar Sesion <i class="glyphicon glyphicon-user" style="color: white; padding: 5px;"></i></a>
        </div>
    </header>
    <br>
    <br>
    <br>
    <br>
    
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>

    <?php
    require_once('php/conexion.php');

    $query = "SELECT * FROM producto";
    $execute = mysqli_query($connection, $query) or die(mysqli_errno($connection));

    $fila = mysqli_fetch_array($execute);
    ?>

    


    <div class="container formulario mt-5">
        <div class="mt-5 formulario">
            <form class="row" method="post" action="registro.php">
                <label class="col-1" for="foto">Foto:</label><br>
                <label class="col-2" id="fechaentrada" name="fechaentrada"> <img src="<?php echo substr($fila['Foto'],3) ?>" width="120" alt=""> </label><br>
                <br>
                <label class="col-1" for="nombre">Nombre del Producto:</label><br>
                <label class="col-2" for="nombre"><?php echo $fila['NombreProducto']?></label><br>
                <br>
                <label class="col-1" for="descripcion">Descripción:</label><br>
                <label class="col-2" for="descripcion"><?php echo $fila['Descripcion']?></label><br>
                <br>
                <label class="col-1" for="codigo">Código:</label><br>
                <label class="col-1" for="codigo"><?php echo $fila['Codigo']?></label><br>
                <br>
                <label for="cantidad">Cantidad:</label><br>
                <input type="number" id="cantidad" name="cantidad">
                <br>
                <label for="fechaentrada">Fecha de entrada:</label><br>
                <input type="date" id="fechaentrada" name="fechaentrada">
                <br>
                <label for="fechavencimiento">Fecha de vencimiento:</label><br>
                <input type="date" id="fechavencimiento" name="fechavencimiento">
                <br>
                <label for="precio">Precio:</label><br>
                <input type="number" id="precio" name="precio">
                <br>
                <input class="mt-3" type="submit" value="Enviar">
            </form>
        </div>

    </div>
   


</body>

</html>