<?php

require_once __DIR__ . "/../models/loginmodel.php";

class LoginController
{

    public static function login()
    {

        $datos = json_decode(file_get_contents("php://input"), true);

        $respuesta = LoginModel::login($datos);

        echo json_encode($respuesta);

    }

}

?>