<?php

require_once __DIR__ . "/../controllers/servicioscontroller.php";

$id = $url[1] ?? null;

if (!empty($id)) 
    {

        ServiciosController::getServicio($id);

    } else {

        ServiciosController::getServicios();

    }

?>