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


$lista =
    $modelo->obtenerTodos();


$docente = null;


if (isset($_GET['id'])) {

    $docente =
        $modelo->obtenerPorId(
            $_GET['id']
        );

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<title>
    Editar Docente
</title>

<link
    rel="stylesheet"
    href="../../public/css/style.css">

</head>


<body>


<header>

<h1>
    Editar Docente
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
Seleccione un docente
</h2>


<table
border="1"
width="100%"
cellpadding="8">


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
        $lista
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
href="editar-docente.php?id=<?php echo $fila['id']; ?>">

Editar

</a>

</td>

</tr>


<?php

}

?>


</table>


<br><br>


<?php

if ($docente) {

?>


<h2>
Actualizar Información
</h2>


<form
action="../../controllers/DocenteController.php?accion=actualizar"
method="POST">


<input
type="hidden"
name="id"
value="<?php echo $docente['id']; ?>">


<label>Nombre</label>

<input
type="text"
name="nombre"
value="<?php echo $docente['nombre']; ?>"
required>


<label>Correo</label>

<input
type="email"
name="correo"
value="<?php echo $docente['correo']; ?>"
required>


<label>Teléfono</label>

<input
type="text"
name="telefono"
value="<?php echo $docente['telefono']; ?>"
required>


<br><br>


<button type="submit">

Actualizar Docente

</button>


</form>


<?php

}

?>


</section>


<footer>

<p>
Sistema de Control de Asistencia de Docentes
</p>

</footer>


</body>

</html>