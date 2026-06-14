<?php

class Database {

    private static $conn;

    public static function conectar(){

        if(!self::$conn){

            self::$conn = new mysqli(
                "localhost",
                "root",
                "",
                "pokesocial"
            );

            if(self::$conn->connect_error){
                die("Erro de conexão");
            }
        }

        return self::$conn;
    }
}
?>