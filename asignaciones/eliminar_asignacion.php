<?php
// eliminar_asignacion.php -> elimina lógicamente (activo = 0)
include('../conexion.php');


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $stmt = $conn->prepare("UPDATE Asignacion SET activo = 0 WHERE idAsignacion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: asignaciones.php');
exit;
