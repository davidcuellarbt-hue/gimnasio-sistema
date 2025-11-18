<?php
// header.php - se incluye en todas las páginas
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gimnasio - Panel</title>
    <link rel="stylesheet" href="/css/estilo.css">
</head>
<body>
<header class="topbar">
    <div class="brand"> Panel del Sistema del Gimnasio</div>
    <nav class="nav">

        <a href="/index.php">Inicio</a>
        <a href="/socios/ver_socios.php">Socios</a>
        <a href="/membresias/ver_membresias.php">Membresías</a>
        <a href="/entrenadores/ver_entrenadores.php">Entrenadores</a>
        <a href="/asignaciones/asignaciones.php">Asignaciones</a>
        <a href="/sesiones/ver_sesiones.php">Sesiones</a>
        <a href="/pagos/ver_pagos.php">Pagos</a>

        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <a href="/usuarios/usuario_nuevo.php">Registrar usuario</a>
           
        <?php endif; ?>

        <a href="/logout.php" style="color:#ff7777;">Cerrar sesión</a>

    </nav>
</header>

<main class="container">


