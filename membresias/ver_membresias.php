<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');

?>
<h2>Membresías</h2>
<a class="card" href="registrar_membresia.php" style="display:inline-block; margin-bottom:12px;">+ Nueva Membresía</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Socio</th>
            <th>Tipo</th>
            <th>Costo</th>
            <th>Fecha Inicio</th>
            <th>Fecha Fin</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // unión con la tabla Socio para mostrar el nombre del socio
    $sql = "SELECT m.idMembresia, m.tipo, m.costo, m.fecha_inicio, m.fecha_fin,
                   s.nombre AS socio
            FROM Membresia m
            LEFT JOIN Socio s ON m.idSocio = s.idSocio
            ORDER BY m.idMembresia DESC";

    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['idMembresia']}</td>
                    <td>" . htmlspecialchars($row['socio'] ?: 'Sin asignar') . "</td>
                    <td>{$row['tipo']}</td>
                    <td>{$row['costo']}</td>
                    <td>{$row['fecha_inicio']}</td>
                    <td>{$row['fecha_fin']}</td>
                    <td>
                        <a href='editar_membresia.php?id={$row['idMembresia']}'>Editar</a> |
                        <a href='eliminar_membresia.php?id={$row['idMembresia']}' onclick=\"return confirm('¿Eliminar esta membresía?');\">Eliminar</a>

                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No hay membresías registradas.</td></tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>

