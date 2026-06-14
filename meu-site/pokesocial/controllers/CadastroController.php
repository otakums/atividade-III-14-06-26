<?php

require_once "../config/database.php";

$conn=Database::conectar();

$nome=trim($_POST["nome"] ?? "");
$username=trim($_POST["username"] ?? "");
$email=filter_var($_POST["email"] ?? "",FILTER_VALIDATE_EMAIL);

$senha=$_POST["senha"] ?? "";
$confirmar=$_POST["confirmar"] ?? "";

$nascimento=$_POST["data_nascimento"] ?? "";
$genero=$_POST["genero"] ?? "";

if(
empty($nome)||
empty($username)||
!$email||
empty($senha)||
empty($confirmar)||
empty($nascimento)||
empty($genero)
){
die("Preencha todos os campos");
}

if(
!preg_match(
'/^(?=.*[A-Z])(?=.*\d).{6,}$/',
$senha
)
){
die("Senha inválida");
}

if($senha!==$confirmar){
die("Confirmação incorreta");
}

$senha=password_hash(
$senha,
PASSWORD_DEFAULT
);

$sql=$conn->prepare(
"
INSERT INTO usuarios
(
nome,
username,
email,
senha,
data_nascimento,
genero
)
VALUES
(?,?,?,?,?,?)
"
);

$sql->bind_param(
"ssssss",
$nome,
$username,
$email,
$senha,
$nascimento,
$genero
);

$sql->execute();

header(
"Location: ../index.php"
);