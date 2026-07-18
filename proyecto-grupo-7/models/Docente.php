<?php

require_once __DIR__ . '/../config/conexion.php';


class Docente
{

    private $conexion;


    public function __construct()
    {

        global $conexion;

        $this->conexion = $conexion;

    }


    // CREATE
    public function registrar(
        $nombre,
        $correo,
        $telefono
    ) {

        $nombre =
            mysqli_real_escape_string(
                $this->conexion,
                $nombre
            );

        $correo =
            mysqli_real_escape_string(
                $this->conexion,
                $correo
            );

        $telefono =
            mysqli_real_escape_string(
                $this->conexion,
                $telefono
            );


        $sql =
            "INSERT INTO docentes
            (nombre, correo, telefono)

            VALUES
            ('$nombre', '$correo', '$telefono')";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }


    // READ
    public function obtenerTodos()
    {

        $sql =
            "SELECT * FROM docentes
             ORDER BY id";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }


    public function obtenerPorId($id)
    {

        $id = intval($id);


        $sql =
            "SELECT * FROM docentes
             WHERE id='$id'";


        $resultado =
            mysqli_query(
                $this->conexion,
                $sql
            );


        return mysqli_fetch_assoc(
            $resultado
        );

    }


    // UPDATE
    public function actualizar(
        $id,
        $nombre,
        $correo,
        $telefono
    ) {

        $id = intval($id);


        $nombre =
            mysqli_real_escape_string(
                $this->conexion,
                $nombre
            );

        $correo =
            mysqli_real_escape_string(
                $this->conexion,
                $correo
            );

        $telefono =
            mysqli_real_escape_string(
                $this->conexion,
                $telefono
            );


        $sql =
            "UPDATE docentes

             SET
             nombre='$nombre',
             correo='$correo',
             telefono='$telefono'

             WHERE id='$id'";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }


    // DELETE
    public function eliminar($id)
    {

        $id = intval($id);


        $sql =
            "DELETE FROM docentes
             WHERE id='$id'";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }

}

?>