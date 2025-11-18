<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
include ('../check_admin.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: ver_pagos.php'); exit; }

$msg = '';
// obtener datos actuales
$stmt = $conn->prepare("SELECT idSocio, idMembresia, fecha_pago, monto, metodo_pago FROM Pago WHERE idPago = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($idSocio, $idMembresia, $fecha_pago, $monto, $metodo_pago);
$stmt->fetch();
$stmt->close();

$socios = $conn->query("SELECT idSocio, nombre FROM Socio ORDER BY nombre");
$membresias = $conn->query("SELECT idMembresia, tipo FROM Membresia ORDER BY tipo");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newSocio = intval($_POST['idSocio']);
    $newMembresia = intval($_POST['idMembresia']);
    $newFecha = $_POST['fecha_pago'];
    $newMonto = floatval($_POST['monto']);
    $newMetodo = trim($_POST['metodo_pago']);

    $stmt = $conn->prepare("UPDATE Pago SET idSocio = ?, idMembresia = ?, fecha_pago = ?, monto = ?, metodo_pago = ? WHERE idPago = ?");
    $stmt->bind_param("iids si", $newSocio, $newMembresia, $newFecha, $newMonto, $newMetodo, $id);
    $stmt->execute();
    if ($stmt->affected_rows >= 0) $msg = "Actualizado.";
    else $msg = "Error: " . $stmt->error;
    $stmt->close();

    // refrescar variables
    $idSocio = $newSocio; $idMembresia = $newMembresia; $fecha_pago = $newFecha; $monto = $newMonto; $metodo_pago = $newMetodo;
}
?>

<h2>Editar Pago</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Socio</label>
    <select name="idSocio" required>
        <?php while ($s = $socios->fetch_assoc()) {
            $sel = ($s['idSocio'] == $idSocio) ? 'selected' : '';
            echo "<option value='{$s['idSocio']}' $sel>" . htmlspecialchars($s['nombre']) . "</option>";
        } ?>
    </select>

    <label>Membresía</label>
    <select name="idMembresia" required>
        <?php while ($m = $membresias->fetch_assoc()) {
            $sel = ($m['idMembresia'] == $idMembresia) ? 'selected' : '';
            echo "<option value='{$m['idMembresia']}' $sel>" . htmlspecialchars($m['tipo']) . "</option>";
        } ?>
    </select>

    <label>Fecha de pago</label>
    <input type="date" name="fecha_pago" value="<?php echo htmlspecialchars($fecha_pago); ?>" required>

    <label>Monto</label>
    <input type="number" step="0.01" name="monto" value="<?php echo htmlspecialchars($monto); ?>" required>

    <label>Método de pago</label>
    <input type="text" name="metodo_pago" value="<?php echo htmlspecialchars($metodo_pago); ?>">

    <button type="submit">Actualizar</button>
</form>

<a href="ver_pagos.php">Volver</a>
<?php include('../footer.php'); ?>