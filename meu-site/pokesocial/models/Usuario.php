<?php

require_once 'config/database.php';

class Usuario{

public static function buscarPorEmail($email){

$conn =
Database::conectar();

$sql =
$conn->prepare("
SELECT *
FROM usuarios
WHERE email=?
");

$sql->bind_param(
"s",
$email
);

$sql->execute();

return
$sql
->get_result()
->fetch_assoc();

}

}