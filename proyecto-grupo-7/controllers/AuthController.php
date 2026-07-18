<?php

session_start();

require_once __DIR__ . '/../models/Usuario.php';


if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: ../index.php");
    exit();

}


$modelo = new Usuario();


$usuario = $_POST['usuario'];
$password = $_POST['password'];


$datos = $modelo->login(
    $usuario,
    $password
);


if ($datos) {

    $_SESSION['id'] =
        $datos['id'];

    $_SESSION['usuario'] =
        $datos['usuario'];

    $_SESSION['nombre'] =
        $datos['nombre'];


    header(
        "Location: ../views/dashboard.php"
    );

    exit();


} else {

    echo "<script>

    alert('Usuario o contraseña incorrectos');

    window.location='../index.php';

    </script>";

}

?>