<?php
    require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Gênero</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Cadastrar Gênero</h2>

    <form action="salvar_genero.php" method="POST">
        <div class="mb-3">
            <label for="nome_genero" class="form-label">Nome do Gênero:</label>
            <input type="text" class="form-control" id="nome_genero" name="nome_genero" required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Gênero</button>
    </form>
</body>
</html>