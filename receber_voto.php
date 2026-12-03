<?php

header('Content-Type: application/json; charset=utf-8');
require_once "./src/conexao.php";
require_once "./src/Candidato.php";

$linha = file_get_contents('php://input');
$dados = json_decode($linha, true);
$numero = $dados["numero"];
$statusVoto = $dados["voto"];

function votar($statusVoto, $pdo, ?int $idCandidato)
{
    try {
        $stmtVoto = $pdo->prepare("INSERT INTO voto (id_candidato, status) VALUES (:id, :statusVoto)");
        $stmtVoto->execute(array(
            ":id" => $idCandidato,
            ":statusVoto" => $statusVoto
        ));
        return true;
    } catch (PDOException) {

        return false;
    }
}

function gravacaoSucessoErro($statusVoto, $pdo)
{
    if (votar($statusVoto, $pdo, null)) {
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
        if (votar($statusVoto, $pdo,  $resultCandidato->id)) {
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
    gravacaoSucessoErro($statusVoto, $pdo);
}

if ($dados["voto"] === "NULO") {
    gravacaoSucessoErro($statusVoto, $pdo);
}
