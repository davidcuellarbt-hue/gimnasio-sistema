<?php
include('../header.php');
include('../conexion.php');


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: ver_externos.php'); exit; }

$msg = '';
// obtener datos del externo
$stmt = $conn->prepare("SELECT empresa, tarifa_hora, disponibilidad FROM Externo WHERE idEntrenador = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($empresa, $tarifa_hora, $disponibilidad);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empresa = trim($_POST['empresa']);
    $tarifa_hora = floatval($_POST['tarifa_hora']);
    $disponibilidad = trim($_POST['disponibilidad']);

    $stmt = $conn->prepare("UPDATE Externo SET empresa = ?, tarifa_hora = ?, disponibilidad = ? WHERE idEntrenador = ?");
    $stmt->bind_param("sdsi", $empresa, $tarifa_hora, $disponibilidad, $id);
    $stmt->execute();
    if ($stmt->affected_rows >= 0) $msg = " Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();
}
?>

<h2>Editar Datos Externo (Entrenador #<?php echo $id; ?>)</h2>
<?php if ($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Empresa</label>
    <input type="text" name="empresa" value="<?php echo htmlspecialchars($empresa); ?>">

    <label>Tarifa por hora</label>
    <input type="number" step="0.01" name="tarifa_hora" value="<?php echo htmlspecialchars($tarifa_hora); ?>">

    <label>Disponibilidad</label>
    <input type="text" name="disponibilidad" value="<?php echo htmlspecialchars($disponibilidad); ?>">

    <button type="submit">Guardar</button>
</form>

<a href="ver_externos.php">Volver</a>
<?php include('../footer.php'); ?>
