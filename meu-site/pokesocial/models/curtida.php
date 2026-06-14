<?php

require_once "config/database.php";

class Curtida {

    private $conn;

    public function __construct(){
        $this->conn = Database::conectar();
    }

    public function curtir($usuario_id, $post_id){

        $sql = "SELECT * FROM curtidas
        WHERE usuario_id = ?
        AND post_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $usuario_id, $post_id);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if($resultado->num_rows > 0){

            $delete = "DELETE FROM curtidas
            WHERE usuario_id = ?
            AND post_id = ?";

            $stmtDelete = $this->conn->prepare($delete);

            $stmtDelete->bind_param("ii", $usuario_id, $post_id);

            $stmtDelete->execute();

        }else{

            $insert = "INSERT INTO curtidas(usuario_id, post_id)
            VALUES (?, ?)";

            $stmtInsert = $this->conn->prepare($insert);

            $stmtInsert->bind_param("ii", $usuario_id, $post_id);

            $stmtInsert->execute();
        }
    }

    public function totalCurtidas($post_id){

        $sql = "SELECT COUNT(*) as total
        FROM curtidas
        WHERE post_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $post_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }
}
?>