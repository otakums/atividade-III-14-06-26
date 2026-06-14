<?php

session_start();

require_once "../config/database.php";

$conn =
Database::conectar();

$id =
$_SESSION["usuario"]["id"];

if(isset($_FILES["foto"])){

$nome =
$_FILES["foto"]["name"];

$ext =
strtolower(
pathinfo(
$nome,
PATHINFO_EXTENSION
)
);

$ok = [
"jpg",
"jpeg",
"png"
];

if(!in_array($ext,$ok)){

die("Formato inválido.");

}

if($_FILES["foto"]["size"] > 5 * 1024 * 1024){

die("Arquivo maior que 5MB.");

}

move_uploaded_file(
$_FILES["foto"]["tmp_name"],
"../public/uploads/".$nome
);

$conn->query("
UPDATE usuarios
SET foto='public/uploads/$nome'
WHERE id=$id
");

header(
"Location: ../index.php?pagina=perfil"
);

exit;

}

if(isset($_POST["nova"])){

$user =
$conn
->query("
SELECT senha
FROM usuarios
WHERE id=$id
")
->fetch_assoc();

if(
!password_verify(
$_POST["atual"],
$user["senha"]
)
){

die("Senha atual inválida.");

}

$nova =
$_POST["nova"];

if(
strlen($nova) < 6
||
!preg_match('/[A-Z]/',$nova)
||
!preg_match('/[0-9]/',$nova)
){

die(
"Nova senha deve possuir mínimo de 6 caracteres, uma letra maiúscula e um número."
);

}

if(
$_POST["nova"]
!==
$_POST["confirmar"]
){

die(
"Confirmação de senha inválida."
);

}

$senha =
password_hash(
$_POST["nova"],
PASSWORD_DEFAULT
);

$conn->query("
UPDATE usuarios
SET senha='$senha'
WHERE id=$id
");

header(
"Location: ../index.php?pagina=perfil"
);

exit;

}