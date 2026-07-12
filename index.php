<?php

$url = $_GET["url"] ?? "";

$url = explode("/", $url);

switch ($url[0]) {



    case "login":

            require_once __DIR__ . "/routes/login.php";

        break;

    case "servicios":

            require_once __DIR__ . "/routes/servicios.php";

        break;

    case "clientes":

            require_once __DIR__ . "/routes/clientes.php";

        break;


    case "vehiculos":

            require_once __DIR__ . "/routes/vehiculos.php";
            
        break;

    case "ordenes":

            require_once __DIR__ . "/routes/ordenes.php";   

        break;


    default:

        echo json_encode([
            "status" => false,
            "mensaje" => "Ruta no encontrada"
        ]);

}

?>