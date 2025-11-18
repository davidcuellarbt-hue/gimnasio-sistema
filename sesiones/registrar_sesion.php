<?php
include('../header.php');
include('../conexion.php');

$msg = '';

// traer socios, entrenadores y membresías
$socios = $conn->query("SELECT idSocio, nombre FROM Socio ORDER BY nombre");
$entrenadores = $conn->query("SELECT idEntrenador, nombre FROM Entrenador ORDER BY nombre");
$membresias = $conn->query("SELECT idMembresia, tipo FROM Membresia ORDER BY tipo");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idSocio = intval($_POST['idSocio']);
    $idEntrenador = intval($_POST['idEntrenador']);
    $idMembresia = intval($_POST['idMembresia']);
    $fecha = $_POST['fecha_sesion'];
    $duracion = intval($_POST['duracion']);
    $tipo_sesion = trim($_POST['tipo_sesion']);
    $comentarios = trim($_POST['comentarios']);

    if ($idSocio <= 0 || $idEntrenador <= 0 || $idMembresia <= 0 || $fecha == '') {
        $msg = "⚠️ Completa todos los campos obligatorios correctamente.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Sesion (idSocio, idEntrenador, idMembresia, fecha_sesion, duracion, tipo_sesion, comentarios)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisiss", $idSocio, $idEntrenador, $idMembresia, $fecha, $duracion, $tipo_sesion, $comentarios);
        
        if ($stmt->execute()) {
            $msg = "✅ Sesión registrada exitosamente.";
        } else {
            $msg = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<h2>Registrar Sesión</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Socio</label>
    <select name="idSocio" required>
        <option value="">-- Selecciona socio --</option>
        <?php while($s = $socios->fetch_assoc()) echo "<option value='{$s['idSocio']}'>" . htmlspecialchars($s['nombre']) . "</option>"; ?>
    </select>

    <label>Entrenador</label>
    <select name="idEntrenador" required>
        <option value="">-- Selecciona entrenador --</option>
        <?php while($e = $entrenadores->fetch_assoc()) echo "<option value='{$e['idEntrenador']}'>" . htmlspecialchars($e['nombre']) . "</option>"; ?>
    </select>

    <label>Membresía</label>
    <select name="idMembresia" required>
        <option value="">-- Selecciona membresía --</option>
        <?php while($m = $membresias->fetch_assoc()) echo "<option value='{$m['idMembresia']}'>" . htmlspecialchars($m['tipo']) . "</option>"; ?>
    </select>

    <label>Fecha de la sesión</label>
    <input type="datetime-local" name="fecha_sesion" required>

    <label>Duración (minutos)</label>
    <input type="number" name="duracion" min="1" required>

    <label>Tipo de sesión</label>
    <input type="text" name="tipo_sesion" placeholder="Ej: Entrenamiento, Nutrición, Revisión" required>

    <label>Comentarios</label>
    <textarea name="comentarios" placeholder="Notas adicionales"></textarea>

    <button type="submit">Guardar</button>
</form>

<a href="ver_sesiones.php">Volver</a>
<?php include('../footer.php'); ?>

