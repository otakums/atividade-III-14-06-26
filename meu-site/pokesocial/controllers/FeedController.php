<?php
class FeedController {
    public function exibir() {
        if (!isset($_SESSION["usuario"])) { header("Location: index.php?rota=login"); exit; }
        if (!isset($_SESSION["posts"])) $_SESSION["posts"] = [];

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["post"])) {
            $texto = trim($_POST["post"]);
            if (!empty($texto)) {
                $_SESSION["posts"][] = ["usuario" => $_SESSION["usuario"], "texto" => $texto, "curtidas" => 0];
            }
            header("Location: index.php?rota=feed"); exit;
        }

        if (isset($_GET["curtir"])) {
            $i = $_GET["curtir"];
            if (isset($_SESSION["posts"][$i])) $_SESSION["posts"][$i]["curtidas"]++;
            header("Location: index.php?rota=feed"); exit;
        }
        include 'views/feed.php';
    }
}