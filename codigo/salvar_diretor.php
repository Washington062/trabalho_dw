<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$nome_diretor = $_POST['nome_diretor'];
$pais_diretor = $_POST['pais_diretor'];

$sql = "INSERT INTO diretor (nome_diretor, pais_diretor) VALUES ('$nome_diretor', '$pais_diretor')";

mysqli_query($conexao, $sql);

header("Location: filmes.php");
exit;
?>