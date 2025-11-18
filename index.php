<?php include('header.php'); ?>
<?php include('conexion.php'); ?>

<h1 class="title"> Bienvenido al Panel del Gimnasio</h1>

<section class="cards">
    <a class="card" href="/socios/ver_socios.php">
        <h3> Socios</h3>
        <p>Gestión completa de socios</p>
    </a>

    <a class="card" href="/membresias/ver_membresias.php">
        <h3> Membresías</h3>
        <p>Crear y listar membresías</p>
    </a>

    <a class="card" href="/entrenadores/ver_entrenadores.php">
        <h3> Entrenadores</h3>
        <p>Internos y externos</p>
    </a>

    <a class="card" href="/asignaciones/asignaciones.php">
        <h3> Asignaciones</h3>
        <p>Asignar entrenadores a socios</p>
    </a>

    <a class="card" href="/sesiones/ver_sesiones.php">
        <h3> Sesiones</h3>
        <p>Registrar y administrar sesiones</p>
    </a>

    <a class="card" href="/pagos/ver_pagos.php">
        <h3> Pagos</h3>
        <p>Historial y registro de pagos</p>
    </a>
</section>

<?php include('footer.php'); ?>

