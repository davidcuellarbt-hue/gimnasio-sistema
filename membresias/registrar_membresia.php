<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');


$msg = "";

// Obtener lista de socios
$socios = $conn->query("SELECT idSocio, nombre FROM Socio ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idSocio = intval($_POST['idSocio']);
    $tipo = trim($_POST['tipo']);
    $costo = floatval($_POST['costo']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    if ($idSocio <= 0 || $tipo == '' || $costo <= 0) {
        $msg = "⚠️ Por favor completa todos los campos correctamente.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Membresia (idSocio, tipo, costo, fecha_inicio, fecha_fin)
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdss", $idSocio, $tipo, $costo, $fecha_inicio, $fecha_fin);

        if ($stmt->execute()) {
            $msg = "✅ Membresía registrada correctamente.";
        } else {
            $msg = "❌ Error al registrar: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<div class="container">
    <h2 class="title">Registrar Membresía</h2>
    <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>

    <form method="POST">
        <label>Socio</label>
        <select name="idSocio" required>
            <option value="">-- Selecciona socio --</option>
            <?php while ($s = $socios->fetch_assoc()): ?>
                <option value="<?= $s['idSocio'] ?>"><?= htmlspecialchars($s['nombre']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Tipo de Membresía</label>
        <input type="text" name="tipo" placeholder="Ej: Mensual, Anual, Premium" required>

        <label>Costo</label>
        <input type="number" step="0.01" name="costo" placeholder="Ej: 500.00" required>

        <label>Fecha de Inicio</label>
        <input type="date" name="fecha_inicio" required value="<?= date('Y-m-d') ?>">

        <label>Fecha de Fin</label>
        <input type="date" name="fecha_fin" required>

        <button type="submit">Guardar Membresía</button>
    </form>

    <a href="ver_membresias.php" class="card" style="display:inline-block; margin-top:16px;">⬅ Volver</a>
</div>

<?php include('../footer.php'); ?>


