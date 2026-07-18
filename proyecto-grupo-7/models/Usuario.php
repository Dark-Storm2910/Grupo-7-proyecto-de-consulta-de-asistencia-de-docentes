<?php

require_once __DIR__ . '/../config/conexion.php';

class Usuario
{

    private $conexion;


    public function __construct()
    {

        global $conexion;

        $this->conexion = $conexion;

    }


    public function login(
        $usuario,
        $password
    ) {

        $usuario =
            mysqli_real_escape_string(
                $this->conexion,
                $usuario
            );

        $password =
            mysqli_real_escape_string(
                $this->conexion,
                $password
            );


        $sql =
            "SELECT * FROM usuarios
             WHERE usuario='$usuario'
             AND password='$password'";


        $resultado =
            mysqli_query(
                $this->conexion,
                $sql
            );


        if (
            $resultado &&
            mysqli_num_rows($resultado) > 0
        ) {

            return mysqli_fetch_assoc(
                $resultado
            );

        }


        return false;

    }

}

?>