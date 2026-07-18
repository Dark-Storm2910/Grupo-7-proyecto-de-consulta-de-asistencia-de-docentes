<?php

session_start();

require_once __DIR__ . '/../models/Docente.php';


if (!isset($_SESSION['usuario'])) {

    header(
        "Location: ../index.php"
    );

    exit();

}


$modelo =
    new Docente();


$accion =
    $_GET['accion'] ?? '';



/* =========================
   REGISTRAR DOCENTE
========================= */

if ($accion == 'registrar') {

    if (
        $_SERVER['REQUEST_METHOD'] == 'POST'
    ) {

        $resultado =
            $modelo->registrar(

                $_POST['nombre'],

                $_POST['correo'],

                $_POST['telefono']

            );


        if ($resultado) {

            echo "<script>

            alert(
                'Docente registrado correctamente'
            );

            window.location=
            '../views/docentes/registro-docente.php';

            </script>";

        } else {

            echo "<script>

            alert(
                'Error al registrar el docente'
            );

            window.location=
            '../views/docentes/registro-docente.php';

            </script>";

        }

    }

}



/* =========================
   ACTUALIZAR DOCENTE
========================= */

if ($accion == 'actualizar') {

    if (
        $_SERVER['REQUEST_METHOD'] == 'POST'
    ) {

        $resultado =
            $modelo->actualizar(

                $_POST['id'],

                $_POST['nombre'],

                $_POST['correo'],

                $_POST['telefono']

            );


        if ($resultado) {

            echo "<script>

            alert(
                'Docente actualizado correctamente'
            );

            window.location=
            '../views/docentes/editar-docente.php';

            </script>";

        } else {

            echo "<script>

            alert(
                'Error al actualizar el docente'
            );

            window.location=
            '../views/docentes/editar-docente.php';

            </script>";

        }

    }

}



/* =========================
   ELIMINAR DOCENTE
========================= */

if ($accion == 'eliminar') {

    if (isset($_GET['id'])) {

        $resultado =
            $modelo->eliminar(
                $_GET['id']
            );


        if ($resultado) {

            echo "<script>

            alert(
                'Docente eliminado correctamente'
            );

            window.location=
            '../views/docentes/eliminar-registros.php';

            </script>";

        } else {

            echo "<script>

            alert(
                'Error al eliminar el docente'
            );

            window.location=
            '../views/docentes/eliminar-registros.php';

            </script>";

        }

    }

}

?>