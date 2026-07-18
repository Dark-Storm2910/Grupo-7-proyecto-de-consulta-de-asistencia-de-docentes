<?php

session_start();


if (!isset($_SESSION['usuario'])) {

    header(
        "Location: ../../index.php"
    );

    exit();

}


require_once '../../models/Docente.php';


$modelo =
    new Docente();


$consulta =
    $modelo->obtenerTodos();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Registro de Docentes
    </title>

    <link
        rel="stylesheet"
        href="../../public/css/style.css">

</head>


<body>


<header>

    <h1>
        Registro de Docentes
    </h1>

</header>


<nav>

<ul>

    <li>
        <a href="../dashboard.php">
            Dashboard
        </a>
    </li>

    <li>
        <a href="../asistencias/registro-asistencia.php">
            Asistencia
        </a>
    </li>

    <li>
        <a href="../asistencias/consulta-asistencia.php">
            Consultas
        </a>
    </li>

    <li>
        <a href="../asistencias/reportes.php">
            Reportes
        </a>
    </li>

    <li>
        <a href="editar-docente.php">
            Editar
        </a>
    </li>

    <li>
        <a href="eliminar-registros.php">
            Eliminar
        </a>
    </li>

    <li>
        <a href="../../logout.php">
            Cerrar Sesión
        </a>
    </li>

</ul>

</nav>


<section class="contenedor">


<h2>
    Registrar Nuevo Docente
</h2>


<form
    action="../../controllers/DocenteController.php?accion=registrar"
    method="POST">


<label>Nombre</label>

<input
    type="text"
    name="nombre"
    placeholder="Ingrese nombre"
    required>


<label>Correo</label>

<input
    type="email"
    name="correo"
    placeholder="Ingrese correo"
    required>


<label>Teléfono</label>

<input
    type="text"
    name="telefono"
    placeholder="Ingrese teléfono"
    required>


<br><br>


<button type="submit">

    Guardar

</button>


</form>


<br>


<h3>
    Docentes Registrados
</h3>


<table
    border="1"
    width="100%"
    cellpadding="10">


<tr>

    <th>ID</th>

    <th>Nombre</th>

    <th>Correo</th>

    <th>Teléfono</th>

</tr>


<?php

while (
    $fila =
    mysqli_fetch_assoc(
        $consulta
    )
) {

?>


<tr>

<td>
    <?php echo $fila['id']; ?>
</td>

<td>
    <?php echo $fila['nombre']; ?>
</td>

<td>
    <?php echo $fila['correo']; ?>
</td>

<td>
    <?php echo $fila['telefono']; ?>
</td>

</tr>


<?php

}

?>


</table>


</section>


<footer>

<p>
    Sistema de Control de Asistencia de Docentes
</p>

</footer>


</body>

</html>