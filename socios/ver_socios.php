<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');
?>
<h2>Socios</h2>
<a class="card" href="registrar_socio.php" style="display:inline-block; margin-bottom:12px;">+ Nuevo Socio</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Edad</th>
            <th>Inscripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $sql = "SELECT * FROM Socio ORDER BY idSocio DESC";
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idSocio']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['correo']}</td>
                <td>{$row['telefono']}</td>
                <td>{$row['edad']}</td>
                <td>{$row['fecha_inscripcion']}</td>
                <td>
                    <a href='editar_socio.php?id={$row['idSocio']}'>Editar</a> |
                    <a href='../asignaciones/agregar_asignacion.php?pre_idSocio={$row['idSocio']}'>Asignar entrenador</a>
                </td>
              </tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>

