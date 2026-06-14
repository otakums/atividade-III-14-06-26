<?php

require_once "config/database.php";

class Seguidor {

    private $conn;

    public function __construct(){

        $this->conn =
        Database::conectar();

    }

    public function seguir($seguidor,$seguindo){

        if($seguidor == $seguindo){
            return false;
        }

        $verifica =
        $this->conn->prepare(
        "SELECT id
        FROM seguidores
        WHERE seguidor_id=?
        AND seguindo_id=?"
        );

        $verifica->bind_param(
        "ii",
        $seguidor,
        $seguindo
        );

        $verifica->execute();

        if(
        $verifica
        ->get_result()
        ->num_rows
        ){
            return false;
        }

        $sql =
        $this->conn->prepare(
        "INSERT INTO seguidores
        (seguidor_id,seguindo_id)
        VALUES(?,?)"
        );

        $sql->bind_param(
        "ii",
        $seguidor,
        $seguindo
        );

        return $sql->execute();
    }
}
?>