<?php
// reactivar_asignacion.php -> pone activo = 1
include('../conexion.php');


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $stmt = $conn->prepare("UPDATE Asignacion SET activo = 1 WHERE idAsignacion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: asignaciones.php?show_inactive=1');
exit;
