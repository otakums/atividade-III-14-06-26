<?php
session_start();

require_once "../config/database.php";

$email=filter_input(INPUT_POST,"email",FILTER_SANITIZE_EMAIL);
$senha=$_POST["senha"] ?? "";

if(!$email || !$senha){
die("Preencha todos os campos");
}

$conn=Database::conectar();

$sql=$conn->prepare(
"SELECT * FROM usuarios WHERE email=?"
);

$sql->bind_param("s",$email);

$sql->execute();

$user=
$sql
->get_result()
->fetch_assoc();

if(!$user){
die("E-mail não encontrado");
}

if(!password_verify(
$senha,
$user["senha"]
)){
die("Senha incorreta");
}

$_SESSION["usuario"]=$user;

header(
"Location: ../index.php?pagina=feed"
);