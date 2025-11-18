<?php
// asignaciones.php - listado de asignaciones activas
include('../header.php');
include('../conexion.php');

?>
<h2>Asignaciones</h2>
<a class="card" href="agregar_asignacion.php" style="display:inline-block; margin-bottom:12px;">+ Nueva Asignación</a>
<a class="card" href="asignaciones.php?show_inactive=1" style="display:inline-block; margin-bottom:12px; margin-left:8px;">Mostrar inactivas</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Socio</th>
            <th>Entrenador</th>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $show_inactive = isset($_GET['show_inactive']) && $_GET['show_inactive'] == 1;
    if ($show_inactive) {
        $stmt = $conn->prepare("SELECT a.idAsignacion, s.nombre AS socio, e.nombre AS entrenador, a.fecha_asignacion, a.tipo_asignacion, a.activo
                                FROM Asignacion a
                                LEFT JOIN Socio s ON a.idSocio = s.idSocio
                                LEFT JOIN Entrenador e ON a.idEntrenador = e.idEntrenador
                                ORDER BY a.fecha_asignacion DESC");
    } else {
        $stmt = $conn->prepare("SELECT a.idAsignacion, s.nombre AS socio, e.nombre AS entrenador, a.fecha_asignacion, a.tipo_asignacion, a.activo
                                FROM Asignacion a
                                LEFT JOIN Socio s ON a.idSocio = s.idSocio
                                LEFT JOIN Entrenador e ON a.idEntrenador = e.idEntrenador
                                WHERE a.activo = 1
                                ORDER BY a.fecha_asignacion DESC");
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $activo = $row['activo'] ? 'Sí' : 'No';
        echo "<tr>
                <td>{$row['idAsignacion']}</td>
                <td>" . htmlspecialchars($row['socio']) . "</td>
                <td>" . htmlspecialchars($row['entrenador']) . "</td>
                <td>{$row['fecha_asignacion']}</td>
                <td>" . htmlspecialchars($row['tipo_asignacion']) . "</td>
                <td>$activo</td>
                <td>
                    <a href='editar_asignacion.php?id={$row['idAsignacion']}'>Editar</a> |
                    ";
        if ($row['activo']) {
            echo "<a href='eliminar_asignacion.php?id={$row['idAsignacion']}' onclick=\"return confirm('¿Deseas desactivar esta asignación?');\">Desactivar</a>";
        } else {
            echo "<a href='reactivar_asignacion.php?id={$row['idAsignacion']}' onclick=\"return confirm('¿Deseas reactivar esta asignación?');\">Reactivar</a>";
        }
        echo "</td></tr>";
    }
    $stmt->close();
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>
