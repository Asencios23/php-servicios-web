<?php

require_once __DIR__ . "/../config/conexion.php";

class ServiciosModel
{
    public static function getServicios()
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM servicios"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   public static function getServicio($id)
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM servicios WHERE id_servicio = :id"
        );

        $stmt->bindParam(":id", $id, PDO::PARAM_STR);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>