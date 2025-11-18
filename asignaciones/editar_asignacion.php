<?php
include('../header.php');
include('../conexion.php');


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = '';

if (!$id) {
    header('Location: asignaciones.php'); exit;
}

// traer datos existentes
$stmt = $conn->prepare("SELECT idSocio, idEntrenador, fecha_asignacion, tipo_asignacion, activo FROM Asignacion WHERE idAsignacion = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($idSocio, $idEntrenador, $fecha_asignacion, $tipo_asignacion, $activo);
$stmt->fetch();
$stmt->close();

// traer listas
$socios = $conn->query("SELECT idSocio, nombre FROM Socio ORDER BY nombre");
$entrenadores = $conn->query("SELECT idEntrenador, nombre FROM Entrenador ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newSocio = intval($_POST['idSocio']);
    $newEntrenador = intval($_POST['idEntrenador']);
    $newFecha = $_POST['fecha_asignacion'];
    $newTipo = trim($_POST['tipo_asignacion']);
    $newActivo = isset($_POST['activo']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE Asignacion SET idSocio = ?, idEntrenador = ?, fecha_asignacion = ?, tipo_asignacion = ?, activo = ? WHERE idAsignacion = ?");
    $stmt->bind_param("iissii", $newSocio, $newEntrenador, $newFecha, $newTipo, $newActivo, $id);
    if ($stmt->execute()) $msg = "✅ Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();

    // refrescar variables mostradas
    $idSocio = $newSocio; $idEntrenador = $newEntrenador; $fecha_asignacion = $newFecha; $tipo_asignacion = $newTipo; $activo = $newActivo;
}
?>

<h2>Editar Asignación</h2>
<?php if ($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Socio</label>
    <select name="idSocio" required>
        <?php while ($s = $socios->fetch_assoc()) {
            $sel = ($s['idSocio'] == $idSocio) ? 'selected' : '';
            echo "<option value='{$s['idSocio']}' $sel>" . htmlspecialchars($s['nombre']) . "</option>";
        } ?>
    </select>

    <label>Entrenador</label>
    <select name="idEntrenador" required>
        <?php while ($e = $entrenadores->fetch_assoc()) {
            $sel = ($e['idEntrenador'] == $idEntrenador) ? 'selected' : '';
            echo "<option value='{$e['idEntrenador']}' $sel>" . htmlspecialchars($e['nombre']) . "</option>";
        } ?>
    </select>

    <label>Fecha de asignación</label>
    <input type="date" name="fecha_asignacion" value="<?php echo htmlspecialchars($fecha_asignacion); ?>" required>

    <label>Tipo de asignación</label>
    <input type="text" name="tipo_asignacion" value="<?php echo htmlspecialchars($tipo_asignacion); ?>">

    <label><input type="checkbox" name="activo" <?php if($activo) echo 'checked'; ?>> Activa</label>

    <button type="submit">Actualizar</button>
</form>

<a href="asignaciones.php">Volver</a>
<?php include('../footer.php'); ?>
