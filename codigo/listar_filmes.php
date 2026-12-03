<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

// Consulta SQL unindo filme, gênero e diretor (Requisito de relacionamentos e listagem)
$sql = "SELECT f.id_filme, f.titulo_filme, f.ano_filme, g.nome_genero, d.nome_diretor 
        FROM filme f 
        JOIN genero g ON f.genero_id_genero = g.id_genero 
        JOIN diretor d ON f.diretor_id_diretor = d.id_diretor";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<link rel="stylesheet" href="estetica.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Filmes</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lista de Filmes</h2>
        <div>
            <a href="form_filme.php" class="btn btn-success">Novo Filme</a>
            <a href="form_diretor.php" class="btn btn-secondary">Novo Diretor</a>
        </div>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Ano</th>
                <th>Gênero</th>
                <th>Diretor</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($filme = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo $filme['id_filme']; ?></td>
                <td><?php echo $filme['titulo_filme']; ?></td>
                <td><?php echo $filme['ano_filme']; ?></td>
                <td><?php echo $filme['nome_genero']; ?></td>
                <td><?php echo $filme['nome_diretor']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>