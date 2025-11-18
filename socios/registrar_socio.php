<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');


$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $edad = intval($_POST['edad']);
    $fecha_inscripcion = $_POST['fecha_inscripcion'];

    if ($nombre==='' || $correo==='') {
        $msg = "Completa los campos obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Socio (nombre, correo, telefono, edad, fecha_inscripcion) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $nombre, $correo, $telefono, $edad, $fecha_inscripcion);
        if ($stmt->execute()) $msg = " Socio registrado.";
        else $msg = "Error: " . $stmt->error;
        $stmt->close();
    }
}
?>

<h2>Registrar Socio</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Correo</label>
    <input type="email" name="correo" required>

    <label>Teléfono</label>
    <input type="text" name="telefono">

    <label>Edad</label>
    <input type="number" name="edad" min="0">

    <label>Fecha de inscripción</label>
    <input type="date" name="fecha_inscripcion" value="<?php echo date('Y-m-d'); ?>">

    <button type="submit">Guardar</button>
</form>

<a href="ver_socios.php">Volver</a>

<?php include('../footer.php'); ?>
