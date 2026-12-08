<?php
session_start();
unset($_SESSION['token']);

header('Content-Type: application/json; charset=utf-8');
require_once "./src/conexao.php";


$linha = file_get_contents("php://input");
$dados = json_decode($linha, true);
$token = $dados["token"];



$stmtToken = $pdo->prepare("SELECT * FROM token WHERE codigo = :token");
$stmtToken->execute(array(
    'token' => $token
));

$resultStmtToken = $stmtToken->fetch(PDO::FETCH_ASSOC);


if ($resultStmtToken) {
    if ($resultStmtToken['status'] === "livre") {
        $_SESSION['token'] = $token;
        http_response_code(200);
    } else {
        http_response_code(409);
    }
} else {
    http_response_code(404);
}
