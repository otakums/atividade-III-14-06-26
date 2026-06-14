<?php

session_start();

require_once "../config/database.php";

$conn = Database::conectar();

if (!isset($_SESSION["usuario"])) {
    exit;
}

$seguidor = $_SESSION["usuario"]["id"];
$seguindo = (int)($_POST["usuario"] ?? 0);

if ($seguidor == $seguindo) {
    exit;
}

$verifica = $conn->query("
SELECT id
FROM seguidores
WHERE seguidor_id = $seguidor
AND seguindo_id = $seguindo
");

if ($verifica->num_rows > 0) {

    $conn->query("
    DELETE FROM seguidores
    WHERE seguidor_id = $seguidor
    AND seguindo_id = $seguindo
    ");

    $estado = false;

} else {

    $conn->query("
    INSERT INTO seguidores
    (seguidor_id, seguindo_id)
    VALUES
    ($seguidor, $seguindo)
    ");

    $estado = true;

}

if (isset($_POST["ajax"])) {

    header("Content-Type: application/json");

    echo json_encode([
        "seguindo" => $estado
    ]);

    exit;

}

header("Location: ../index.php?pagina=busca");
exit;