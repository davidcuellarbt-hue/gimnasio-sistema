<?php
session_start();
require_once "../conexion.php"; 
require_once "../check_auth.php";
require_once "../check_admin.php";

// Incluye el header que ya tiene el CSS
include('../header.php');

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $rol = $_POST['rol'];

    // Encriptar con SHA256 (igual que login)
    $password_hash = hash('sha256', $password);

    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $usuario, $password_hash, $rol);

    if ($stmt->execute()) {
        $mensaje = "Usuario registrado correctamente.";
    } else {
        $mensaje = "Error: ese usuario ya existe o hubo un problema.";
    }
}
?>

<h2>Registrar Usuario</h2>

<form method="POST" class="form-card">
    <label>Usuario:</label>
    <input type="text" name="usuario" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <label>Rol:</label>
    <select name="rol" required>
        <option value="admin">Administrador</option>
        <option value="recepcionista">Recepcionista</option>
    </select>

    <button type="submit">Registrar</button>

    <?php if ($mensaje): ?>
        <p class="msg"><?= $mensaje ?></p>
    <?php endif; ?>
</form>

<?php include('../footer.php'); ?>


