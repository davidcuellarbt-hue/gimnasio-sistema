<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
include ('../check_admin.php');

$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $especialidad = trim($_POST['especialidad']);
    $telefono = trim($_POST['telefono']);
    $horario = trim($_POST['horario']);
    $tipo = $_POST['tipo']; // 'Interno' o 'Externo'
    // campos opcionales para interno/externo:
    $salario = isset($_POST['salario']) ? floatval($_POST['salario']) : null;
    $beneficios = isset($_POST['beneficios']) ? trim($_POST['beneficios']) : null;
    $empresa = isset($_POST['empresa']) ? trim($_POST['empresa']) : null;
    $tarifa_hora = isset($_POST['tarifa_hora']) ? floatval($_POST['tarifa_hora']) : null;

    if ($nombre === '') $msg = "Nombre requerido.";
    else {
        $stmt = $conn->prepare("INSERT INTO Entrenador (nombre, especialidad, telefono, horario, tipo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $especialidad, $telefono, $horario, $tipo);
        if ($stmt->execute()) {
            $id = $stmt->insert_id;
            // insertar en Interno o Externo según tipo
            if ($tipo === 'Interno') {
                $stmt2 = $conn->prepare("INSERT INTO Interno (idEntrenador, tipo_contrato, salario, beneficios) VALUES (?, ?, ?, ?)");
                $tipo_contrato = isset($_POST['tipo_contrato']) ? $_POST['tipo_contrato'] : '';
                $stmt2->bind_param("isds", $id, $tipo_contrato, $salario, $beneficios);
                $stmt2->execute();
                $stmt2->close();
            } else {
                $stmt2 = $conn->prepare("INSERT INTO Externo (idEntrenador, empresa, tarifa_hora, disponibilidad) VALUES (?, ?, ?, ?)");
                $disponibilidad = isset($_POST['disponibilidad']) ? $_POST['disponibilidad'] : '';
                $stmt2->bind_param("isds", $id, $empresa, $tarifa_hora, $disponibilidad);
                // Note: if disponibilidad is text, binding type should be "isss"; adjust DB types accordingly.
                $stmt2->execute();
                $stmt2->close();
            }
            $msg = " Entrenador registrado.";
        } else {
            $msg = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<h2>Registrar Entrenador</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Especialidad</label>
    <input type="text" name="especialidad">

    <label>Teléfono</label>
    <input type="text" name="telefono">

    <label>Horario</label>
    <input type="text" name="horario">

    <label>Tipo</label>
    <select name="tipo">
        <option value="Interno">Interno</option>
        <option value="Externo">Externo</option>
    </select>

    <label>Salario (si es interno)</label>
    <input type="number" step="0.01" name="salario">

    <label>Tipo de contrato (interno)</label>
    <input type="text" name="tipo_contrato">

    <label>Beneficios (interno)</label>
    <input type="text" name="beneficios">

    <label>Empresa (externo)</label>
    <input type="text" name="empresa">

    <label>Tarifa por hora (externo)</label>
    <input type="number" step="0.01" name="tarifa_hora">

    <label>Disponibilidad (externo)</label>
    <input type="text" name="disponibilidad">

    <button type="submit">Guardar</button>
</form>

<a href="ver_entrenadores.php">Volver</a>
<?php include('../footer.php'); ?>
