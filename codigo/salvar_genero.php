<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$nome = $_POST['nome_genero'];

$sql = "INSERT INTO genero (nome_genero) VALUES ('$nome')";
mysqli_query($conexao, $sql);

header("Location: home.php");
?>