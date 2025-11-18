<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
include ('../check_admin.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $especialidad = trim($_POST['especialidad']);
    $telefono = trim($_POST['telefono']);
    $horario = trim($_POST['horario']);
    $tipo = $_POST['tipo'];

    $stmt = $conn->prepare("UPDATE Entrenador SET nombre=?, especialidad=?, telefono=?, horario=?, tipo=? WHERE idEntrenador=?");
    $stmt->bind_param("sssssi", $nombre, $especialidad, $telefono, $horario, $tipo, $id);
    if ($stmt->execute()) $msg = " Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();
}

$nombre=$especialidad=$telefono=$horario=$tipo='';
if ($id) {
    $stmt = $conn->prepare("SELECT nombre, especialidad, telefono, horario, tipo FROM Entrenador WHERE idEntrenador=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nombre,$especialidad,$telefono,$horario,$tipo);
    $stmt->fetch();
    $stmt->close();
} else {
    header('Location: ver_entrenadores.php'); exit;
}
?>

<h2>Editar Entrenador</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>

    <label>Especialidad</label>
    <input type="text" name="especialidad" value="<?php echo htmlspecialchars($especialidad); ?>">

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>">

    <label>Horario</label>
    <input type="text" name="horario" value="<?php echo htmlspecialchars($horario); ?>">

    <label>Tipo</label>
    <select name="tipo">
        <option value="Interno" <?php if($tipo==='Interno') echo 'selected'; ?>>Interno</option>
        <option value="Externo" <?php if($tipo==='Externo') echo 'selected'; ?>>Externo</option>
    </select>

    <button type="submit">Actualizar</button>
</form>

<a href="ver_entrenadores.php">Volver</a>
<?php include('../footer.php'); ?>
