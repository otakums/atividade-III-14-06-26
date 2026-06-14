<?php
session_start();

require_once "../config/database.php";

$conn=
Database::conectar();

$user=
$_SESSION["usuario"]["id"];

$post=
(int)$_POST["post"];

$sql=
$conn->prepare("
SELECT id
FROM curtidas
WHERE usuario_id=?
AND post_id=?
");

$sql->bind_param(
"ii",
$user,
$post
);

$sql->execute();

$r=
$sql
->get_result();

if($r->num_rows){

$conn
->query(
"DELETE FROM curtidas
WHERE usuario_id=$user
AND post_id=$post"
);

}else{

$conn
->query(
"INSERT INTO curtidas
(usuario_id,post_id)
VALUES($user,$post)"
);

}

$total=
$conn
->query(
"SELECT COUNT(*) t
FROM curtidas
WHERE post_id=$post"
)
->fetch_assoc();

echo json_encode(
[
"total"=>$total["t"]
]
);