<?php
session_start();


if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    http_response_code(401);
    exit();
}

header('Content-Type: application/json; charset=utf-8');
require_once "./src/conexao.php";
require_once "./src/Candidato.php";


$linha = file_get_contents('php://input');
$dados = json_decode($linha, true);
$numero = $dados["numero"];
$statusVoto = $dados["voto"];




function votar($statusVoto, $pdo, ?int $idCandidato, $token)
{
    try {
        $pdo->beginTransaction();
        $stmtToken = $pdo->prepare("UPDATE token SET status = :usado WHERE codigo = :codigo AND status = :livre");
        $stmtToken->execute(array(
            "usado" => "usado",
            "codigo" => $token,
            "livre" => "livre"
        ));

        if ($stmtToken->rowCount() > 0) {
        } else {
            $pdo->rollBack();
            return false;
        }


        $stmtVoto = $pdo->prepare("INSERT INTO voto (id_candidato, status) VALUES (:id, :statusVoto)");
        $stmtVoto->execute(array(
            ":id" => $idCandidato,
            ":statusVoto" => $statusVoto
        ));

        $pdo->commit();
        return true;
    } catch (PDOException) {
        $pdo->rollBack();
        return false;
    }
}

function gravacaoSucessoErro($statusVoto, $pdo, $token)
{
    if (votar($statusVoto, $pdo, null, $token)) {
        http_response_code(201);
    } else {
        http_response_code(500);
    }
}


if ($dados["voto"] === "VALIDO") {
    $stmtCandidato = $pdo->prepare("SELECT * FROM candidato WHERE numero = :numero");
    $stmtCandidato->execute(array(
        ":numero" => $numero,

    ));

    if ($stmtCandidato->rowCount() > 0) {
        $resultCandidato = $stmtCandidato->fetch(PDO::FETCH_ASSOC);
        $resultCandidato = new Candidato(...$resultCandidato);
        if (votar($statusVoto, $pdo,  $resultCandidato->id, $token)) {
            echo json_encode($resultCandidato);
            http_response_code(201);
        } else {
            http_response_code(500);
        }
    } else {
        echo json_encode(array(
            "status" => "erro"
        ));
        http_response_code(404);
    }
}
if ($dados["voto"] === "BRANCO") {
    gravacaoSucessoErro($statusVoto, $pdo, $token);
}

if ($dados["voto"] === "NULO") {
    gravacaoSucessoErro($statusVoto, $pdo, $token);
}
