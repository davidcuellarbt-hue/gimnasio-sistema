<?php
include('../header.php');
include('../conexion.php');
?>
<h2>Entrenadores Internos</h2>

<table>
    <thead><tr><th>ID Entrenador</th><th>Nombre</th><th>Tipo contrato</th><th>Salario</th><th>Beneficios</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php
    $sql = "SELECT i.idEntrenador, e.nombre, i.tipo_contrato, i.salario, i.beneficios
            FROM Interno i
            JOIN Entrenador e ON i.idEntrenador = e.idEntrenador
            ORDER BY e.nombre";
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idEntrenador']}</td>
                <td>" . htmlspecialchars($row['nombre']) . "</td>
                <td>" . htmlspecialchars($row['tipo_contrato']) . "</td>
                <td>{$row['salario']}</td>
                <td>" . htmlspecialchars($row['beneficios']) . "</td>
                <td>
                    <a href='/entrenadores/editar_entrenador.php?id={$row['idEntrenador']}'>Editar base</a> |
                    <a href='editar_interno.php?id={$row['idEntrenador']}'>Editar interno</a>
                </td>
              </tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>
