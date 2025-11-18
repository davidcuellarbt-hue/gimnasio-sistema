<?php
include('../header.php');
include('../conexion.php');

?>
<h2>Entrenadores Externos</h2>

<table>
    <thead><tr><th>ID Entrenador</th><th>Nombre</th><th>Empresa</th><th>Tarifa/hora</th><th>Disponibilidad</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php
    $sql = "SELECT x.idEntrenador, e.nombre, x.empresa, x.tarifa_hora, x.disponibilidad
            FROM Externo x
            JOIN Entrenador e ON x.idEntrenador = e.idEntrenador
            ORDER BY e.nombre";
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idEntrenador']}</td>
                <td>" . htmlspecialchars($row['nombre']) . "</td>
                <td>" . htmlspecialchars($row['empresa']) . "</td>
                <td>{$row['tarifa_hora']}</td>
                <td>" . htmlspecialchars($row['disponibilidad']) . "</td>
                <td>
                    <a href='/entrenadores/editar_entrenador.php?id={$row['idEntrenador']}'>Editar base</a> |
                    <a href='editar_externo.php?id={$row['idEntrenador']}'>Editar externo</a>
                </td>
              </tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>

