<?php


if(
isset(
$_SESSION["usuario"]
)
){

header(
"Location:index.php?pagina=feed"
);

exit;

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

Login

</title>

</head>

<body>

<center>

<br><br>

<img
src="public/img/logo.png"
width="180">

<h1>

Entrar

</h1>

<form
method="POST"
action="controllers/AuthController.php">

<input
type="email"
name="email"
placeholder="Email"
required>

<br><br>

<input
type="password"
name="senha"
placeholder="Senha"
required>

<br><br>

<button>

Entrar

</button>

</form>

<br>

<a
href="index.php?pagina=cadastro">

Criar conta

</a>

</center>

</body>

</html>