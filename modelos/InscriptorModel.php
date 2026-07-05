<?php

require_once("../clases/myConexionPDO.php");

class InscriptorModel
{
    private $conexion;

    public function __construct()
    {
        $db = new mod_db();
        $this->conexion = $db->getConexion();
    }

    public function guardarInscriptor(
        $identidad,
        $nombre,
        $apellido,
        $edad,
        $sexo,
        $pais,
        $nacionalidad,
        $correo,
        $celular,
        $observaciones,
        $fecha,
        $firma
    )
    {
        try {

            $sql = "INSERT INTO inscriptores
            (
                identidad,
                nombre,
                apellido,
                edad,
                sexo,
                pais_residencia_id,
                nacionalidad_id,
                correo,
                celular,
                observaciones,
                fecha_formulario,
                firma
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                $identidad,
                $nombre,
                $apellido,
                $edad,
                $sexo,
                $pais,
                $nacionalidad,
                $correo,
                $celular,
                $observaciones,
                $fecha,
                $firma
            ]);

            return $this->conexion->lastInsertId();

        } catch (PDOException $e) {

            die("Error al guardar: " . $e->getMessage());

        }
    }

    public function guardarTemas($idInscriptor, $temas)
    {
        $sql = "INSERT INTO inscriptor_temas
                (inscriptor_id, area_interes_id)
                VALUES (?, ?)";

        $stmt = $this->conexion->prepare($sql);

        foreach ($temas as $tema) {

            $stmt->execute([
                $idInscriptor,
                $tema
            ]);

        }
    }

    public function obtenerTodos()
    {
        $sql = "SELECT
                    i.*,
                    p.nombre AS pais,
                    n.nombre AS nacionalidad
                FROM inscriptores i
                INNER JOIN paises p
                    ON i.pais_residencia_id = p.id
                INNER JOIN paises n
                    ON i.nacionalidad_id = n.id
                ORDER BY i.id DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}