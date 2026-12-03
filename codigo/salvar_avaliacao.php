<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$filme = $_POST['filme_id_filme'];
$nota = $_POST['nota_avaliacao'];
$comentario = $_POST['comentario_avaliacao'];

$sql = "INSERT INTO avaliacao (filme_id_filme, nota_avaliacao, comentario_avaliacao) 
        VALUES ($filme, $nota, '$comentario')";
mysqli_query($conexao, $sql);

header("Location: home.php");
?>