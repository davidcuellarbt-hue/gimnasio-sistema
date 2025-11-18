<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');


$msg = '';

// Traer membresías
$membresias = $conn->query("SELECT idMembresia, tipo FROM Membresia ORDER BY tipo");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idMembresia = intval($_POST['idMembresia']);
    $fecha_pago = $_POST['fecha_pago'];
    $monto = floatval($_POST['monto']);
    $metodo_pago = trim($_POST['metodo_pago']);

    if ($idMembresia <= 0 || $monto <= 0 || $fecha_pago == '') {
        $msg = "Completa los campos obligatorios correctamente.";
    } else {
        // Insertar en la tabla Pago
        $stmt = $conn->prepare("INSERT INTO Pago (idMembresia, fecha_pago, monto, metodo_pago) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $idMembresia, $fecha_pago, $monto, $metodo_pago);

        if ($stmt->execute()) {
            $msg = "Pago registrado correctamente.";
        } else {
            $msg = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<h2>Registrar Pago</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <label>Membresía</label>
    <select name="idMembresia" required>
        <option value="">-- Selecciona membresía --</option>
        <?php while ($m = $membresias->fetch_assoc()) {
            echo "<option value='{$m['idMembresia']}'>" . htmlspecialchars($m['tipo']) . "</option>";
        } ?>
    </select>

    <label>Fecha de pago</label>
    <input type="date" name="fecha_pago" value="<?php echo date('Y-m-d'); ?>" required>

    <label>Monto</label>
    <input type="number" step="0.01" name="monto" required>

    <label>Método de pago</label>
    <input type="text" name="metodo_pago" placeholder="Efectivo, Tarjeta, Transferencia" required>

    <button type="submit">Registrar</button>
</form>

<a href="ver_pagos.php">Volver</a>
<?php include('../footer.php'); ?>


