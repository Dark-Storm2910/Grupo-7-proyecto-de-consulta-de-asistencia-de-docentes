<?php

session_start();

if (!isset($_SESSION['usuario'])) {

    header("Location: ../index.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet"
          href="../public/css/style.css">

</head>

<body>


<header>

    <h1>Dashboard Principal</h1>

</header>


<nav>

    <ul>

        <li>
            <a href="docentes/registro-docente.php">
                Registrar
            </a>
        </li>

        <li>
            <a href="asistencias/registro-asistencia.php">
                Asistencia
            </a>
        </li>

        <li>
            <a href="asistencias/consulta-asistencia.php">
                Consultas
            </a>
        </li>

        <li>
            <a href="asistencias/reportes.php">
                Reportes
            </a>
        </li>

        <li>
            <a href="docentes/editar-docente.php">
                Editar
            </a>
        </li>

        <li>
            <a href="docentes/eliminar-registros.php">
                Eliminar
            </a>
        </li>

        <li>
            <a href="../logout.php">
                Cerrar Sesión
            </a>
        </li>

    </ul>

</nav>


<section class="contenedor">

    <h2>

        Bienvenido,

        <?php
        echo $_SESSION['nombre'];
        ?>

    </h2>


    <p>

        Ha iniciado sesión correctamente en el
        Sistema de Control de Asistencia de Docentes.

    </p>


    <br>


    <table
        border="1"
        width="100%"
        cellpadding="10">

        <tr>

            <th>Usuario</th>

            <td>
                <?php
                echo $_SESSION['usuario'];
                ?>
            </td>

        </tr>


        <tr>

            <th>Nombre</th>

            <td>
                <?php
                echo $_SESSION['nombre'];
                ?>
            </td>

        </tr>


        <tr>

            <th>Estado</th>

            <td>
                Sesión Activa
            </td>

        </tr>

    </table>


    <br>


    <a
        href="../logout.php"
        class="btn">

        Cerrar Sesión

    </a>


</section>


<footer>

    <p>
        Proyecto Segundo Parcial - Grupo 7
    </p>

</footer>


</body>

</html>