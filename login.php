<?php
session_start();
require_once "conexion.php";

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, password, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hash, $rol);
        $stmt->fetch();

        if (hash('sha256', $password) === $hash) {
            // Login correcto
            $_SESSION['idUsuario'] = $id;
            $_SESSION['usuario'] = $usuario;
            $_SESSION['rol'] = $rol;

            header("Location: index.php");
            exit;
        } else {
            $msg = "Contraseña incorrecta.";
        }
    } else {
        $msg = "Usuario no encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body {
    background: #1e1e1e;
    color: white;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    background: #2b2b2b;
    padding: 25px;
    width: 320px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(255,255,255,0.1);
}
input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    background: #3a3a3a;
    border: none;
    border-radius: 8px;
    color: white;
}
button {
    width: 100%;
    padding: 12px;
    background: #f1c40f;
    border: none;
    border-radius: 8px;
    color: black;
    font-weight: bold;
    cursor: pointer;
}
button:hover {
    background: #f7d44a;
}
.msg {
    margin-top: 10px;
    color: #ff7675;
    text-align: center;
}
</style>
</head>
<body>

<form method="POST">
    <h2>Iniciar Sesión</h2>
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>

    <button type="submit">Entrar</button>

    <?php if($msg): ?>
        <div class="msg"><?= $msg ?></div>
    <?php endif; ?>
</form>

</body>
</html>

