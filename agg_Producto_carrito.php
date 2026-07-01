<?php
if (!isset($_SESSION["usuario"])) {
    print "<script>alert(\"Acción imposible primero inicia sesion antes de comprar!\");window.location='login.php';</script>";
}
?>
<?php

