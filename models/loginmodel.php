<?php

require_once __DIR__ . "/../config/conexion.php";

class LoginModel
{

    public static function login($datos)
    {

        $stmt = Conexion::conectar()->prepare(

            "SELECT *
             FROM administrador
             WHERE usuario = :usuario"

        );

        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);

        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$usuario){

            return array(

                "status" => false,
                "message" => "Usuario no encontrado"

            );

        }

        if(hash("sha256",$datos["password"]) == $usuario["password_hash"]){

            return array(

                "status" => true,
                "message" => "Login correcto"

            );

        }

        return array(

            "status" => false,
            "message" => "Contraseña incorrecta"

        );

    }

}

?>