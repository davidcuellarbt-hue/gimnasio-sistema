<?php
include('../header.php');
include('../conexion.php');
include ('../check_auth.php');

?>
<h2>Pagos</h2>
<a class="card" href="registrar_pago.php" style="display:inline-block; margin-bottom:12px;">+ Registrar Pago</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Membresía</th>
            <th>Fecha</th>
            <th>Monto</th>
            <th>Método</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $sql = "SELECT p.idPago, p.fecha_pago, p.monto, p.metodo_pago, m.tipo AS membresia
            FROM Pago p
            LEFT JOIN Membresia m ON p.idMembresia = m.idMembresia
            ORDER BY p.fecha_pago DESC";

    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['idPago']}</td>
                    <td>" . htmlspecialchars($row['membresia']) . "</td>
                    <td>{$row['fecha_pago']}</td>
                    <td>\${$row['monto']}</td>
                    <td>" . htmlspecialchars($row['metodo_pago']) . "</td>
                    <td>
                        <a href='editar_pago.php?id={$row['idPago']}'>Editar</a> |
                        <a href='eliminar_pago.php?id={$row['idPago']}' onclick=\"return confirm('¿Eliminar este pago?');\">Eliminar</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No hay pagos registrados aún.</td></tr>";
    }
    ?>
    </tbody>
</table>

<?php include('../footer.php'); ?>

