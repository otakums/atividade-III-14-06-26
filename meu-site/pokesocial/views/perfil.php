<?php

if(!isset($_SESSION["usuario"])){

    header("Location:index.php");
    exit;

}

require "config/database.php";

$conn = Database::conectar();

$id = $_SESSION["usuario"]["id"];

$user = $conn
->query("
SELECT *
FROM usuarios
WHERE id=$id
")
->fetch_assoc();

$seguidores = $conn
->query("
SELECT COUNT(*) total
FROM seguidores
WHERE seguindo_id=$id
")
->fetch_assoc()["total"];

$seguindo = $conn
->query("
SELECT COUNT(*) total
FROM seguidores
WHERE seguidor_id=$id
")
->fetch_assoc()["total"];

$posts = $conn
->query("
SELECT COUNT(*) total
FROM posts
WHERE usuario_id=$id
")
->fetch_assoc()["total"];

?>

<div class="conteudo">

    <div class="perfil-card">

        <h1>👤 Meu Perfil</h1>

        <div style="text-align:center;margin-bottom:30px;">

            <img
            src="<?=
            (
            isset($user["foto"])
            &&
            !empty($user["foto"])
            &&
            file_exists($user["foto"])
            )
            ?
            $user["foto"]
            :
            'public/img/perfil.png'
            ?>"
            class="perfil-foto">

        </div>

        <form
        method="POST"
        action="controllers/UsuarioController.php">

            <input
            type="text"
            name="nome"
            value="<?= htmlspecialchars($user["nome"]) ?>">

            <br><br>

            <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($user["username"]) ?>">

            <br><br>

            <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($user["email"]) ?>">

            <br><br>

            <button type="submit">
                Salvar Alterações
            </button>

        </form>

        <hr>

        <p><strong>📅 Nascimento:</strong> <?= htmlspecialchars($user["data_nascimento"]) ?></p>

        <br>

        <p><strong>⚧ Gênero:</strong> <?= htmlspecialchars($user["genero"]) ?></p>

        <br>

        <p><strong>👥 Seguidores:</strong> <?= $seguidores ?></p>

        <br>

        <p><strong>➡️ Seguindo:</strong> <?= $seguindo ?></p>

        <br>

        <p><strong>📝 Posts:</strong> <?= $posts ?></p>

        <hr>

        <h3>📷 Alterar Foto</h3>

        <br>

        <form
        method="POST"
        action="controllers/PerfilController.php"
        enctype="multipart/form-data">

            <input
            type="file"
            name="foto">

            <br><br>

            <button type="submit">
                Alterar Foto
            </button>

        </form>

        <hr>

        <h3>🔒 Trocar Senha</h3>

        <br>

        <form
        method="POST"
        action="controllers/PerfilController.php">

            <input
            type="password"
            name="atual"
            placeholder="Senha atual">

            <br><br>

            <input
            type="password"
            name="nova"
            placeholder="Nova senha">

            <br><br>

            <input
            type="password"
            name="confirmar"
            placeholder="Confirmar senha">

            <br><br>

            <button type="submit">
                Trocar Senha
            </button>

        </form>

    </div>

</div>