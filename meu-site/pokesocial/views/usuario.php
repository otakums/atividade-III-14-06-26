<?php



require "config/database.php";

$conn = Database::conectar();

$id = (int)($_GET["id"] ?? 0);

$user =
$conn
->query("
SELECT *
FROM usuarios
WHERE id=$id
")
->fetch_assoc();

if(!$user){

header("Location:index.php?pagina=feed");
exit;

}

$seguidores =
$conn
->query("
SELECT COUNT(*) total
FROM seguidores
WHERE seguindo_id=$id
")
->fetch_assoc()["total"];

$seguindo =
$conn
->query("
SELECT COUNT(*) total
FROM seguidores
WHERE seguidor_id=$id
")
->fetch_assoc()["total"];

$totalPosts =
$conn
->query("
SELECT COUNT(*) total
FROM posts
WHERE usuario_id=$id
")
->fetch_assoc()["total"];

?>

<img
src="<?=
(
!empty($user["foto"])
&& file_exists($user["foto"])
)
?
$user["foto"]
:
'public/img/perfil.png'
?>"
width="150">

<h1><?= htmlspecialchars($user["nome"]) ?></h1>

<p>@<?= htmlspecialchars($user["username"]) ?></p>

<p>Seguidores: <?= $seguidores ?></p>

<p>Seguindo: <?= $seguindo ?></p>

<p>Posts: <?= $totalPosts ?></p>

<?php

if(
isset($_SESSION["usuario"])
&&
$_SESSION["usuario"]["id"] != $id
){

$eu =
$_SESSION["usuario"]["id"];

$segue =
$conn->query("
SELECT id
FROM seguidores
WHERE
seguidor_id=$eu
AND seguindo_id=$id
");

?>

<button
type="button"
class="btn-follow"
data-usuario="<?= $id ?>">

<?= $segue->num_rows
? "Deixar de Seguir"
: "Seguir" ?>

</button>

<?php } ?>

<hr>

<?php

$posts =
$conn
->query("
SELECT *
FROM posts
WHERE usuario_id=$id
ORDER BY id DESC
");

if($posts->num_rows == 0){

echo "<p>Usuário não possui posts.</p>";

}

while($p = $posts->fetch_assoc()){

$total =
$conn
->query("
SELECT COUNT(*) t
FROM curtidas
WHERE post_id=".$p["id"]
)
->fetch_assoc();

?>

<div>

<p><?= htmlspecialchars($p["conteudo"]) ?></p>

<?php if(!empty($p["imagem"])): ?>

<img
src="<?= $p["imagem"] ?>"
style="
width:300px;
height:300px;
object-fit:cover;
border-radius:15px;
display:block;
margin-top:10px;
">

<?php endif; ?>

<br>

<button
class="curtir"
data-id="<?= $p["id"] ?>">

❤️ <span><?= $total["t"] ?></span>

</button>

</div>

<hr>

<?php } ?>

<script src="public/script.js"></script>