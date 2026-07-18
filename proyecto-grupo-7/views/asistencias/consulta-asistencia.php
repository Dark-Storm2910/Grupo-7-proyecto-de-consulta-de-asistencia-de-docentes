<?php

session_start();

// Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION['usuario'])) {

    header("Location: ../../index.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Consulta de Asistencia</title>

    <link rel="stylesheet"
          href="../../public/css/style.css">

</head>

<body>


<header>

    <h1>Consulta de Asistencia</h1>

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

    <h2>Buscar Asistencia</h2>


    <label>Buscar Docente</label>


    <input
        type="text"
        id="docente"
        placeholder="Ingrese el nombre del docente">


    <button
        type="button"
        onclick="buscarAsistencia()">

        Buscar

    </button>


    <br><br>


    <table
        border="1"
        width="100%"
        cellpadding="10">


        <thead>

            <tr>

                <th>ID</th>

                <th>Docente</th>

                <th>Fecha</th>

                <th>Hora de Entrada</th>

                <th>Ubicación</th>

            </tr>

        </thead>


        <tbody id="tabla-asistencia">

            <tr>

                <td colspan="5">

                    Presione buscar para cargar los registros.

                </td>

            </tr>

        </tbody>


    </table>


</section>


<footer>

    <p>
        Sistema de Control de Asistencia de Docentes
    </p>

</footer>


<script>

function buscarAsistencia() {

    // Obtener el texto ingresado
    let docente =
        document.getElementById("docente").value;


    // Enviar petición AJAX al controlador MVC
    fetch(
        "../../controllers/AsistenciaController.php?accion=buscar",
        {

            method: "POST",

            headers: {

                "Content-Type":
                "application/json"

            },

            body: JSON.stringify({

                docente: docente

            })

        }
    )

    .then(respuesta => {

        if (!respuesta.ok) {

            throw new Error(
                "Error en la respuesta del servidor"
            );

        }

        return respuesta.json();

    })

    .then(datos => {

        let tabla =
            document.getElementById(
                "tabla-asistencia"
            );


        // Limpiar tabla
        tabla.innerHTML = "";


        // Si no hay registros
        if (datos.length === 0) {

            tabla.innerHTML = `

                <tr>

                    <td colspan="5">

                        No existen registros.

                    </td>

                </tr>

            `;

            return;

        }


        // Mostrar registros
        datos.forEach(fila => {

            tabla.innerHTML += `

                <tr>

                    <td>
                        ${fila.id}
                    </td>

                    <td>
                        ${fila.docente}
                    </td>

                    <td>
                        ${fila.fecha}
                    </td>

                    <td>
                        ${fila.hora_entrada}
                    </td>

                    <td>
                        ${fila.ubicacion}
                    </td>

                </tr>

            `;

        });

    })

    .catch(error => {

        console.error(
            "Error:",
            error
        );

        alert(
            "Error al consultar la asistencia"
        );

    });

}

</script>


</body>

</html>
