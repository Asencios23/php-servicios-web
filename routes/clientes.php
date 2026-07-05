<?php

require_once __DIR__ . "/../controllers/clientescontroller.php";

$metodo = $_SERVER["REQUEST_METHOD"];

$id = $url[1] ?? null;

switch($metodo)
{

    case "GET":

        if(!empty($id)){

            ClientesController::getCliente($id);

        }else{

            ClientesController::getClientes();

        }

        break;

    case "POST":

            ClientesController::postCliente();

        break;

    break;

    case "PUT":

            ClientesController::putCliente();

        break;

    case "DELETE":

            ClientesController::deleteCliente($id);

        break;
}

?>