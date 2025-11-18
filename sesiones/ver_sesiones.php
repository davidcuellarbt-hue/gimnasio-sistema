<?php
include('../header.php');
include('../conexion.php');
?>
<h2>Sesiones</h2>
<a class="card" href="registrar_sesion.php" style="display:inline-block; margin-bottom:12px;">+ Registrar Sesión</a>

<table>
    <thead><tr><th>ID</th><th>Socio</th><th>Entrenador</th><th>Fecha</th><th>Duración</th><th>Tipo</th><th>Comentarios</th></tr></thead>
    <tbody>
    <?php
    $sql = "SELECT s.idSesion, so.nombre AS socio, e.nombre AS entrenador, s.fecha_sesion, s.duracion, s.tipo_sesion, s.comentarios
            FROM Sesion s
            LEFT JOIN Socio so ON s.idSocio = so.idSocio
            LEFT JOIN Entrenador e ON s.idEntrenador = e.idEntrenador
            ORDER BY s.fecha_sesion DESC";
    $res = $conn->query($sql);
    while ($r = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$r['idSesion']}</td>
                <td>{$r['socio']}</td>
                <td>{$r['entrenador']}</td>
                <td>{$r['fecha_sesion']}</td>
                <td>{$r['duracion']} min</td>
                <td>{$r['tipo_sesion']}</td>
                <td>{$r['comentarios']}</td>
              </tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>
