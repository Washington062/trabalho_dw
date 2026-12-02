<?php
    require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Diretor</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Cadastrar Diretor</h2>

    <form action="salvar_diretor.php" method="POST">
        <div class="mb-3">
            <label for="nome_diretor" class="form-label">Nome do Diretor:</label>
            <input type="text" class="form-control" id="nome_diretor" name="nome_diretor" required>
        </div>

        <div class="mb-3">
            <label for="pais_diretor" class="form-label">País do Diretor:</label>
            <input type="text" class="form-control" id="pais_diretor" name="pais_diretor" required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Diretor</button>
    </form>
</body>
</html>