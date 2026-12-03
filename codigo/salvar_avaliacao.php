<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$filme_id_filme = $_POST['filme_id_filme'];
$nota_avaliacao = $_POST['nota_avaliacao'];
$comentario_avaliacao = $_POST['comentario_avaliacao'];

$sql = "INSERT INTO avaliacao (filme_id_filme, nota_avaliacao, comentario_avaliacao) 
        VALUES ($filme_id_filme, $nota_avaliacao, '$comentario_avaliacao')";

mysqli_query($conexao, $sql);

header("Location: filmes.php");
exit;
?>