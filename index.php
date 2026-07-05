<?php

$url = $_GET["url"] ?? "";

$url = explode("/", $url);

switch ($url[0]) {

    case "":

        echo json_encode([
            "status" => true,
            "mensaje" => "API CarWash funcionando correctamente"
        ]);

    break;

    case "servicios":

            require_once __DIR__ . "/routes/servicios.php";

        break;

    case "clientes":

            require_once __DIR__ . "/routes/clientes.php";

        break;

    default:

        echo json_encode([
            "status" => false,
            "mensaje" => "Ruta no encontrada"
        ]);

}

?>