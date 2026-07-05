<?php

require_once __DIR__ . "/../models/clientesmodel.php";

class ClientesController
{

    public static function getClientes()
    {

        $respuesta = ClientesModel::getClientes();

        echo json_encode($respuesta);

    }

    public static function getCliente($id)
    {

        $respuesta = ClientesModel::getCliente($id);

        echo json_encode($respuesta);

    }


    public static function postCliente()
    {

        $datos = json_decode(file_get_contents("php://input"), true);

        $respuesta = ClientesModel::postCliente($datos);

        echo json_encode($respuesta);
    }


    public static function putCliente()
{

    $datos = json_decode(file_get_contents("php://input"), true);

    $respuesta = ClientesModel::putCliente($datos);

    echo json_encode($respuesta);

}


public static function deleteCliente($dni)
{

    $respuesta = ClientesModel::deleteCliente($dni);

    echo json_encode($respuesta);

}
    
}

?>