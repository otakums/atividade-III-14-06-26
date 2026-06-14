<?php

session_start();

require "../config/database.php";

$conn=
Database::conectar();

$id=
$_SESSION["usuario"]["id"];

$nome=
trim($_POST["nome"]);

$username=
trim($_POST["username"]);

$email=
filter_var(
$_POST["email"],
FILTER_VALIDATE_EMAIL
);

if(
!$nome||
!$username||
!$email
){

die("Dados inválidos");

}

$sql=
$conn->prepare(
"
UPDATE usuarios
SET
nome=?,
username=?,
email=?
WHERE id=?
"
);

$sql
->bind_param(
"sssi",
$nome,
$username,
$email,
$id
);

$sql
->execute();

$_SESSION["usuario"]["nome"]=
$nome;

$_SESSION["usuario"]["username"]=
$username;

$_SESSION["usuario"]["email"]=
$email;

header(
"Location:
../index.php?pagina=perfil"
);