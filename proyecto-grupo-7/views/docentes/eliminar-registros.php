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
Eliminar Registros
</title>

<link
rel="stylesheet"
href="../../public/css/style.css">

</head>


<body>


<header>

<h1>
Eliminar Registros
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
<a href="registro-docente.php">
Registrar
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
<a href="../../logout.php">
Cerrar Sesión
</a>
</li>

</ul>

</nav>


<section class="contenedor">


<h2>
Eliminar Docentes
</h2>


<table
border="1"
width="100%"
cellpadding="10">


<tr>

<th>ID</th>

<th>Nombre</th>

<th>Correo</th>

<th>Teléfono</th>

<th>Acción</th>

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

<td>


<a
href="../../controllers/DocenteController.php?accion=eliminar&id=<?php echo $fila['id']; ?>"
onclick="return confirm('¿Está seguro de eliminar este docente?')">


<button type="button">

Eliminar

</button>


</a>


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