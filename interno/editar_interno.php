<?php
include('../header.php');
include('../conexion.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: ver_internos.php'); exit; }

$msg = '';
// obtener datos del interno
$stmt = $conn->prepare("SELECT tipo_contrato, salario, beneficios FROM Interno WHERE idEntrenador = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($tipo_contrato, $salario, $beneficios);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_contrato = trim($_POST['tipo_contrato']);
    $salario = floatval($_POST['salario']);
    $beneficios = trim($_POST['beneficios']);

    $stmt = $conn->prepare("UPDATE Interno SET tipo_contrato = ?, salario = ?, beneficios = ? WHERE idEntrenador = ?");
    $stmt->bind_param("sdis", $tipo_contrato, $salario, $beneficios, $id); // ajusta tipos si falla
    $stmt->execute();
    if ($stmt->affected_rows >= 0) $msg = "Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();
}
?>

<h2>Editar Datos Interno (Entrenador #<?php echo $id; ?>)</h2>
<?php if ($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Tipo de contrato</label>
    <input type="text" name="tipo_contrato" value="<?php echo htmlspecialchars($tipo_contrato); ?>">

    <label>Salario</label>
    <input type="number" step="0.01" name="salario" value="<?php echo htmlspecialchars($salario); ?>">

    <label>Beneficios</label>
    <input type="text" name="beneficios" value="<?php echo htmlspecialchars($beneficios); ?>">

    <button type="submit">Guardar</button>
</form>

<a href="ver_internos.php">Volver</a>
<?php include('../footer.php'); ?>
