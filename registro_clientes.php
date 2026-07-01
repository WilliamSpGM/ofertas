<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Icon -->
    <link rel="stylesheet" href="fonts/material-icon/css/material-design-iconic-font.min.css">
    

    <!-- Main css -->
    


        <!-- Google Web Fonts -->
   

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
 

    <!-- Libraries Stylesheet -->
  


    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <title>Registro de Usuario</title>
    <!-- Bootstrap CSS -->
   

 
</head>

<body>

<?php include 'nanvar.php';  ?> 

<br>
<br>
<br>
<br>

<div class="row">
                    <div class="offset-xl-2 col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="row justify-content-center align-items-center min-vh-100">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="mb-0">Registrar Cliente</h4>
                                    </div>
                                    <div class="card-body">
                                        <form class="needs-validation" novalidate="" method="POST" action="administrador/registrar_cliente.php" enctype="multipart/form-data">
                                            
                                            <div class="mb-3">
                                                <label for="clienteNombre">Nombre</label>
                                                <input type="text" class="form-control" id="clienteNombre" name="nombre" placeholder="Nombre del cliente" required="">
                                                <div class="invalid-feedback">
                                                    El nombre del cliente es requerido.
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteApellido">Apellido</label>
                                                <input type="text" class="form-control" id="clienteApellido" name="apellidos" placeholder="Apellido del cliente" required="">
                                                <div class="invalid-feedback">
                                                    El apellido del cliente es requerido.
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteEmail">Correo</label>
                                                <input type="email" class="form-control" id="clienteCorreo" name="Correo" placeholder="Correo electrónico" required="">
                                                <div class="invalid-feedback">
                                                    El correo es requerido.
                                                </div>
                                            </div>
                                            <br>
                                            <div class="mb-3" style="border-top: 1px solid rgba(95, 95, 95, 0.664); padding-top: 2rem;">
                                                <label for="clienteTelefono">Teléfono</label>
                                                <input type="text" class="form-control" id="clienteTelefono" name="telefono" placeholder="Teléfono">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteDireccion">Dirección</label>
                                                <input type="text" class="form-control" id="clienteDireccion" name="direccion" placeholder="Dirección">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteCiudad">Ciudad</label>
                                                <input type="text" class="form-control" id="clienteCiudad" name="ciudad" placeholder="Ciudad">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteEstado">departamento</label>
                                                <input type="text" class="form-control" id="clienteEstado" name="estado" placeholder="Estado">
                                            </div>
                                            <br>
                                            <div class="mb-3" style="border-top: 1px solid rgba(95, 95, 95, 0.664); padding-top: 2rem;">>
                                                <label for="clienteCodigoPostal">Código Postal</label>
                                                <input type="text" class="form-control" id="clienteCodigoPostal" name="codigo_postal" placeholder="Código Postal">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clientePais">País</label>
                                                <input type="text" class="form-control" id="clientePais" name="pais" placeholder="País">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteContrasena">Contraseña</label>
                                                <input type="password" class="form-control" id="clienteContrasena" name="Contrasena" placeholder="Contraseña" required="">
                                                <div class="invalid-feedback">
                                                    La contraseña es requerida.
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteFechaNacimiento">Fecha de Nacimiento</label>
                                                <input type="date" class="form-control" id="clienteFechaNacimiento" name="fecha_nacimiento">
                                            </div>
                                            <br>
                                            <div class="mb-3" style="border-top: 1px solid rgba(95, 95, 95, 0.664); padding-top: 2rem;">
                                                <label for="clienteGenero">Género</label>
                                                <select class="form-control" id="clienteGenero" name="genero">
                                                    <option value="">Seleccionar</option>
                                                    <option value="Masculino">Masculino</option>
                                                    <option value="Femenino">Femenino</option>
                                                    <option value="Otro">Otro</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteEstadoCivil">Estado Civil</label>
                                                <select class="form-control" id="clienteEstadoCivil" name="estado_civil">
                                                    <option value="">Seleccionar</option>
                                                    <option value="Soltero">Soltero</option>
                                                    <option value="Casado">Casado</option>
                                                    <option value="Divorciado">Divorciado</option>
                                                    <option value="Viudo">Viudo</option>
                                                    <option value="Otro">Otro</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteTarjeta">Número de Tarjeta</label>
                                                <input type="text" class="form-control" id="clienteTarjeta" name="numero_tarjeta" placeholder="Número de Tarjeta">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteFechaVencimientoTarjeta">Fecha de Vencimiento de la Tarjeta</label>
                                                <input type="date" class="form-control" id="clienteFechaVencimientoTarjeta" name="fecha_vencimiento_tarjeta">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteCodigoSeguridadTarjeta">Código de Seguridad de la Tarjeta</label>
                                                <input type="text" class="form-control" id="clienteCodigoSeguridadTarjeta" name="codigo_seguridad_tarjeta" placeholder="Código de Seguridad">
                                            </div>
                                            <div class="mb-3">
                                                <label for="clienteObservaciones">Observaciones</label>
                                                <textarea class="form-control" id="clienteObservaciones" name="observaciones" placeholder="Observaciones"></textarea>
                                            </div>
                                            <hr class="mb-4">
                                            <button class="btn btn-primary btn-lg btn-block" type="submit">Guardar Cliente</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

<!-- Bootstrap JS (opcional, para componentes interactivos) -->

</body>
</html>