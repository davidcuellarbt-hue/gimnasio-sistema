<?php
<?php
require_once "../check_auth.php";
require_once "../check_admin.php";
require_once "../conexion.php";

$msg = "";


$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $rol = $_POST['rol'];

    // Validación básica
    if ($usuario === "" || $password === "") {
        $msg = "Todos los campos son obligatorios.";
    } else {

        // Encriptar contraseña
        $hash = hash("sha256", $password);

        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $usuario, $hash, $rol);

        if ($stmt->execute()) {
            $msg = "Usuario registrado correctamente.";
        } else {
            $msg = "Error: ese usuario ya existe.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Usuario</title>

<style>
body {
    background: #1e1e1e;
    font-family: Arial;
    color: white;
    display: flex;
    justify-content: center;
    padding-top: 40px;
}

form {
    background: #2b2b2b;
    padding: 25px;
    width: 340px;
    border-radius: 14px;
    box-shadow: 0px 0px 14px rgba(255,255,255,0.12);
}

input, select {
    width: 100%;
    padding: 10px;
    background: #3a3a3a;
    border: none;
    border-radius: 8px;
    margin-bottom: 12px;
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
    background: #f7d24a;
}

.msg {
    text-align: center;
    margin-top: 10px;
    color: #ff7675;
}

</style>

</head>
<body>

<form method="POST">
    <h2>Registrar Usuario</h2>

    <input type="text" name="usuario" placeholder="Nombre de usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>

    <select name="rol" required>
        <option value="">Selecciona un rol</option>
        <option value="admin">Administrador</option>
        <option value="recepcionista">Recepcionista</option>
    </select>

    <button type="submit">Registrar</button>

    <?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>
</form>

</body>
</html>
