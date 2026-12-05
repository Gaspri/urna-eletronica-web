<?php

require_once "./src/conexao.php";


$quantidadeEleitores = 10;

for ($i = 0; $i < $quantidadeEleitores; $i++) {
    $token = random_bytes(5);
    $token = bin2hex($token);
    echo "$token <br>";

    $stmt = $pdo->prepare("INSERT INTO token (codigo) VALUES (:codigo)");
    $stmt->execute(array(":codigo" => $token));
}
