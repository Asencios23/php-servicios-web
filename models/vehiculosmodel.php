<?php

require_once __DIR__ . "/../config/conexion.php";

class VehiculosModel
{

    public static function getVehiculos()
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT *
            FROM vehiculos"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public static function getVehiculo($id)
    {
        $stmt = Conexion::conectar()->prepare(

            "SELECT * FROM vehiculos WHERE id_vehiculo = :id"
        );
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public static function postVehiculo($datos)
    {
        $stmt = Conexion::conectar()->prepare(

            "INSERT INTO vehiculos (
                id_vehiculo,
                placa, 
                marca, 
                modelo, 
                color, 
                dni_cliente
            ) VALUES (
                :id_vehiculo, 
                :placa, 
                :marca, 
                :modelo, 
                :color, 
                :dni_cliente
            )"
        );

        $stmt->bindParam(":id_vehiculo", $datos["id_vehiculo"], PDO::PARAM_STR);
        $stmt->bindParam(":placa", $datos["placa"], PDO::PARAM_STR);
        $stmt->bindParam(":marca", $datos["marca"], PDO::PARAM_STR);
        $stmt->bindParam(":modelo", $datos["modelo"], PDO::PARAM_STR);
        $stmt->bindParam(":color", $datos["color"], PDO::PARAM_STR);
        $stmt->bindParam(":dni_cliente", $datos["dni_cliente"], PDO::PARAM_STR);

        if($stmt->execute()) 
            {

            return array(

                "status" => true,

                "message" => "Vehículo registrado exitosamente"
            );
        } else {

            return array(

                "status" => false,

                "message" => "Error al registrar el vehículo"
            );
        }

    }

    
    public static function putVehiculo($datos)
    {

    $stmt = Conexion::conectar()->prepare(

        "UPDATE vehiculos SET

            placa = :placa,
            marca = :marca,
            modelo = :modelo,
            color = :color,
            dni_cliente = :dni_cliente

        WHERE id_vehiculo = :id_vehiculo"

    );

    $stmt->bindParam(":id_vehiculo", $datos["id_vehiculo"], PDO::PARAM_STR);
    $stmt->bindParam(":placa", $datos["placa"], PDO::PARAM_STR);
    $stmt->bindParam(":marca", $datos["marca"], PDO::PARAM_STR);
    $stmt->bindParam(":modelo", $datos["modelo"], PDO::PARAM_STR);
    $stmt->bindParam(":color", $datos["color"], PDO::PARAM_STR);
    $stmt->bindParam(":dni_cliente", $datos["dni_cliente"], PDO::PARAM_STR);

    if($stmt->execute()){

            return array(

                "status" => true,

                "message" => "Vehículo actualizado correctamente"
                );

            }else{

            return array(

                "status" => false,

                "message" => "Error al actualizar el vehículo"

            );

        }

    }

}


?>