<?php

session_start();

if (isset($_SESSION['usuario'])) {

    header("Location: views/dashboard.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Inicio - Control de Asistencia</title>

    <link rel="stylesheet"
          href="public/css/style.css">

</head>

<body>

<header>

    <h1>
        CONTROL DE ASISTENCIA DE DOCENTES
    </h1>

</header>


<nav>

    <ul>

        <li>
            <a href="index.php">
                Inicio
            </a>
        </li>

    </ul>

</nav>


<section class="contenedor">

    <h2>Inicio de Sesión</h2>

    <p>
        Ingrese sus credenciales para acceder al sistema.
    </p>


    <form
        action="controllers/AuthController.php"
        method="POST">

        <label>Usuario</label>

        <input
            type="text"
            name="usuario"
            placeholder="Ingrese su usuario"
            required>


        <br><br>


        <label>Contraseña</label>

        <input
            type="password"
            name="password"
            placeholder="Ingrese su contraseña"
            required>


        <br><br>


        <button
            type="submit"
            class="btn">

            Ingresar

        </button>

    </form>

</section>


<footer>

    <p>
        Proyecto Segundo Parcial - Grupo 7
    </p>

</footer>

</body>

</html>