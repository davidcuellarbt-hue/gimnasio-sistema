<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
include ('../check_admin.php');

$id = isset($_GET['id']) ? intval($_GET['id']):0;
$msg='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $edad = intval($_POST['edad']);
    $fecha_inscripcion = $_POST['fecha_inscripcion'];

    $stmt = $conn->prepare("UPDATE Socio SET nombre=?, correo=?, telefono=?, edad=?, fecha_inscripcion=? WHERE idSocio=?");
    $stmt->bind_param("sssisi", $nombre, $correo, $telefono, $edad, $fecha_inscripcion, $id);
    if ($stmt->execute()) $msg = " Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();
}

$nombre = $correo = $telefono = $edad = $fecha_inscripcion = '';
if ($id){
    $stmt = $conn->prepare("SELECT nombre, correo, telefono, edad, fecha_inscripcion FROM Socio WHERE idSocio=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nombre, $correo, $telefono, $edad, $fecha_inscripcion);
    $stmt->fetch();
    $stmt->close();
} else {
    header('Location: ver_socios.php'); exit;
}
?>

<h2>Editar Socio</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
    <label>Correo</label>
    <input type="email" name="correo" value="<?php echo htmlspecialchars($correo); ?>" required>
    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>">
    <label>Edad</label>
    <input type="number" name="edad" value="<?php echo htmlspecialchars($edad); ?>">
    <label>Fecha de inscripción</label>
    <input type="date" name="fecha_inscripcion" value="<?php echo htmlspecialchars($fecha_inscripcion); ?>">
    <button type="submit">Actualizar</button>
</form>

<a href="ver_socios.php">Volver</a>
<?php include('../footer.php'); ?>
