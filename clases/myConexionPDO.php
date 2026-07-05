<?php

class mod_db
{
    private $conexion;

    public function __construct()
    {
        $host = "localhost";
        $bd = "parcial_itech";
        $usuario = "root";
        $password = "";

        try {

            $this->conexion = new PDO(
                "mysql:host=$host;dbname=$bd;charset=utf8",
                $usuario,
                $password
            );

            $this->conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }

    public function getConexion()
    {
        return $this->conexion;
    }

}