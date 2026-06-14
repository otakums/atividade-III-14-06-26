<?php

session_start();

require "../config/database.php";

$conn = Database::conectar();

$user = $_SESSION["usuario"]["id"];

if(isset($_POST["conteudo"])){

    $txt = trim($_POST["conteudo"]);

    $imagem = null;

    if(
        isset($_FILES["imagem"])
        &&
        $_FILES["imagem"]["error"] == 0
    ){

        $ext = strtolower(
            pathinfo(
                $_FILES["imagem"]["name"],
                PATHINFO_EXTENSION
            )
        );

        $permitidas = [
            "jpg",
            "jpeg",
            "png"
        ];

        if(in_array($ext,$permitidas)){

            if(!is_dir("../public/uploads/posts")){
                mkdir(
                    "../public/uploads/posts",
                    0777,
                    true
                );
            }

            $nome = uniqid().".".$ext;

            move_uploaded_file(
                $_FILES["imagem"]["tmp_name"],
                "../public/uploads/posts/".$nome
            );

            $imagem =
            "public/uploads/posts/".$nome;
        }
    }

    if(
        empty($txt)
        &&
        empty($imagem)
    ){
        die("Post vazio");
    }

    $sql = $conn->prepare(
    "
    INSERT INTO posts
    (
        usuario_id,
        conteudo,
        imagem
    )
    VALUES
    (
        ?,
        ?,
        ?
    )
    "
    );

    $sql->bind_param(
        "iss",
        $user,
        $txt,
        $imagem
    );

    $sql->execute();

}

if(isset($_POST["editar"])){

    $id = (int)$_POST["editar"];

    $txt = $_POST["texto"];

    $conn->query(
    "
    UPDATE posts
    SET conteudo='$txt'
    WHERE id=$id
    AND usuario_id=$user
    "
    );

}

if(isset($_GET["excluir"])){

    $id = (int)$_GET["excluir"];

    $conn->query(
    "
    DELETE
    FROM posts
    WHERE id=$id
    AND usuario_id=$user
    "
    );

}

header(
"Location: ../index.php?pagina=feed"
);