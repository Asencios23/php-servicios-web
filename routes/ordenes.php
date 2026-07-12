<?php

require_once __DIR__ . "/../controllers/ordenescontroller.php";

$metodo = $_SERVER["REQUEST_METHOD"];

$id = $url[1] ?? null;

switch($metodo)
{

    case "GET":

            OrdenesController::getOrdenes();

        break;

    case "POST":

            OrdenesController::postOrden();

        break;





}