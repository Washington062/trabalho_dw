<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Filmes</title>
    <link rel="stylesheet" href="estetica.css">
    <style>
        div {
            border-style: solid;
            padding: 10px;
        }

        .postagens {
            border-color: blue;
        }

        .postagem {
            border-color: black;
            margin: 10px;
        }

        .comentarios {
            border-color: green;
        }
    </style>
</head>

<body>
    <h2>Lista de filmes</h2>

    <!-- tabela -->
    <div class="postagens">
        <?php
        require_once "verificar_sessao.php";
        require_once "conexao.php";

        $sql = "SELECT filme.id_filme, filme.titulo_filme, filme.ano_filme, diretor.id_diretor, diretor.nome_diretor, diretor.pais_diretor, genero.id_genero, genero.nome_genero
        FROM filme
        JOIN diretor ON filme.diretor_id_diretor = diretor.id_diretor
        JOIN genero ON filme.genero_id_genero = genero.id_genero;";

        $resultados = mysqli_query($conexao, $sql);

        while ($linha = mysqli_fetch_array($resultados)) {
            $id_filme = $linha['id_filme'];
            $titulo_filme = $linha['titulo_filme'];
            $ano_filme = $linha['ano_filme'];
            $nome_genero = $linha['nome_genero'];
            $nome_diretor = $linha['nome_diretor'];
            $pais_diretor = $linha['pais_diretor'];

            echo "<div class='postagem'>";

            echo "<div>";
            echo "<strong>$titulo_filme</strong> ($ano_filme)<br>";
            echo "Gênero: $nome_genero | Diretor: $nome_diretor ($pais_diretor)";
            echo "</div>";

            // Caixa das avaliações (substituindo os comentários do modelo base)
            $sql3 = "SELECT avaliacao.id_avaliacao, avaliacao.nota_avaliacao, avaliacao.comentario_avaliacao
            FROM avaliacao
            WHERE filme_id_filme = $id_filme
            ORDER BY avaliacao.id_avaliacao ASC;";

            $avaliacoes = mysqli_query($conexao, $sql3);

            if (mysqli_num_rows($avaliacoes) == 0) {
                echo "<br>Este filme não possui avaliações.";
            } else {
                echo "<div class='comentarios'>";
                echo "<strong>Avaliações:</strong>";

                while ($avaliacao = mysqli_fetch_array($avaliacoes)) {
                    $nota = $avaliacao['nota_avaliacao'];
                    $comentario_avaliacao = $avaliacao['comentario_avaliacao'];

                    echo "<div>";
                    echo "Nota: $nota - $comentario_avaliacao";
                    echo "</div>";
                }
        ?>
                <form action="salvar_avaliacao.php" method="POST">
                    <input type="hidden" name="filme_id_filme" value="<?php echo $id_filme; ?>">
                    <input type="number" name="nota_avaliacao" placeholder="Nota" min="0" max="10">
                    <input type="text" name="comentario_avaliacao" placeholder="Comentário">
                    <input type="submit" value="Avaliar">
                </form>

        <?php
                echo "</div>";
            }
            echo "</div>";
        }
        ?>
    </div>
</body>

</html>
```[cite: 7, 8]