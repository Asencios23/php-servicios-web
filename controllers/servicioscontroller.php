<?php

require_once __DIR__ . "/../models/serviciosmodel.php";

class ServiciosController
{
    public static function getServicios()
    {
        $respuesta = ServiciosModel::getServicios();

        echo json_encode($respuesta);
    }



    public static function getServicio($id)
    {
        $respuesta = ServiciosModel::getServicio($id);

        echo json_encode($respuesta);
    }
}

?>