<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h3>Olá, <?php echo $_SESSION['nome']; ?>!</h3>
    <hr>
    <a href="form_filme.php" class="btn btn-outline-primary mb-2">Cadastrar Filme</a> <br>
    <a href="form_diretor.php" class="btn btn-outline-primary mb-2">Cadastrar Diretor</a> <br>
    <a href="form_genero.php" class="btn btn-outline-primary mb-2">Cadastrar Gênero</a> <br>
    <a href="form_avaliacao.php" class="btn btn-outline-primary mb-2">Cadastrar Avaliação</a> <br>
    <hr>
    <a href="deslogar.php" class="btn btn-danger">Sair</a>
</body>
</html>