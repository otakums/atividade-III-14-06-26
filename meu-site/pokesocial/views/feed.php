<?php

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

require "config/database.php";

$conn = Database::conectar();
$id = $_SESSION["usuario"]["id"];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>PokéSocial</title>
    <link rel="stylesheet" href="public/css/estilo.css">
</head>

<body>

    <div class="menu">

        <h1 style="color:white;text-align:center;margin-bottom:40px;">
            ⚡ PokéSocial
        </h1>

        <a href="index.php?pagina=feed">🏠 Feed</a>
        <a href="index.php?pagina=perfil">👤 Meu Perfil</a>
        <a href="index.php?pagina=busca">🔎 Buscar Usuários</a>
        <a href="controllers/logout.php">🚪 Sair</a>

    </div>

    <div class="conteudo">

        <div class="postar">

            <h2 style="margin-bottom:20px;">
                O que está acontecendo?
            </h2>

            <form
                method="POST"
                action="controllers/PostController.php"
                enctype="multipart/form-data">

                <textarea
                    name="conteudo"
                    placeholder="Compartilhe algo..."></textarea>

                <br><br>

                <input
                    type="file"
                    name="imagem"
                    accept=".jpg,.jpeg,.png">

                <br><br>

                <button
                    type="submit"
                    class="post-btn">
                    Postar
                </button>

            </form>

        </div>

        <?php

        $sql = $conn->query("
            SELECT
                posts.*,
                usuarios.nome,
                usuarios.username,
                usuarios.foto,
                (
                    SELECT COUNT(*)
                    FROM curtidas
                    WHERE post_id = posts.id
                ) AS curtidas

            FROM posts

            JOIN usuarios
            ON usuarios.id = posts.usuario_id

            WHERE
                usuario_id = $id

                OR

                usuario_id IN (
                    SELECT seguindo_id
                    FROM seguidores
                    WHERE seguidor_id = $id
                )

            ORDER BY posts.id DESC
        ");

        while ($p = $sql->fetch_assoc()) {

            $foto =
            (
                !empty($p["foto"])
                &&
                file_exists($p["foto"])
            )
            ?
            $p["foto"]
            :
            "public/img/perfil.png";

        ?>

            <div class="postagem">

                <img
                    src="<?= $foto ?>"
                    class="mini-perfil">

                <div>

                    <h3>
                        <?= htmlspecialchars($p["nome"]) ?>
                    </h3>

                    <p style="color:gray;">
                     @<?= htmlspecialchars($p["username"]) ?>
                  </p>

                    <p style="color:#888;font-size:13px;">
                     <?= date("d/m/Y H:i", strtotime($p["created_at"])) ?>
                   </p>

                 <br>
                   <p>

                     <?= nl2br(htmlspecialchars($p["conteudo"])) ?>
                  
                    </p>

                    <?php if(!empty($p["imagem"])): ?>


                        <div style="text-align:center;margin-top:15px;">

    
                        <img
    
                        src="<?= $p["imagem"] ?>"
                        style="
                        width:350px;
                        height:350px;
                        object-fit:cover;
                        border-radius:20px;
                        box-shadow:0 8px 20px rgba(0,0,0,.15);
                        ">

               </div>

                    <?php endif; ?>

                    <br><br>

                    <button
                        class="curtir"
                        data-id="<?= $p["id"] ?>">

                        ❤️ <span><?= $p["curtidas"] ?></span>

                    </button>

                </div>

            </div>

        <?php } ?>

    </div>

    <script src="public/script.js?v=1"></script>

</body>

</html>