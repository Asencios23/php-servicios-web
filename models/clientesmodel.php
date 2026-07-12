<?php

require_once __DIR__ . "/../config/conexion.php";

class ClientesModel
{
    public static function getClientes()
    {
        $stmt = Conexion::conectar()->prepare(

            "SELECT * 
            FROM clientes 
            WHERE estado = 1"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getCliente($id)
    {
        $stmt = Conexion::conectar()->prepare(

            "SELECT * FROM clientes WHERE dni = :id"
        );
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    

    public static function postCliente($datos)
    {
        $stmt = Conexion::conectar()->prepare(

            "INSERT INTO clientes (
                dni, 
                nombres, 
                apellidos, 
                telefono, 
                email
            ) VALUES (
                :dni, 
                :nombres, 
                :apellidos, 
                :telefono, 
                :email
            )"
        );

        $stmt->bindParam(":dni", $datos["dni"], PDO::PARAM_STR);
        $stmt->bindParam(":nombres", $datos["nombres"], PDO::PARAM_STR);
        $stmt->bindParam(":apellidos", $datos["apellidos"], PDO::PARAM_STR);
        $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
        $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);

        if($stmt->execute()) 
            {

            return array(

                "status" => true,

                "message" => "Cliente registrado exitosamente"
            );
        } else {

            return array(

                "status" => false,

                "message" => "Error al registrar el cliente"
            );
        }

    }


    public static function putCliente($datos)
{

    $stmt = Conexion::conectar()->prepare(

        "UPDATE clientes SET

            nombres = :nombres,
            apellidos = :apellidos,
            telefono = :telefono,
            email = :email

        WHERE dni = :dni"

    );

    $stmt->bindParam(":dni", $datos["dni"], PDO::PARAM_STR);
    $stmt->bindParam(":nombres", $datos["nombres"], PDO::PARAM_STR);
    $stmt->bindParam(":apellidos", $datos["apellidos"], PDO::PARAM_STR);
    $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);

    if($stmt->execute()){

        return array(
            "status" => true,
            "message" => "Cliente actualizado correctamente"
        );

    }else{

        return array(
            "status" => false,
            "message" => "Error al actualizar el cliente"
        );

    }

}



public static function deleteCliente($dni)
{

    $stmt = Conexion::conectar()->prepare(

        "UPDATE clientes
         SET estado = 0
         WHERE dni = :dni"

    );

    $stmt->bindParam(":dni", $dni, PDO::PARAM_STR);

    if($stmt->execute()){

        return array(
            "status" => true,
            "message" => "Cliente eliminado correctamente"
        );

    }else{

        return array(
            "status" => false,
            "message" => "Error al eliminar el cliente"
        );

    }

}
}

?>