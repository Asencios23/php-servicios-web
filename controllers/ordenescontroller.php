<?php

require_once __DIR__ . "/../models/ordenesmodel.php";

class OrdenesController
{
 public static function getOrdenes()
    {

        $respuesta = OrdenesModel::getOrdenes();

        echo json_encode($respuesta);

    }


  public static function postOrden()
    {

        $datos = json_decode(file_get_contents("php://input"), true);

        $respuesta = OrdenesModel::postOrden($datos);

        echo json_encode($respuesta);
    }

}

