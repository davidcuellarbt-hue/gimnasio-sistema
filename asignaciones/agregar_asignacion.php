<?php
// agregar_asignacion.php (corregido)
include('../header.php');
include('../conexion.php');


// mostrar errores SQL en desarrollo (quita en producción)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$msg = '';

// obtener pre_idSocio desde GET (si viene en la URL)
$pre_idSocio = isset($_GET['pre_idSocio']) ? intval($_GET['pre_idSocio']) : 0;

// traer socios y entrenadores (una sola vez)
$socios = $conn->query("SELECT idSocio, nombre FROM Socio ORDER BY nombre");
$entrenadores = $conn->query("SELECT idEntrenador, nombre FROM Entrenador ORDER BY nombre");

// manejar envío
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // conservar pre_idSocio si viene en la URL (útil cuando se hace POST desde enlace con ?pre_idSocio=)
    $pre_idSocio = isset($_GET['pre_idSocio']) ? intval($_GET['pre_idSocio']) : $pre_idSocio;

    $idSocio = intval($_POST['idSocio']);
    $idEntrenador = intval($_POST['idEntrenador']);
    $fecha = $_POST['fecha_asignacion'];
    $tipo = trim($_POST['tipo_asignacion']);
    $activo = isset($_POST['activo']) ? 1 : 0;

    // validación simple
    if ($idSocio <= 0 || $idEntrenador <= 0 || $fecha == '') {
        $msg = "Completa los campos obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Asignacion (idSocio, idEntrenador, fecha_asignacion, tipo_asignacion, activo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iissi", $idSocio, $idEntrenador, $fecha, $tipo, $activo);
        if ($stmt->execute()) {
            $msg = "✅ Asignación creada correctamente.";
            // opcional: redirigir a listado
            // header('Location: asignaciones.php'); exit;
        } else {
            $msg = "Error: " . $stmt->error;
        }
        $stmt->close();
    }

    // volver a obtener listas por si queremos mostrar el formulario después del POST
    $socios = $conn->query("SELECT idSocio, nombre FROM Socio ORDER BY nombre");
    $entrenadores = $conn->query("SELECT idEntrenador, nombre FROM Entrenador ORDER BY nombre");
}
?>

<h2>Agregar Asignación</h2>
<?php if ($msg) echo "<p>$msg</p>"; ?>

<!-- Mantener query string en el action para conservar pre_idSocio -->
<form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
    <label>Socio</label>
    <select name="idSocio" required>
        <option value="">-- Selecciona socio --</option>
        <?php
        // recorremos una sola vez y marcamos el preseleccionado si aplica
        while ($s = $socios->fetch_assoc()) {
            $sel = ($pre_idSocio && $pre_idSocio == $s['idSocio']) ? 'selected' : '';
            echo "<option value='{$s['idSocio']}' $sel>" . htmlspecialchars($s['nombre']) . "</option>";
        }
        ?>
    </select>

    <label>Entrenador</label>
    <select name="idEntrenador" required>
        <option value="">-- Selecciona entrenador --</option>
        <?php while ($e = $entrenadores->fetch_assoc()) {
            echo "<option value='{$e['idEntrenador']}'>" . htmlspecialchars($e['nombre']) . "</option>";
        } ?>
    </select>

    <label>Fecha de asignación</label>
    <input type="date" name="fecha_asignacion" required value="<?php echo date('Y-m-d'); ?>">

    <label>Tipo de asignación</label>
    <input type="text" name="tipo_asignacion" placeholder="Ej: Entrenamiento personal, Nutrición">

    <label><input type="checkbox" name="activo" checked> Activa</label>

    <button type="submit">Guardar</button>
</form>

<a href="asignaciones.php">Volver</a>
<?php include('../footer.php'); ?>

