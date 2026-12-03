<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$nome_genero = $_POST['nome_genero'];

$sql = "INSERT INTO genero (nome_genero) VALUES ('$nome_genero')";

mysqli_query($conexao, $sql);

header("Location: filmes.php");
exit;
?>