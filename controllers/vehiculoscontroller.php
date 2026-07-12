<?php

require_once __DIR__ . "/../models/vehiculosmodel.php";

class VehiculosController
{


    public static function getVehiculos()
    {
        $respuesta = VehiculosModel::getVehiculos();

        echo json_encode($respuesta);
    }

     public static function getVehiculo($id)
    {

        $respuesta = VehiculosModel::getVehiculo($id);

        echo json_encode($respuesta);

    }

    public static function postVehiculo()
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        $respuesta = VehiculosModel::postVehiculo($datos);

        echo json_encode($respuesta);
    }

    public static function putVehiculo()
    {
        
        $datos = json_decode(file_get_contents("php://input"), true);

        $respuesta = VehiculosModel::putVehiculo($datos);

        echo json_encode($respuesta);
    }

} 





?>