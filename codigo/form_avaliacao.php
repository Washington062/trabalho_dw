<?php
    require_once "verificar_sessao.php";
    require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Avaliação</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Cadastrar Avaliação</h2>

    <form action="salvar_avaliacao.php" method="POST">
        <div class="mb-3">
            <label for="filme_id_filme" class="form-label">Filme:</label>
            <select class="form-control" id="filme_id_filme" name="filme_id_filme" required>
                <option value="">Selecione o Filme</option>
                <?php
                $res_filme = mysqli_query($conexao, "SELECT * FROM filme");
                while ($f = mysqli_fetch_assoc($res_filme)) {
                    echo "<option value='{$f['id_filme']}'>{$f['titulo_filme']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="nota_avaliacao" class="form-label">Nota (0 a 10):</label>
            <input type="number" class="form-control" id="nota_avaliacao" name="nota_avaliacao" min="0" max="10" required>
        </div>

        <div class="mb-3">
            <label for="comentario_avaliacao" class="form-label">Comentário:</label>
            <input type="text" class="form-control" id="comentario_avaliacao" name="comentario_avaliacao" required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Avaliação</button>
    </form>
</body>
</html>