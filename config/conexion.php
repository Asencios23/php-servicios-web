<?php

class Conexion
{
    public static function conectar()
    {
        try {

            $link = new PDO(
                "mysql:host=localhost;dbname=carwhasdb;charset=utf8",
                "root",
                ""
            );

            $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $link;

        } catch (PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }
}

?>