<?php

require_once __DIR__ . "/../controllers/vehiculoscontroller.php";

$metodo = $_SERVER["REQUEST_METHOD"];

$id = $url[1] ?? null;

switch($metodo)
{

        case "GET":

        if(!empty($id)){

            VehiculosController::getVehiculo($id);

        }else{

            VehiculosController::getVehiculos();

        }

            break;

        case "POST":

            VehiculosController::postVehiculo();

            break;

        case "PUT":

            VehiculosController::putVehiculo($id);

            break;

}


?>