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
    $stmtVoto = $pdo->prepare("INSERT INTO voto (id_candidato, status) VALUES (:id, :statusVoto)");
    $stmtVoto->execute(array(
        ":id" => $idCandidato,
        ":statusVoto" => $statusVoto
    ));
}


if ($dados["voto"] === "VALIDO") {
    $stmtCandidato = $pdo->prepare("SELECT * FROM candidato WHERE numero = :numero");
    $stmtCandidato->execute(array(
        ":numero" => $numero,

    ));

    if ($stmtCandidato->rowCount() > 0) {
        $resultCandidato = $stmtCandidato->fetch(PDO::FETCH_ASSOC);
        $resultCandidato = new Candidato(...$resultCandidato);
        echo json_encode($resultCandidato);
        http_response_code(201);
        votar($statusVoto, $pdo,  $resultCandidato->id);
    } else {
        echo json_encode(array(
            "status" => "erro"
        ));
    }
}
if ($dados["voto"] === "BRANCO") {
    votar($statusVoto, $pdo,  null);
    http_response_code(201);
};
if ($dados["voto"] === "NULO") {
    votar($statusVoto, $pdo,  null);
    http_response_code(201);
};
