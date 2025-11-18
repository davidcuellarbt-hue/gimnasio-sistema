<?php
// conexion.php
$host = "sql110.infinityfree.com";
$user = "if0_40139095";
$pass = "CEY69bEVSzm";
$db   = "if0_40139095_app_prueba";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_errno) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
