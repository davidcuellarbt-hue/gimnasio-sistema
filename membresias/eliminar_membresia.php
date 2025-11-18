<?php
include('../conexion.php');
include('../check_auth.php'); // Solo usuarios logueados
// Si quieres que SOLO admin pueda eliminar:
// include('../check_admin.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {

    // Primero verificar si la membresía está relacionada con pagos
    $check = $conn->prepare("SELECT COUNT(*) FROM Pago WHERE idMembresia = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($usos);
    $check->fetch();
    $check->close();

    if ($usos > 0) {
        echo "<script>
            alert('No puedes eliminar esta membresía porque está asociada a pagos.');
            window.location.href = 'ver_membresias.php';
        </script>";
        exit;
    }

    // Eliminar
    $stmt = $conn->prepare("DELETE FROM Membresia WHERE idMembresia = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    echo "<script>
        alert('Membresía eliminada correctamente.');
        window.location.href = 'ver_membresias.php';
    </script>";
    exit;

} else {
    header("Location: ver_membresias.php");
    exit();
}
?>
