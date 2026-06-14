<?php

session_start();

$pagina =
$_GET["pagina"]
??
"login";

$rotas=[

"login"=>
"views/login.php",

"cadastro"=>
"views/cadastro.php",

"feed"=>
"views/feed.php",

"perfil"=>
"views/perfil.php",

"busca"=>
"views/busca.php",

"usuario"=>
"views/usuario.php"

];

if(
array_key_exists(
$pagina,
$rotas
)
){

require
$rotas[$pagina];

}else{

require
"views/login.php";

}
?>