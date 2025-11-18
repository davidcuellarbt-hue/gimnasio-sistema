<?php
if ($_SESSION['rol'] !== 'admin') {
    die("Acceso restringido: No tienes permisos para realizar esta acción.");
}
?>
