<?php
    require_once "verificar_sessao.php";
    require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Filme</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Cadastrar Filme</h2>

    <form action="salvar_filme.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Título do Filme:</label>
            <input type="text" class="form-control" name="titulo_filme" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ano do Filme:</label>
            <input type="number" class="form-control" name="ano_filme" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gênero:</label>
            <select class="form-control" name="genero_id_genero" required>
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
            <label class="form-label">Diretor:</label>
            <select class="form-control" name="diretor_id_diretor" required>
                <option value="">Selecione o Diretor</option>
                <?php
                $res_diretor = mysqli_query($conexao, "SELECT * FROM diretor");
                while ($d = mysqli_fetch_assoc($res_diretor)) {
                    echo "<option value='{$d['id_diretor']}'>{$d['nome_diretor']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Disponível em:</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="plataformas[]" value="Streaming" id="plat1">
                <label class="form-check-label" for="plat1">Streaming</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="plataformas[]" value="Cinema" id="plat2">
                <label class="form-check-label" for="plat2">Cinema</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="plataformas[]" value="Blu-ray" id="plat3">
                <label class="form-check-label" for="plat3">Blu-ray</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Filme</button>
        <a href="home.php" class="btn btn-secondary">Voltar</a>
    </form>
</body>
</html>