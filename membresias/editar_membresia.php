<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
include ('../check_admin.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = trim($_POST['tipo']);
    $costo = floatval($_POST['costo']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    $stmt = $conn->prepare("UPDATE Membresia SET tipo=?, costo=?, fecha_inicio=?, fecha_fin=? WHERE idMembresia=?");
    $stmt->bind_param("sdssi", $tipo, $costo, $fecha_inicio, $fecha_fin, $id);
    if ($stmt->execute()) $msg = " Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();
}

$tipo = $costo = $fecha_inicio = $fecha_fin = '';
if ($id) {
    $stmt = $conn->prepare("SELECT tipo, costo, fecha_inicio, fecha_fin FROM Membresia WHERE idMembresia=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($tipo, $costo, $fecha_inicio, $fecha_fin);
    $stmt->fetch();
    $stmt->close();
} else {
    header('Location: ver_membresias.php'); exit;
}
?>

<h2>Editar Membresía</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="POST">
    <label>Tipo</label>
    <input type="text" name="tipo" value="<?php echo htmlspecialchars($tipo); ?>" required>

    <label>Costo</label>
    <input type="number" step="0.01" name="costo" value="<?php echo htmlspecialchars($costo); ?>" required>

    <label>Fecha inicio</label>
    <input type="date" name="fecha_inicio" value="<?php echo htmlspecialchars($fecha_inicio); ?>" required>

    <label>Fecha fin</label>
    <input type="date" name="fecha_fin" value="<?php echo htmlspecialchars($fecha_fin); ?>" required>

    <button type="submit">Actualizar</button>
</form>
<a href="ver_membresias.php">Volver</a>

<?php include('../footer.php'); ?>
