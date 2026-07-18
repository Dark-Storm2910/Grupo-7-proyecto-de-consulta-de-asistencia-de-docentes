<?php

session_start();

require_once __DIR__ . '/../models/Asistencia.php';


if (!isset($_SESSION['usuario'])) {

    header(
        "Location: ../index.php"
    );

    exit();

}


$modelo =
    new Asistencia();


$accion =
    $_GET['accion'] ?? '';



/* =========================
   REGISTRAR ASISTENCIA
========================= */

if ($accion == 'registrar') {

    if (
        $_SERVER['REQUEST_METHOD'] == 'POST'
    ) {

        $resultado =
            $modelo->registrar(

                $_POST['docente'],

                $_POST['hora'],

                $_POST['ubicacion']

            );


        if ($resultado) {

            echo "<script>

            alert(
                'Asistencia registrada correctamente'
            );

            window.location=
            '../views/asistencias/registro-asistencia.php';

            </script>";

        } else {

            echo "<script>

            alert(
                'Error al registrar la asistencia'
            );

            window.location=
            '../views/asistencias/registro-asistencia.php';

            </script>";

        }

    }

}



/* =========================
   BUSCAR ASISTENCIA
========================= */

if ($accion == 'buscar') {

    header(
        "Content-Type: application/json"
    );


    $datos =
        json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );


    $buscar =
        $datos['docente'] ?? '';


    $resultado =
        $modelo->buscar(
            $buscar
        );


    $asistencias = [];


    while (
        $fila =
        mysqli_fetch_assoc(
            $resultado
        )
    ) {

        $asistencias[] =
            $fila;

    }


    echo json_encode(
        $asistencias
    );

    exit();

}

?>