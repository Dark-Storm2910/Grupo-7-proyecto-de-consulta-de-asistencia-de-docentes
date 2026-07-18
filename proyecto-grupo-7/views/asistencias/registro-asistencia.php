<?php

session_start();


if (!isset($_SESSION['usuario'])) {

    header(
        "Location: ../../index.php"
    );

    exit();

}


require_once '../../models/Docente.php';

require_once '../../models/Asistencia.php';


$modeloDocente =
    new Docente();


$modeloAsistencia =
    new Asistencia();


$docentes =
    $modeloDocente->obtenerTodos();


$lista =
    $modeloAsistencia->obtenerTodas();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Registro de Asistencia
</title>

<link
rel="stylesheet"
href="../../public/css/style.css">

</head>


<body>


<header>

<h1>
Registro de Asistencia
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
Docentes
</a>
</li>

<li>
<a href="consulta-asistencia.php">
Consultas
</a>
</li>

<li>
<a href="reportes.php">
Reportes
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
Registrar Asistencia
</h2>


<form
action="../../controllers/AsistenciaController.php?accion=registrar"
method="POST">


<label>Docente</label>


<select
name="docente"
required>


<option value="">

Seleccione un docente

</option>


<?php

while (
    $fila =
    mysqli_fetch_assoc(
        $docentes
    )
) {

?>


<option
value="<?php echo $fila['nombre']; ?>">

<?php echo $fila['nombre']; ?>

</option>


<?php

}

?>


</select>


<br><br>


<label>
Hora de Entrada
</label>


<input
type="time"
name="hora"
required>


<br><br>


<label>
Ubicación GPS
</label>


<input
type="text"
name="ubicacion"
placeholder="Ejemplo: Facultad de Ingeniería"
required>


<br><br>


<button type="submit">

Registrar Asistencia

</button>


</form>


<br><br>


<h3>
Últimos registros
</h3>


<table
border="1"
width="100%"
cellpadding="8">


<tr>

<th>ID</th>

<th>Docente</th>

<th>Hora</th>

<th>Ubicación</th>

<th>Fecha</th>

</tr>


<?php

while (
    $fila =
    mysqli_fetch_assoc(
        $lista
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
<?php echo $fila['hora_entrada']; ?>
</td>

<td>
<?php echo $fila['ubicacion']; ?>
</td>

<td>
<?php echo $fila['fecha']; ?>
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