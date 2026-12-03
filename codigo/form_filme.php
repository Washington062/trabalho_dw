<?php
    require_once "verificar_sessao.php";
    require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Filme</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Cadastrar Filme</h2>

    <form action="salvar_filme.php" method="POST">
        <div class="mb-3">
            <label for="titulo_filme" class="form-label">Título do Filme:</label>
            <input type="text" class="form-control" id="titulo_filme" name="titulo_filme" required>
        </div>

        <div class="mb-3">
            <label for="ano_filme" class="form-label">Ano do Filme:</label>
            <input type="number" class="form-control" id="ano_filme" name="ano_filme" required>
        </div>

        <div class="mb-3">
            <label for="genero_id_genero" class="form-label">Gênero:</label>
            <select class="form-control" id="genero_id_genero" name="genero_id_genero" required>
                <option value="">Selecione o Gênero</option>
                <?php
                $res_genero = mysqli_query($conexao, "SELECT * FROM genero");
                while ($g = mysqli_fetch_assoc($res_genero)) {
                    echo "<option value='{$g['id_genero']}'>{$g['nome_genero']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="diretor_id_diretor" class="form-label">Diretor:</label>
            <select class="form-control" id="diretor_id_diretor" name="diretor_id_diretor" required>
                <option value="">Selecione o Diretor</option>
                <?php
                $res_diretor = mysqli_query($conexao, "SELECT * FROM diretor");
                while ($d = mysqli_fetch_assoc($res_diretor)) {
                    echo "<option value='{$d['id_diretor']}'>{$d['nome_diretor']}</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Filme</button>
    </form>
</body>
</html>