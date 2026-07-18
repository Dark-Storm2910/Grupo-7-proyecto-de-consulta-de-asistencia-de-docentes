<?php

require_once __DIR__ . '/../config/conexion.php';


class Asistencia
{

    private $conexion;


    public function __construct()
    {

        global $conexion;

        $this->conexion = $conexion;

    }


    public function registrar(
        $docente,
        $hora,
        $ubicacion
    ) {

        $docente =
            mysqli_real_escape_string(
                $this->conexion,
                $docente
            );

        $hora =
            mysqli_real_escape_string(
                $this->conexion,
                $hora
            );

        $ubicacion =
            mysqli_real_escape_string(
                $this->conexion,
                $ubicacion
            );


        $fecha =
            date("Y-m-d");


        $sql =
            "INSERT INTO asistencia
            (
                docente,
                hora_entrada,
                ubicacion,
                fecha
            )

            VALUES
            (
                '$docente',
                '$hora',
                '$ubicacion',
                '$fecha'
            )";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }


    public function obtenerTodas()
    {

        $sql =
            "SELECT * FROM asistencia
             ORDER BY id DESC";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }


    public function buscar($docente)
    {

        $docente =
            mysqli_real_escape_string(
                $this->conexion,
                $docente
            );


        if ($docente == "") {

            $sql =
                "SELECT * FROM asistencia
                 ORDER BY fecha DESC";

        } else {

            $sql =
                "SELECT * FROM asistencia

                 WHERE docente
                 LIKE '%$docente%'

                 ORDER BY fecha DESC";

        }


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }


    public function obtenerReporte()
    {

        $sql =
            "SELECT
                docente,
                COUNT(*) AS total

             FROM asistencia

             GROUP BY docente

             ORDER BY docente";


        return mysqli_query(
            $this->conexion,
            $sql
        );

    }

}

?>