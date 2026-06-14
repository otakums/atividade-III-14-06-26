<?php

require "config/database.php";

$conn = Database::conectar();

$texto = $_GET["q"] ?? "";

?>

<form action="index.php" method="GET">

    <input
    type="hidden"
    name="pagina"
    value="busca">

    <input
    name="q"
    value="<?= htmlspecialchars($texto) ?>"
    placeholder="Digite nome ou username"
    required>

    <button type="submit">
        Buscar
    </button>

</form>

<hr>

<?php

if(!empty($texto)){

    $texto = $conn->real_escape_string($texto);

    $sql = $conn->query("
    SELECT *
    FROM usuarios
    WHERE
    nome LIKE '%$texto%'
    OR username LIKE '%$texto%'
    ");

    if($sql->num_rows == 0){

        echo "<p>Nenhum usuário encontrado.</p>";

    }

    while($u = $sql->fetch_assoc()){

        if($u["id"] == $_SESSION["usuario"]["id"]){
            continue;
        }

        $logado = $_SESSION["usuario"]["id"];

        $segue = $conn->query("
        SELECT id
        FROM seguidores
        WHERE
        seguidor_id=$logado
        AND seguindo_id=".$u["id"]);

        $foto =
        (
            !empty($u["foto"])
            &&
            file_exists($u["foto"])
        )
        ?
        $u["foto"]
        :
        "public/img/perfil.png";

        ?>

        <div style="background:white;padding:20px;border-radius:15px;margin-top:15px;">

            <img
            src="<?= $foto ?>"
            width="70"
            style="border-radius:50%;">

            <h3><?= htmlspecialchars($u["nome"]) ?></h3>

            <p>@<?= htmlspecialchars($u["username"]) ?></p>

            <a href="index.php?pagina=usuario&id=<?= $u["id"] ?>">
                Visualizar Perfil
            </a>

            <br><br>

            <button
            type="button"
            class="btn-follow"
            data-usuario="<?= $u["id"] ?>">

                <?= $segue->num_rows
                ? "Deixar de Seguir"
                : "Seguir" ?>

            </button>

        </div>

        <?php

    }

}
?>

<script src="public/script.js"></script>