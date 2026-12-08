<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Eleitor</title>
    <link rel="stylesheet" href="./Css/cadastro.css">
</head>

<body>

    <main class="container">

        <header>
            <h1>Pesquisa de Intenção de Voto</h1>
            <h3>Participe dessa democracia!</h3>
        </header>

        <div>
            <label for="token">Insira seu token:</label>
            <input type="text" name="token" id="token" required maxlength="10">
            <span class="erro oculto">Erro! Código Inválido ou Incorreto</span>
        </div>


        <div class="button">
            <button type="button" class="validar-token">
                Votar
            </button>

        </div>

        <footer>
            <p>Pesquisa de intenção de voto</p>
        </footer>

    </main>

    <script src="./api.js"></script>
    <script src="./cadastro.js"></script>

</body>


</html>