<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$titulo_filme = $_POST['titulo_filme'];
$ano_filme = $_POST['ano_filme'];
$genero_id_genero = $_POST['genero_id_genero'];
$diretor_id_diretor = $_POST['diretor_id_diretor'];

// Trata os checkboxes selecionados (se houver)
$plataformas = isset($_POST['plataformas']) ? implode(", ", $_POST['plataformas']) : "";

$sql = "INSERT INTO filme (titulo_filme, ano_filme, genero_id_genero, diretor_id_diretor) 
        VALUES ('$titulo_filme', $ano_filme, $genero_id_genero, $diretor_id_diretor)";

mysqli_query($conexao, $sql);

header("Location: filmes.php");
exit;
?>
```[cite: 7]