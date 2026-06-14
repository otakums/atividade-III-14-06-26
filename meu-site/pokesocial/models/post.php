<?php

require_once 'config/database.php';

class Post{

public static function listar(){

$conn =
Database::conectar();

$sql =
$conn->query("
SELECT
posts.*,
usuarios.nome
FROM posts
INNER JOIN usuarios
ON usuarios.id=
posts.usuario_id
ORDER BY posts.id DESC
");

return $sql;

}

}