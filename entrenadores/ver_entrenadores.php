<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
include ('../check_admin.php');
?>
<h2>Entrenadores</h2>
<a class="card" href="registrar_entrenador.php" style="display:inline-block; margin-bottom:12px;">+ Nuevo Entrenador</a>

<table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Especialidad</th><th>Teléfono</th><th>Horario</th><th>Tipo</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php
    $sql = "SELECT * FROM Entrenador ORDER BY idEntrenador DESC";
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idEntrenador']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['especialidad']}</td>
                <td>{$row['telefono']}</td>
                <td>{$row['horario']}</td>
                <td>{$row['tipo']}</td>
                <td><a href='editar_entrenador.php?id={$row['idEntrenador']}'>Editar</a></td>
              </tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>
