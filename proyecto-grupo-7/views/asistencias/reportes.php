<?php

session_start();


if (!isset($_SESSION['usuario'])) {

    header(
        "Location: ../../index.php"
    );

    exit();

}


require_once '../../models/Asistencia.php';


$modelo =
    new Asistencia();


$resultado =
    $modelo->obtenerReporte();


$historial =
    $modelo->obtenerTodas();


$contador = 1;

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Reportes
</title>

<link
rel="stylesheet"
href="../../public/css/style.css">

</head>


<body>


<header>

<h1>
Reportes del Sistema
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
<a href="../docentes/registro-docente.php">
Registrar Docente
</a>
</li>

<li>
<a href="registro-asistencia.php">
Registrar Asistencia
</a>
</li>

<li>
<a href="consulta-asistencia.php">
Consultar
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
Reporte General de Asistencias
</h2>


<table
border="1"
width="100%"
cellpadding="10">


<tr>

<th>ID</th>

<th>Docente</th>

<th>Total de Asistencias</th>

</tr>


<?php

while (
    $fila =
    mysqli_fetch_assoc(
        $resultado
    )
) {

?>


<tr>

<td>
<?php echo $contador++; ?>
</td>

<td>
<?php echo $fila['docente']; ?>
</td>

<td>
<?php echo $fila['total']; ?>
</td>

</tr>


<?php

}

?>


</table>


<br><br>


<h2>
Historial Completo
</h2>


<table
border="1"
width="100%"
cellpadding="8">


<tr>

<th>ID</th>

<th>Docente</th>

<th>Fecha</th>

<th>Hora</th>

<th>Ubicación</th>

</tr>


<?php

while (
    $fila =
    mysqli_fetch_assoc(
        $historial
    )
) {

?>


<tr>

<td>
<?php echo $fila['id']; ?>
</td>

<td>
<?php echo $fila['docente']; ?>
</td>

<td>
<?php echo $fila['fecha']; ?>
</td>

<td>
<?php echo $fila['hora_entrada']; ?>
</td>

<td>
<?php echo $fila['ubicacion']; ?>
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